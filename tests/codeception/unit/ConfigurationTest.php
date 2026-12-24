<?php

/**
 * Clean Theme
 * @link https://github.com/cuzy-app/clean-theme
 * @license https://github.com/cuzy-app/clean-theme/blob/master/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [CUZY.app](https://www.cuzy.app)
 */

namespace humhub\modules\cleanTheme\tests\codeception\unit;

use humhub\modules\cleanTheme\controllers\ConfigController;
use humhub\modules\cleanTheme\models\Configuration;
use humhub\modules\cleanTheme\models\UploadConfiguration;
use humhub\modules\cleanTheme\Module;
use Yii;
use yii\web\UploadedFile;

class ConfigurationTest extends CleanThemeTestCase
{
    public function testEveryAttributeIsDeclaredAndLoadable(): void
    {
        $this->assertEqualsCanonicalizing(
            array_keys(Configuration::CSS_ATTRIBUTE_UNITS),
            array_keys(Configuration::CSS_ATTRIBUTE_PREFIXES),
            'a CSS attribute has both a unit and a prefix',
        );

        $configuration = $this->newConfiguration();
        foreach (Configuration::getAllAttributeNames() as $name) {
            $this->assertTrue(property_exists($configuration, $name), $name . ' is a property');
            $this->assertTrue($configuration->isAttributeSafe($name), $name . ' can be loaded from the form and the JSON import');
            if (Configuration::isDarkColorAttribute($name)) {
                $this->assertContains(substr($name, 0, -4), Configuration::getCssAttributeNames(), $name . ' is the dark variant of a light attribute');
            }
        }
    }

    /**
     * The queue worker renders emails in a console request, which has no headers: the top bar check must not read them
     */
    public function testTheTopBarCheckWorksInAConsoleRequest(): void
    {
        $request = Yii::$app->get('request');
        Yii::$app->set('request', new \yii\console\Request());
        try {
            $configuration = $this->newConfiguration();
            $configuration->topBarSingleRow = false;
            $this->assertFalse($configuration->isTopBarSingleRowRendered());
            $configuration->topBarSingleRow = true;
            $this->assertTrue($configuration->isTopBarSingleRowRendered());
        } finally {
            Yii::$app->set('request', $request);
        }
    }

    public function testBooleanSettingsAreBooleansAfterLoading(): void
    {
        $settings = $this->getCleanThemeModule()->settings;
        $settings->set('hideTopMenuOnScrollDown', '1');
        $settings->set('hideBottomMenuOnScrollDown', '0');
        $settings->set('topBarSingleRow', '0');
        $settings->set('linkColor', '#123456');

        $configuration = $this->newConfiguration();
        $this->assertTrue($configuration->hideTopMenuOnScrollDown);
        $this->assertFalse($configuration->hideBottomMenuOnScrollDown);
        $this->assertFalse($configuration->topBarSingleRow);
        $this->assertFalse($configuration->hideTextInTopMenuItems, 'off by default');
        $this->assertTrue($configuration->iconsInContentLinks, 'on by default');
        $this->assertSame('#123456', $configuration->linkColor);
    }

    public function testSaveNormalizesAndPersistsTheValues(): void
    {
        $configuration = $this->newConfiguration();
        $this->assertTrue($configuration->load(['Configuration' => [
            'linkColor' => '',
            'fontFamily' => 'Open+Sans',
            'headingFontFamily' => '',
            'panelBorderStyle' => 'none',
            'panelBorderWidth' => '3',
            'topBarHeight' => '64',
            'menuStyle' => Configuration::MENU_STYLE_SOFT,
            'hideTopMenuOnScrollDown' => '1',
            'hideBottomMenuOnScrollDown' => '0',
            'iconsInContentLinks' => '0',
        ]]));
        $this->assertTrue($configuration->save(), json_encode($configuration->getErrors()));
        $this->assertFalse($configuration->hasGoogleFontsDownloadFailed(), 'Open Sans is hosted locally: nothing to download');

        $default = new Configuration();
        $reloaded = $this->newConfiguration();
        $this->assertSame($default->linkColor, $reloaded->linkColor, 'an empty value is reset to the default');
        $this->assertSame('Open Sans', $reloaded->fontFamily, 'the "+" of a font name copied from a Google Fonts URL is a space');
        $this->assertSame($default->headingFontFamily, $reloaded->headingFontFamily);
        $this->assertSame('0', $reloaded->panelBorderWidth, 'no border: no width');
        $this->assertSame('64', $reloaded->topBarHeight);
        $this->assertSame(Configuration::MENU_STYLE_SOFT, $reloaded->menuStyle);
        $this->assertTrue($reloaded->hideTopMenuOnScrollDown);
        $this->assertFalse($reloaded->hideBottomMenuOnScrollDown);
        $this->assertFalse($reloaded->iconsInContentLinks, 'the icons in the links under the contents can be turned off');

        $cssVersion = $this->getCleanThemeModule()->settings->get(Configuration::CSS_VERSION_SETTING);
        $this->assertNotEmpty($cssVersion);
        $this->assertStringContainsString(
            urlencode($this->getCleanThemeModule()->getVersion() . '-' . $cssVersion),
            $reloaded->getCssUrl(),
            'the CSS URL changes on each save and module update (cache buster)',
        );
        $this->assertStringContainsString('--hh-fixed-header-height: 94px;', $reloaded->getCss(), 'top bar height + bottom spacing');
    }

    public function testInvalidValuesAreNotSaved(): void
    {
        $configuration = $this->newConfiguration();
        $linkColor = $configuration->linkColor;
        $configuration->linkColor = '#000001';
        $configuration->hideTopMenuOnScrollDown = 'yes';

        $this->assertFalse($configuration->save());
        $this->assertArrayHasKey('hideTopMenuOnScrollDown', $configuration->getErrors());
        $this->assertSame($linkColor, $this->newConfiguration()->linkColor, 'nothing is saved');
    }

    public function testFontSizesSavedInPixelsAreConvertedToRem(): void
    {
        $this->assertSame('0.875', Configuration::fontSizeToRem('0.875'));
        $this->assertSame('4', Configuration::fontSizeToRem('4'));
        $this->assertSame('0.9375', Configuration::fontSizeToRem('15'), 'a size in pixels from before 2.7.0');
        $this->assertSame('', Configuration::fontSizeToRem(''));

        // A setting saved in pixels is shown in rem and written in rem
        $settings = $this->getCleanThemeModule()->settings;
        $settings->set('menuFontSize', '13');
        $configuration = $this->newConfiguration();
        $this->assertSame('0.8125', $configuration->menuFontSize);
        $this->assertStringContainsString('    --hh-ct-menu-font-size: 0.8125rem;' . PHP_EOL, $configuration->getCss());

        // A size in rem above 4 (64px) is refused
        $configuration->fontSize = '14';
        $this->assertFalse($configuration->validate(['fontSize']));
    }

    public function testFontSizesOfEarlierVersionsAreConvertedOnce(): void
    {
        $settings = $this->getCleanThemeModule()->settings;
        $settings->delete(Configuration::FONT_SIZES_IN_REM_SETTING);
        $settings->set('fontSize', '16'); // px
        $settings->set('menuFontSize', '13'); // px
        $settings->set('h1FontSize', '1.5'); // em of the base font size
        $settings->delete('h2FontSize'); // never saved: keeps the default

        Configuration::convertFontSizesToRem($settings);
        Configuration::convertFontSizesToRem($settings); // a second call changes nothing

        $this->assertSame('1', (string)$settings->get('fontSize'));
        $this->assertSame('0.8125', (string)$settings->get('menuFontSize'));
        $this->assertSame('1.5', (string)$settings->get('h1FontSize'), '1.5em of 1rem');
        $this->assertNull($settings->get('h2FontSize'));
        $this->assertTrue((bool)$settings->get(Configuration::FONT_SIZES_IN_REM_SETTING));

        $this->assertSame('1.4875', Configuration::emToRem('1.7', '0.875'));
    }

    public function testCssVariables(): void
    {
        $configuration = new Configuration(['settingsManager' => $this->getCleanThemeModule()->settings]);
        $configuration->linkColor = '#abc';
        $configuration->linkColorDark = '#88c5e8';
        $configuration->topBarHeight = '60';
        $css = $configuration->getCss();

        [$root, $dark] = $this->getCssBlocks($css);

        $this->assertStringContainsString('    --hh-ct-container-max-width: 1600px;' . PHP_EOL, $root);
        $this->assertStringContainsString('    --hh-ct-h1-font-size: 1.4875rem;' . PHP_EOL, $root);
        // The font sizes are in rem (1rem = 16px)
        $this->assertStringContainsString('    --hh-ct-font-size: 0.875rem;' . PHP_EOL, $root);
        $this->assertStringContainsString('    --hh-ct-ph-font-size: 1rem;' . PHP_EOL, $root);
        $this->assertStringContainsString('    --hh-ct-menu-font-size: 0.75rem;' . PHP_EOL, $root);
        $this->assertStringContainsString('    --hh-ct-top-bar-font-size: 0.625rem;' . PHP_EOL, $root);
        // The colors with a HumHub 1.20 design token are written to it, with the `-rgb` list of Bootstrap's ones
        $this->assertStringContainsString('    --bs-tertiary-color: #838383;' . PHP_EOL, $root);
        $this->assertStringContainsString('    --bs-tertiary-color-rgb: 131, 131, 131;' . PHP_EOL, $root);
        $this->assertStringContainsString('    --hh-page-bg: ', $root);
        $this->assertStringNotContainsString('--hh-background-color-main', $css);
        $this->assertStringContainsString('    --hh-text-color-soft3: ', $root, 'no design token for this color');
        $this->assertStringContainsString('    --hh-ct-font-family: "Open Sans", "HumHub Emoji", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;' . PHP_EOL, $root);
        $this->assertStringNotContainsString('--hh-fixed-header-height', $root, 'only for the single-row top bar');
        $this->assertStringContainsString('html.hh-ct-top-bar-single-row {' . PHP_EOL . '    --hh-fixed-header-height: 90px;' . PHP_EOL, $css);

        // Bootstrap 5.3 colors the links from the `-rgb` variables, and swaps them on hover
        $this->assertStringContainsString('    --bs-link-color: #abc;' . PHP_EOL, $root);
        $this->assertStringContainsString('    --bs-link-hover-color: #abc;' . PHP_EOL, $root);
        $this->assertStringContainsString('    --bs-link-color-rgb: 170, 187, 204;' . PHP_EOL, $root);
        $this->assertStringContainsString('    --bs-link-hover-color-rgb: 170, 187, 204;' . PHP_EOL, $root);
        $this->assertStringNotContainsString('#88c5e8', $root, 'no dark mode color in the light mode block');

        // Dark mode: the same variable names, without the `-dark` suffix
        $this->assertStringContainsString('    --bs-link-color: #88c5e8;' . PHP_EOL, $dark);
        $this->assertStringContainsString('    --bs-link-color-rgb: 136, 197, 232;' . PHP_EOL, $dark);
        $this->assertStringContainsString('    --bs-body-bg: #222222;' . PHP_EOL, $dark);
        $this->assertStringContainsString('    --bs-body-bg-rgb: 34, 34, 34;' . PHP_EOL, $dark);
        $this->assertStringNotContainsString('-dark:', $dark);
        $this->assertStringNotContainsString('--hh-ct-font-size', $dark, 'only the colors have a dark variant');

        $this->assertStringNotContainsString('@font-face', $css, 'no downloaded Google Fonts');
    }

    public function testTopBarSingleRowByDefault(): void
    {
        $this->assertTrue($this->newConfiguration()->topBarSingleRow);
    }

    public function testTopBarCssIsTheSameForBothTopBars(): void
    {
        $configuration = new Configuration(['settingsManager' => $this->getCleanThemeModule()->settings]);
        $css = $configuration->getCss();
        $configuration->topBarSingleRow = false;
        $this->assertSame($css, $configuration->getCss(), 'the top bar depends on the device too, given by a class of the html tag');

        // The two-row top bar keeps the HumHub core header and footer heights
        $this->assertSame(0, preg_match('/^:root \{[^}]*--hh-fixed-(header|footer)-height/m', $css));
        $this->assertStringContainsString('html.hh-ct-top-bar-two-rows {' . PHP_EOL . '    --hh-ct-top-bar-height: calc(var(--hh-topbar-height) * 2);' . PHP_EOL . '}', $css);
        $this->assertStringContainsString('    html.hh-ct-top-bar-single-row {' . PHP_EOL . '        --hh-fixed-footer-height: 52px;', $css);
    }

    public function testSingleRowTopBarOnPhonesOnly(): void
    {
        $configuration = new Configuration(['settingsManager' => $this->getCleanThemeModule()->settings]);
        $headers = Yii::$app->request->headers;
        $userAgent = $headers->get('User-Agent');
        try {
            $headers->set('User-Agent', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36');
            $this->assertTrue($configuration->isTopBarSingleRowRendered(), 'option checked');
            $configuration->topBarSingleRow = false;
            $this->assertFalse($configuration->isTopBarSingleRowRendered(), 'computer');

            $headers->set('User-Agent', 'Mozilla/5.0 (iPad; CPU OS 17_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Mobile/15E148 Safari/604.1');
            $this->assertFalse($configuration->isTopBarSingleRowRendered(), 'tablet');

            $headers->set('User-Agent', 'Mozilla/5.0 (Linux; Android 14; Pixel 8) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36');
            $this->assertTrue($configuration->isTopBarSingleRowRendered(), 'phone');
        } finally {
            $userAgent === null ? $headers->remove('User-Agent') : $headers->set('User-Agent', $userAgent);
        }
    }

    public function testLinkColorRgbIsSkippedForOtherColorFormats(): void
    {
        $configuration = new Configuration(['settingsManager' => $this->getCleanThemeModule()->settings]);
        $configuration->linkColor = 'rgb(1, 2, 3)';
        [$root] = $this->getCssBlocks($configuration->getCss());

        $this->assertStringContainsString('    --bs-link-hover-color: rgb(1, 2, 3);' . PHP_EOL, $root);
        $this->assertStringNotContainsString('--bs-link-color-rgb', $root, 'an invalid `-rgb` value would break all links');
    }

    public function testGoogleFontsUrlSkipsTheLocallyHostedFonts(): void
    {
        $configuration = new Configuration(['settingsManager' => $this->getCleanThemeModule()->settings]);
        $url = static function (string $font, string $headingFont) use ($configuration): ?string {
            $configuration->fontFamily = $font;
            $configuration->headingFontFamily = $headingFont;
            return $configuration->getGoogleFontsCss2Url();
        };

        $this->assertNull($url('Open Sans', 'Open Sans'), 'Open Sans is shipped with the theme');
        $this->assertSame('https://fonts.googleapis.com/css2?family=Fira+Sans' . Configuration::GOOGLE_FONTS_CSS2_URL_SUFFIX, $url('Fira Sans', 'Fira Sans'), 'loaded once');
        $this->assertSame('https://fonts.googleapis.com/css2?family=Roboto+Slab' . Configuration::GOOGLE_FONTS_CSS2_URL_SUFFIX, $url('Open Sans', 'Roboto Slab'));
        $this->assertSame('https://fonts.googleapis.com/css2?family=Lato&family=Merriweather' . Configuration::GOOGLE_FONTS_CSS2_URL_SUFFIX, $url('Lato', 'Merriweather'));

        $locallyHostedFonts = Module::$locallyHostedFonts;
        Module::$locallyHostedFonts[] = 'Lato';
        try {
            $this->assertSame('https://fonts.googleapis.com/css2?family=Merriweather' . Configuration::GOOGLE_FONTS_CSS2_URL_SUFFIX, $url('Lato', 'Merriweather'), 'a font added by another module');
        } finally {
            Module::$locallyHostedFonts = $locallyHostedFonts;
        }
    }

    public function testExportedJsonCanBeImported(): void
    {
        $module = $this->getCleanThemeModule();
        $module->settings->set('linkColor', '#123456');
        $module->settings->set('hideTopMenuOnScrollDown', '1');
        $module->configuration->loadBySettings();

        /** @var ConfigController $controller */
        [$controller] = Yii::$app->createController('clean-theme/config');
        $controller->actionDownloadJson();
        $json = json_decode((string)Yii::$app->response->content, true);
        Yii::$app->response->clear();
        $this->assertSame('#123456', $json['linkColor']);
        $this->assertTrue($json['hideTopMenuOnScrollDown']);

        // Another site: other values, and a JSON from another module version
        $module->settings->set('linkColor', '#654321');
        $module->settings->set('hideTopMenuOnScrollDown', '0');
        $module->configuration->loadBySettings();
        $json['unknownAttribute'] = 'ignored';
        // An option without a field since HumHub 1.20 (no token to drive), as in the exports of earlier versions
        $json['textColorSoft3'] = '#abcdef';
        // A font size in pixels, as in the exports of earlier versions
        $json['phFontSize'] = '18';
        $this->assertTrue($json[Configuration::FONT_SIZES_IN_REM_SETTING], 'the export says its sizes are in rem');
        $json['h1FontSize'] = '1.5';

        $file = tempnam(sys_get_temp_dir(), 'clean-theme');
        file_put_contents($file, json_encode($json));
        $_FILES = ['UploadConfiguration' => [
            'name' => ['jsonConfigurationFile' => 'humhub-clean-theme-configuration.json'],
            'type' => ['jsonConfigurationFile' => 'application/json'],
            'tmp_name' => ['jsonConfigurationFile' => $file],
            'error' => ['jsonConfigurationFile' => UPLOAD_ERR_OK],
            'size' => ['jsonConfigurationFile' => filesize($file)],
        ]];
        UploadedFile::reset();
        try {
            $this->assertTrue((new UploadConfiguration())->save());
        } finally {
            $_FILES = [];
            UploadedFile::reset();
            unlink($file);
        }

        $reloaded = $this->newConfiguration();
        $this->assertSame('#123456', $reloaded->linkColor);
        $this->assertTrue($reloaded->hideTopMenuOnScrollDown);
        $this->assertSame('#abcdef', $reloaded->textColorSoft3, 'still imported, though it has no field');
        $this->assertSame('1.125', $reloaded->phFontSize, 'converted to rem');
        $this->assertSame('1.5', $reloaded->h1FontSize, 'already in rem');
    }

    public function testHeadingSizesOfAnEarlierExportAreConvertedFromEm(): void
    {
        $json = ['fontSize' => '16', 'h1FontSize' => '1.5', 'h2FontSize' => '1.25']; // px and em, no rem marker

        $file = tempnam(sys_get_temp_dir(), 'clean-theme');
        file_put_contents($file, json_encode($json));
        $_FILES = ['UploadConfiguration' => [
            'name' => ['jsonConfigurationFile' => 'humhub-clean-theme-configuration.json'],
            'type' => ['jsonConfigurationFile' => 'application/json'],
            'tmp_name' => ['jsonConfigurationFile' => $file],
            'error' => ['jsonConfigurationFile' => UPLOAD_ERR_OK],
            'size' => ['jsonConfigurationFile' => filesize($file)],
        ]];
        UploadedFile::reset();
        try {
            $this->assertTrue((new UploadConfiguration())->save());
        } finally {
            $_FILES = [];
            UploadedFile::reset();
            unlink($file);
        }

        $reloaded = $this->newConfiguration();
        $this->assertSame('1', $reloaded->fontSize);
        $this->assertSame('1.5', $reloaded->h1FontSize, '1.5em of 16px = 1.5rem');
        $this->assertSame('1.25', $reloaded->h2FontSize);
    }

    /**
     * @return string[] the `:root` and the `[data-bs-theme="dark"]` blocks
     */
    private function getCssBlocks(string $css): array
    {
        $this->assertSame(1, preg_match('/^:root \{(.*?)^}/ms', $css, $root));
        $this->assertSame(1, preg_match('/^\[data-bs-theme="dark"] \{(.*?)^}/ms', $css, $dark));

        return [$root[1], $dark[1]];
    }
}
