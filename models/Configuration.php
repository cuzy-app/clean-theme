<?php

/**
 * Clean Theme
 * @link https://github.com/cuzy-app/clean-theme
 * @license https://github.com/cuzy-app/clean-theme/blob/master/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [CUZY.app](https://www.cuzy.app)
 */

namespace humhub\modules\cleanTheme\models;

use humhub\components\SettingsManager;
use humhub\helpers\DeviceDetectorHelper;
use humhub\modules\cleanTheme\Module;
use humhub\modules\cleanTheme\services\GoogleFontsService;
use humhub\widgets\bootstrap\Button;
use humhub\widgets\bootstrap\Link;
use Yii;
use yii\base\Model;
use yii\helpers\Inflector;
use yii\helpers\Url;

/**
 *
 * @property-read string $googleFontsCss2UrlParams
 * @property-read array $specialColorCssVariables
 */
class Configuration extends Model
{
    /**
     * Setting storing the version of the generated CSS (changed on each save), used as a cache buster
     * @since 2.5.1
     */
    public const CSS_VERSION_SETTING = 'cssVersion';
    public const BOOTSTRAP_CSS_PREFIX = '--bs-';
    public const HUMHUB_CSS_PREFIX = '--hh-';
    public const CLEAN_THEME_CSS_PREFIX = '--hh-ct-';
    public const TOP_BAR_BOTTOM_SPACING = 30;
    public const TOP_BAR_HEIGHT_SM = 50;
    /**
     * Height of the two-row top bar (HumHub core `_topbar.scss`: 2 rows of `--hh-topbar-height`), see `isTopBarSingleRowRendered()`
     * @since 2.7.0
     */
    public const TOP_BAR_HEIGHT_TWO_ROWS = 'calc(var(--hh-topbar-height) * 2)';
    public const TOP_BAR_BOTTOM_SPACING_SM = 5;
    /**
     * Classes of the `html` tag for the top bar rendered for the request (see `isTopBarSingleRowRendered()`)
     * @since 2.7.0
     */
    public const HTML_CLASS_TOP_BAR_SINGLE_ROW = 'hh-ct-top-bar-single-row';
    public const HTML_CLASS_TOP_BAR_TWO_ROWS = 'hh-ct-top-bar-two-rows';
    public const BOTTOM_BAR_HEIGHT_XS = 50;
    public const MENU_STYLE_BACKGROUND = 'background';
    public const MENU_STYLE_BORDERED = 'bordered';
    public const MENU_STYLE_SOFT = 'soft';
    /**
     * Appended to the Google Fonts stylesheet URL (see `getGoogleFontsCss2Url()`).
     * Don't replace with :wght@100..900 because some fonts such as Quicksand won't load because of the missing font weight
     * @since 2.6.0
     */
    public const GOOGLE_FONTS_CSS2_URL_SUFFIX = ':wght@100;200;300;400;500;600;700;800;900&display=swap';

    /**
     * CSS variables of the color attributes whose role has a HumHub 1.20 design token (Bootstrap's semantic variables,
     * or `--hh-*` for the roles Bootstrap lacks): the former `--hh-text-color-*` and `--hh-background-color-*`
     * variables are no longer read by the core, which declares them as aliases of these tokens. The other attributes
     * use their prefix (`CSS_ATTRIBUTE_PREFIXES`) and name. Same names for the dark mode attributes.
     * @since 2.7.0
     */
    public const CSS_VARIABLE_NAMES = [
        'textColorMain' => '--bs-body-color',
        'textColorHighlight' => '--bs-emphasis-color',
        'textColorSecondary' => '--bs-secondary-color',
        'textColorSoft2' => '--bs-tertiary-color',
        'backgroundColorMain' => '--bs-body-bg',
        'backgroundColorSecondary' => '--bs-tertiary-bg',
        'backgroundColorPage' => '--hh-page-bg',
        'backgroundColorHighlight' => '--bs-accent-bg-subtle',
        'backgroundColorHighlightSoft' => '--hh-accent-bg-soft',
    ];

    /**
     * Font sizes in rem (1rem being the browser's font size, 16px by default), so that the text follows the font size
     * chosen in the browser. Values saved in pixels before 2.7.0 are converted, see `fontSizeToRem()`
     * @since 2.7.0
     */
    public const FONT_SIZE_ATTRIBUTES = ['fontSize', 'phFontSize', 'menuFontSize', 'topBarFontSize'];

    /**
     * Largest font size in rem accepted for `FONT_SIZE_ATTRIBUTES` (64px); a larger value is a size in pixels
     * @since 2.7.0
     */
    public const MAX_FONT_SIZE_REM = 4;

    /**
     * Heading font sizes in rem; before 2.7.0 they were in em (relative to the base font size), see
     * `convertFontSizesToRem()`
     * @since 2.7.0
     */
    public const HEADING_FONT_SIZE_ATTRIBUTES = [
        'h1FontSize', 'h1StreamFontSize', 'h2FontSize', 'h2StreamFontSize',
        'h3FontSize', 'h4FontSize', 'h5FontSize', 'h6FontSize',
    ];

    /**
     * Setting (and key of the exported configuration) set once the font sizes are in rem: base, panel heading,
     * menu and top bar sizes were in pixels before 2.7.0, the heading sizes in em
     * @since 2.7.0
     */
    public const FONT_SIZES_IN_REM_SETTING = 'fontSizesInRem';

    /**
     * Bootstrap colors read by its utilities from an `r, g, b` list (`{name}-rgb`), generated with the color
     * @since 2.7.0
     */
    private const CSS_VARIABLES_WITH_RGB = [
        '--bs-body-color',
        '--bs-emphasis-color',
        '--bs-secondary-color',
        '--bs-tertiary-color',
        '--bs-body-bg',
        '--bs-tertiary-bg',
    ];

    /**
     * This list must contain all CSS attribute names
     */
    public const CSS_ATTRIBUTE_PREFIXES = [
        'containerMaxWidth' => self::CLEAN_THEME_CSS_PREFIX,
        'linkColor' => self::BOOTSTRAP_CSS_PREFIX,
        'textColorHeading' => self::CLEAN_THEME_CSS_PREFIX,
        'textColorMain' => self::HUMHUB_CSS_PREFIX,
        'textColorDefault' => self::HUMHUB_CSS_PREFIX,
        'textColorSecondary' => self::HUMHUB_CSS_PREFIX,
        'textColorHighlight' => self::HUMHUB_CSS_PREFIX,
        'textColorSoft' => self::HUMHUB_CSS_PREFIX,
        'textColorSoft2' => self::HUMHUB_CSS_PREFIX,
        'textColorSoft3' => self::HUMHUB_CSS_PREFIX,
        'textColorContrast' => self::HUMHUB_CSS_PREFIX,
        'backgroundColorMain' => self::HUMHUB_CSS_PREFIX,
        'backgroundColorSecondary' => self::HUMHUB_CSS_PREFIX,
        'backgroundColorPage' => self::HUMHUB_CSS_PREFIX,
        'backgroundColorHighlight' => self::HUMHUB_CSS_PREFIX,
        'backgroundColorHighlightSoft' => self::HUMHUB_CSS_PREFIX,
        'fontFamily' => self::CLEAN_THEME_CSS_PREFIX,
        'fontSize' => self::CLEAN_THEME_CSS_PREFIX,
        'fontWeight' => self::CLEAN_THEME_CSS_PREFIX,
        'fontBoldWeight' => self::CLEAN_THEME_CSS_PREFIX,
        'headingFontFamily' => self::CLEAN_THEME_CSS_PREFIX,
        'phFontSize' => self::CLEAN_THEME_CSS_PREFIX,
        'h1FontSize' => self::CLEAN_THEME_CSS_PREFIX,
        'h1StreamFontSize' => self::CLEAN_THEME_CSS_PREFIX,
        'h2FontSize' => self::CLEAN_THEME_CSS_PREFIX,
        'h2StreamFontSize' => self::CLEAN_THEME_CSS_PREFIX,
        'h3FontSize' => self::CLEAN_THEME_CSS_PREFIX,
        'h4FontSize' => self::CLEAN_THEME_CSS_PREFIX,
        'h5FontSize' => self::CLEAN_THEME_CSS_PREFIX,
        'h6FontSize' => self::CLEAN_THEME_CSS_PREFIX,
        'phFontWeight' => self::CLEAN_THEME_CSS_PREFIX,
        'panelBorderWidth' => self::CLEAN_THEME_CSS_PREFIX,
        'panelBorderStyle' => self::CLEAN_THEME_CSS_PREFIX,
        'panelBorderColor' => self::CLEAN_THEME_CSS_PREFIX,
        'panelBorderRadius' => self::CLEAN_THEME_CSS_PREFIX,
        'panelBoxShadow' => self::CLEAN_THEME_CSS_PREFIX,
        'menuFontSize' => self::CLEAN_THEME_CSS_PREFIX,
        'menuTextColor' => self::CLEAN_THEME_CSS_PREFIX,
        'menuBorderColor' => self::CLEAN_THEME_CSS_PREFIX,
        'topBarHeight' => self::CLEAN_THEME_CSS_PREFIX,
        'topBarFontSize' => self::CLEAN_THEME_CSS_PREFIX,
        'topMenuNavJustifyContent' => self::CLEAN_THEME_CSS_PREFIX,
        'topMenuBackgroundColor' => self::CLEAN_THEME_CSS_PREFIX,
        'topMenuTextColor' => self::CLEAN_THEME_CSS_PREFIX,
        'topMenuButtonHoverBackgroundColor' => self::CLEAN_THEME_CSS_PREFIX,
        'topMenuButtonHoverTextColor' => self::CLEAN_THEME_CSS_PREFIX,
        'bottomMenuBackgroundColor' => self::CLEAN_THEME_CSS_PREFIX,
        'bottomMenuTextColor' => self::CLEAN_THEME_CSS_PREFIX,

        // Dark mode colors
        'linkColorDark' => self::BOOTSTRAP_CSS_PREFIX,
        'textColorHeadingDark' => self::CLEAN_THEME_CSS_PREFIX,
        'textColorMainDark' => self::HUMHUB_CSS_PREFIX,
        'textColorDefaultDark' => self::HUMHUB_CSS_PREFIX,
        'textColorSecondaryDark' => self::HUMHUB_CSS_PREFIX,
        'textColorHighlightDark' => self::HUMHUB_CSS_PREFIX,
        'textColorSoftDark' => self::HUMHUB_CSS_PREFIX,
        'textColorSoft2Dark' => self::HUMHUB_CSS_PREFIX,
        'textColorSoft3Dark' => self::HUMHUB_CSS_PREFIX,
        'textColorContrastDark' => self::HUMHUB_CSS_PREFIX,
        'backgroundColorMainDark' => self::HUMHUB_CSS_PREFIX,
        'backgroundColorSecondaryDark' => self::HUMHUB_CSS_PREFIX,
        'backgroundColorPageDark' => self::HUMHUB_CSS_PREFIX,
        'backgroundColorHighlightDark' => self::HUMHUB_CSS_PREFIX,
        'backgroundColorHighlightSoftDark' => self::HUMHUB_CSS_PREFIX,
        'panelBorderColorDark' => self::CLEAN_THEME_CSS_PREFIX,
        'menuTextColorDark' => self::CLEAN_THEME_CSS_PREFIX,
        'menuBorderColorDark' => self::CLEAN_THEME_CSS_PREFIX,
        'topMenuBackgroundColorDark' => self::CLEAN_THEME_CSS_PREFIX,
        'topMenuTextColorDark' => self::CLEAN_THEME_CSS_PREFIX,
        'topMenuButtonHoverBackgroundColorDark' => self::CLEAN_THEME_CSS_PREFIX,
        'topMenuButtonHoverTextColorDark' => self::CLEAN_THEME_CSS_PREFIX,
        'bottomMenuBackgroundColorDark' => self::CLEAN_THEME_CSS_PREFIX,
        'bottomMenuTextColorDark' => self::CLEAN_THEME_CSS_PREFIX,
    ];

    /**
     * This list must contain all CSS attribute names
     */
    public const CSS_ATTRIBUTE_UNITS = [
        'containerMaxWidth' => 'px',
        'linkColor' => '',
        'textColorHeading' => '',
        'textColorMain' => '',
        'textColorDefault' => '',
        'textColorSecondary' => '',
        'textColorHighlight' => '',
        'textColorSoft' => '',
        'textColorSoft2' => '',
        'textColorSoft3' => '',
        'textColorContrast' => '',
        'backgroundColorMain' => '',
        'backgroundColorSecondary' => '',
        'backgroundColorPage' => '',
        'backgroundColorHighlight' => '',
        'backgroundColorHighlightSoft' => '',
        'fontFamily' => '',
        'fontSize' => 'rem',
        'fontWeight' => '',
        'fontBoldWeight' => '',
        'headingFontFamily' => '',
        'phFontSize' => 'rem',
        'h1FontSize' => 'rem',
        'h1StreamFontSize' => 'rem',
        'h2FontSize' => 'rem',
        'h2StreamFontSize' => 'rem',
        'h3FontSize' => 'rem',
        'h4FontSize' => 'rem',
        'h5FontSize' => 'rem',
        'h6FontSize' => 'rem',
        'phFontWeight' => '',
        'panelBorderWidth' => 'px',
        'panelBorderStyle' => '',
        'panelBorderColor' => '',
        'panelBorderRadius' => 'px',
        'panelBoxShadow' => '',
        'menuFontSize' => 'rem',
        'menuTextColor' => '',
        'menuBorderColor' => '',
        'topBarHeight' => 'px',
        'topBarFontSize' => 'rem',
        'topMenuNavJustifyContent' => '',
        'topMenuBackgroundColor' => '',
        'topMenuTextColor' => '',
        'topMenuButtonHoverBackgroundColor' => '',
        'topMenuButtonHoverTextColor' => '',
        'bottomMenuBackgroundColor' => '',
        'bottomMenuTextColor' => '',

        // Dark mode colors
        'linkColorDark' => '',
        'textColorHeadingDark' => '',
        'textColorMainDark' => '',
        'textColorDefaultDark' => '',
        'textColorSecondaryDark' => '',
        'textColorHighlightDark' => '',
        'textColorSoftDark' => '',
        'textColorSoft2Dark' => '',
        'textColorSoft3Dark' => '',
        'textColorContrastDark' => '',
        'backgroundColorMainDark' => '',
        'backgroundColorSecondaryDark' => '',
        'backgroundColorPageDark' => '',
        'backgroundColorHighlightDark' => '',
        'backgroundColorHighlightSoftDark' => '',
        'panelBorderColorDark' => '',
        'menuTextColorDark' => '',
        'menuBorderColorDark' => '',
        'topMenuBackgroundColorDark' => '',
        'topMenuTextColorDark' => '',
        'topMenuButtonHoverBackgroundColorDark' => '',
        'topMenuButtonHoverTextColorDark' => '',
        'bottomMenuBackgroundColorDark' => '',
        'bottomMenuTextColorDark' => '',
    ];

    public SettingsManager $settingsManager;

    public string $containerMaxWidth = '1600';
    public string $linkColor = '#1A7DB2';
    public string $textColorHeading = '#37474f';
    public string $textColorMain = '#31414a';
    public string $textColorDefault = '#4b4b4b';
    public string $textColorSecondary = '#7a7a7a';
    public string $textColorHighlight = '#242424';
    public string $textColorSoft = '#555555';
    public string $textColorSoft2 = '#838383';
    public string $textColorSoft3 = '#bac2c7';
    public string $textColorContrast = '#ffffff';
    public string $backgroundColorMain = '#ffffff';
    public string $backgroundColorSecondary = '#f7f7f7';
    public string $backgroundColorPage = '#f1f4f5';
    public string $backgroundColorHighlight = '#daf0f3';
    public string $backgroundColorHighlightSoft = '#f2f9fb';
    public string $fontSize = '0.875'; // 14px
    public string $fontFamily = 'Open Sans';
    public string $fontWeight = '400';
    public string $fontBoldWeight = '700';
    public string $headingFontFamily = 'Open Sans';
    public string $phFontSize = '1'; // Panel Heading, 16px
    public string $h1FontSize = '1.4875'; // 23.8px
    public string $h1StreamFontSize = '1.2688'; // 20.3px
    public string $h2FontSize = '1.3125'; // 21px
    public string $h2StreamFontSize = '1.1375'; // 18.2px
    public string $h3FontSize = '1.05'; // 16.8px
    public string $h4FontSize = '0.9625'; // 15.4px
    public string $h5FontSize = '0.875'; // 14px
    public string $h6FontSize = '0.7438'; // 11.9px
    public string $phFontWeight = '700'; // Panel Heading
    public string $panelBorderWidth = '1';
    public string $panelBorderStyle = 'solid';
    public string $panelBorderColor = '#d2d3e4';
    public string $panelBorderRadius = '4';
    public string $panelBoxShadow = '0 1px 10px #00000019';
    public string $menuFontSize = '0.75'; // 12px
    public string $menuTextColor = '#31414a';
    public string $menuBorderColor = '#e4eaec';
    public string $menuStyle = self::MENU_STYLE_BACKGROUND;
    /**
     * Logo, navigation and account menu in a single top bar. If false, the HumHub core two-row top bar is used
     * on computers and tablets (see `isTopBarSingleRowRendered()`).
     * @since 2.7.0
     */
    public string|bool $topBarSingleRow = true;
    public string $topBarHeight = '50';
    public string $topBarFontSize = '0.625'; // 10px
    public string $topMenuNavJustifyContent = 'center';
    public string $topMenuBackgroundColor = '#ffffff';
    public string $topMenuTextColor = '#31414a';
    public string $topMenuButtonHoverBackgroundColor = '#f7f7f7';
    public string $topMenuButtonHoverTextColor = '#242424';
    public string $bottomMenuBackgroundColor = '#f7f7f7';
    public string $bottomMenuTextColor = '#31414a';
    public string|bool $hideTopMenuOnScrollDown = false;
    public string|bool $hideBottomMenuOnScrollDown = false;
    public string|bool $hideTextInBottomMenuItems = false;
    /**
     * On large screens, the top menu buttons show only their icon, their text being shown in a tooltip
     * @since 2.7.0
     */
    public string|bool $hideTextInTopMenuItems = false;
    /**
     * The links under the contents of the streams (Comment, Like…) show an icon instead of their text
     * @since 2.7.0
     */
    public string|bool $iconsInContentLinks = true;

    /**
     * Whether the Google Fonts could not be downloaded on the last `save()` (see `GoogleFontsService::download()`)
     */
    private bool $_googleFontsDownloadFailed = false;

    // Dark mode colors
    public string $linkColorDark = '#88c5e8'; // Based on mix(white, $primary, 10%)
    public string $textColorHeadingDark = '#e0e3e5'; // Lighter version of textColorHeading
    public string $textColorMainDark = '#dddddd'; // From $body-color-dark
    public string $textColorDefaultDark = '#f0f0f0'; // From the former $text-color-default-dark
    public string $textColorSecondaryDark = '#bbbbbb'; // From $body-secondary-color-dark
    public string $textColorHighlightDark = '#ffffff'; // From $body-emphasis-color-dark
    public string $textColorSoftDark = '#dddddd'; // From the former $text-color-soft-dark
    public string $textColorSoft2Dark = '#cccccc'; // From $body-tertiary-color-dark
    public string $textColorSoft3Dark = '#7b7773'; // From the former $text-color-soft3-dark
    public string $textColorContrastDark = '#ffffff'; // From the former $text-color-contrast-dark
    public string $backgroundColorMainDark = '#222222'; // From $body-bg-dark
    public string $backgroundColorSecondaryDark = '#333333'; // From $body-tertiary-bg-dark
    public string $backgroundColorPageDark = '#000000'; // From $hh-page-bg-dark
    public string $backgroundColorHighlightDark = '#054254'; // Based on rgba($info, 0.2)
    public string $backgroundColorHighlightSoftDark = '#1a2326'; // Based on darken(desaturate(adjust-hue($info, 6), 16), 55)
    // Add these properties
    public string $panelBorderColorDark = '#1f2225'; // From $input-border-color-dark
    public string $menuTextColorDark = '#dddddd'; // From $body-color-dark
    public string $menuBorderColorDark = '#333333'; // Darker version of menuBorderColor
    public string $topMenuBackgroundColorDark = '#222222'; // From $body-bg-dark
    public string $topMenuTextColorDark = '#dddddd'; // From $body-color-dark
    public string $topMenuButtonHoverBackgroundColorDark = '#333333'; // From $body-tertiary-bg-dark
    public string $topMenuButtonHoverTextColorDark = '#ffffff'; // From $body-emphasis-color-dark
    public string $bottomMenuBackgroundColorDark = '#222222'; // From $body-bg-dark
    public string $bottomMenuTextColorDark = '#dddddd'; // From $body-color-dark

    public static function getJustifyContentOptions(): array
    {
        return [
            'center' => Yii::t('CleanThemeModule.config', 'Items centered'),
            'flex-start' => Yii::t('CleanThemeModule.config', 'Items grouped on the left'),
            'flex-end' => Yii::t('CleanThemeModule.config', 'Items grouped on the right'),
            'space-between' => Yii::t('CleanThemeModule.config', 'Items are evenly distributed; first item is on the left, last item on the right'),
            'space-around' => Yii::t('CleanThemeModule.config', 'Items are evenly distributed with equal space around them'),
        ];
    }

    public static function getBorderStyleOptions()
    {
        return [
            'none' => 'None',
            'solid' => 'Solid',
            'inset' => 'Inset',
            'outset' => 'Outset',
        ];
    }

    public static function getMenuStyleOptions()
    {
        return [
            self::MENU_STYLE_BACKGROUND => Yii::t('CleanThemeModule.config', 'Full primary color background for active items'),
            self::MENU_STYLE_BORDERED => Yii::t('CleanThemeModule.config', 'Distinct accent color for active items'),
            self::MENU_STYLE_SOFT => Yii::t('CleanThemeModule.config', 'Soft highlight background with primary color text for active items'),
        ];
    }

    public static function getCssAttributeNames()
    {
        return array_keys(static::CSS_ATTRIBUTE_UNITS);
    }

    public static function getAllAttributeNames()
    {
        return array_merge(static::getCssAttributeNames(), [
            'menuStyle',
            'topBarSingleRow',
            'hideTopMenuOnScrollDown',
            'hideBottomMenuOnScrollDown',
            'hideTextInBottomMenuItems',
            'hideTextInTopMenuItems',
            'iconsInContentLinks',
        ]);
    }

    private static function isFontAttribute($attributeName): bool
    {
        return str_ends_with((string) $attributeName, 'ontFamily');
    }

    /**
     * Companion CSS variables that a generated one cannot do without.
     *
     * Bootstrap 5.3 colors links with `rgba(var(--bs-link-color-rgb), var(--bs-link-opacity, 1))`
     * and swaps `--bs-link-color-rgb` for `--bs-link-hover-color-rgb` on hover (see
     * `@vendor/twbs/bootstrap/scss/_reboot.scss`), so `--bs-link-color` alone changes nothing:
     * the `-rgb` companion and the hover pair have to be written as well. The hover color repeats
     * the link color, as the HumHub core does (`$link-hover-color: $link-color`).
     *
     * The `-rgb` companions need the color as an `r, g, b` list: it is computed from a hexadecimal color
     * (the format of the configuration color inputs). For any other color format, they are skipped.
     *
     * @param string $cssVarName CSS variable name, without the `-dark` suffix of a dark mode attribute
     * @param string $value Value of the generated CSS variable
     * @param string $indent Indentation of the generated line
     * @since 2.5.0
     */
    private static function getCompanionCssVariables(string $cssVarName, string $value, string $indent): string
    {
        if (in_array($cssVarName, self::CSS_VARIABLES_WITH_RGB, true)) {
            $rgb = static::hexColorToRgb($value);
            return $rgb === null ? '' : $indent . $cssVarName . '-rgb: ' . $rgb . ';' . PHP_EOL;
        }

        if ($cssVarName !== '--bs-link-color') {
            return '';
        }

        $css = $indent . '--bs-link-hover-color: ' . $value . ';' . PHP_EOL;

        $rgb = static::hexColorToRgb($value);
        if ($rgb !== null) {
            $css .= $indent . '--bs-link-color-rgb: ' . $rgb . ';' . PHP_EOL
                . $indent . '--bs-link-hover-color-rgb: ' . $rgb . ';' . PHP_EOL;
        }

        return $css;
    }

    /**
     * @param string $name Configuration attribute name
     * @return string CSS variable name; a dark mode attribute without a design token keeps the `-dark` suffix of its
     * name, which the caller removes
     * @since 2.7.0
     */
    private static function getCssVariableName(string $name): string
    {
        $lightName = preg_replace('/Dark$/', '', $name);
        if (isset(self::CSS_VARIABLE_NAMES[$lightName])) {
            return self::CSS_VARIABLE_NAMES[$lightName];
        }

        return (self::CSS_ATTRIBUTE_PREFIXES[$name] ?? self::CLEAN_THEME_CSS_PREFIX) . Inflector::camel2id($name);
    }

    /**
     * @return string|null `r, g, b` list, or null if the color is not a hexadecimal color (`#rgb` or `#rrggbb`)
     * @since 2.5.1
     */
    private static function hexColorToRgb(string $color): ?string
    {
        $hex = ltrim(trim($color), '#');
        if (!preg_match('/^(?:[0-9a-f]{3}|[0-9a-f]{6})$/i', $hex)) {
            return null;
        }
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }

        return implode(', ', array_map('hexdec', str_split($hex, 2)));
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [array_merge(static::getCssAttributeNames(), ['menuStyle']), 'string'],
            [array_merge(self::FONT_SIZE_ATTRIBUTES, self::HEADING_FONT_SIZE_ATTRIBUTES), 'number', 'min' => 0.25, 'max' => self::MAX_FONT_SIZE_REM],
            [['topBarSingleRow', 'hideTopMenuOnScrollDown', 'hideBottomMenuOnScrollDown', 'hideTextInBottomMenuItems', 'hideTextInTopMenuItems', 'iconsInContentLinks'], 'boolean'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        $variantForDarkModeLabel = Yii::t('CleanThemeModule.config', 'Dark mode');

        return [
            'containerMaxWidth' => Yii::t('CleanThemeModule.config', 'Main content container width'),
            'linkColor' => Yii::t('CleanThemeModule.config', 'Main color for links'),
            'textColorHeading' => Yii::t('CleanThemeModule.config', 'Headings text color'),
            'textColorMain' => Yii::t('CleanThemeModule.config', 'Main text color'),
            'textColorDefault' => Yii::t('CleanThemeModule.config', 'Default text color for icons, buttons, etc.'),
            'textColorSecondary' => Yii::t('CleanThemeModule.config', 'Secondary text color for some icons, buttons, etc.'),
            'textColorHighlight' => Yii::t('CleanThemeModule.config', 'Text highlight color for some active links, hover links, etc.'),
            'textColorSoft' => Yii::t('CleanThemeModule.config', 'Soft text color for side information like dates, placeholder, some dropdown headers'),
            'textColorSoft2' => Yii::t('CleanThemeModule.config', 'Soft text color 2 for other side information like wall entry links (like/comment), help blocks in forms, etc.'),
            'textColorSoft3' => Yii::t('CleanThemeModule.config', 'Soft text color 3 for placeholders, grid view summary, etc.'),
            'textColorContrast' => Yii::t('CleanThemeModule.config', 'Contrast text color for "primary", "info", "success", "warning", "danger" buttons, etc.'),
            'backgroundColorMain' => Yii::t('CleanThemeModule.config', 'Main background color which should be in contrast with main, secondary and other text colors'),
            'backgroundColorSecondary' => Yii::t('CleanThemeModule.config', 'Secondary background color used for tabs, etc.'),
            'backgroundColorPage' => Yii::t('CleanThemeModule.config', 'Background color for page body and UI components such as comment box, etc.'),
            'backgroundColorHighlight' => Yii::t('CleanThemeModule.config', 'Highlight color for informative backgrounds (e.g. Comment Permalinks, Shared items, Wiki active page navigation, Messenger bubbles)'),
            'backgroundColorHighlightSoft' => Yii::t('CleanThemeModule.config', 'Soft highlight color for informative backgrounds (e.g. Wiki active category)'),
            'fontFamily' => Yii::t('CleanThemeModule.config', 'Font family'),
            'fontSize' => Yii::t('CleanThemeModule.config', 'Font size'),
            'fontWeight' => Yii::t('CleanThemeModule.config', 'Font weight'),
            'fontBoldWeight' => Yii::t('CleanThemeModule.config', 'Bold font weight'),
            'headingFontFamily' => Yii::t('CleanThemeModule.config', 'Font family'),
            'phFontSize' => Yii::t('CleanThemeModule.config', 'Panels heading font size'),
            'h1FontSize' => Yii::t('CleanThemeModule.config', '1st level header font size'),
            'h1StreamFontSize' => Yii::t('CleanThemeModule.config', '1st level header font size in stream'),
            'h2FontSize' => Yii::t('CleanThemeModule.config', '2nd level header font size'),
            'h2StreamFontSize' => Yii::t('CleanThemeModule.config', '2nd level header font size in stream'),
            'h3FontSize' => Yii::t('CleanThemeModule.config', '3rd level header font size'),
            'h4FontSize' => Yii::t('CleanThemeModule.config', '4th level header font size'),
            'h5FontSize' => Yii::t('CleanThemeModule.config', '5th level header font size'),
            'h6FontSize' => Yii::t('CleanThemeModule.config', '6th level header font size'),
            'phFontWeight' => Yii::t('CleanThemeModule.config', 'Panels heading font weight'),
            'panelBorderWidth' => Yii::t('CleanThemeModule.config', 'Panels border width'),
            'panelBorderStyle' => Yii::t('CleanThemeModule.config', 'Panels border style'),
            'panelBorderColor' => Yii::t('CleanThemeModule.config', 'Panels border color'),
            'panelBorderRadius' => Yii::t('CleanThemeModule.config', 'Panels border radius'),
            'panelBoxShadow' => Yii::t('CleanThemeModule.config', 'Panels box shadow'),
            'menuFontSize' => Yii::t('CleanThemeModule.config', 'Font size'),
            'menuTextColor' => Yii::t('CleanThemeModule.config', 'Text color'),
            'menuBorderColor' => Yii::t('CleanThemeModule.config', 'Border color (tab and dropdown menus)'),
            'menuStyle' => Yii::t('CleanThemeModule.config', 'Menu style'),
            'topBarSingleRow' => Yii::t('CleanThemeModule.config', 'Single-row top bar'),
            'topBarHeight' => Yii::t('CleanThemeModule.config', 'Top bar height'),
            'topBarFontSize' => Yii::t('CleanThemeModule.config', 'Button font size'),
            'topMenuNavJustifyContent' => Yii::t('CleanThemeModule.config', 'Navigation alignment'),
            'topMenuBackgroundColor' => Yii::t('CleanThemeModule.config', 'Background color'),
            'topMenuTextColor' => Yii::t('CleanThemeModule.config', 'Text color'),
            'topMenuButtonHoverBackgroundColor' => Yii::t('CleanThemeModule.config', 'Button background color on hover'),
            'topMenuButtonHoverTextColor' => Yii::t('CleanThemeModule.config', 'Button text color on hover'),
            'bottomMenuBackgroundColor' => Yii::t('CleanThemeModule.config', 'Background color'),
            'bottomMenuTextColor' => Yii::t('CleanThemeModule.config', 'Text color'),
            'hideTopMenuOnScrollDown' => Yii::t('CleanThemeModule.config', 'Hide the top menu on scroll down'),
            'hideBottomMenuOnScrollDown' => Yii::t('CleanThemeModule.config', 'Hide the bottom menu on scroll down'),
            'hideTextInBottomMenuItems' => Yii::t('CleanThemeModule.config', 'Hide the text of the bottom menu buttons'),
            'hideTextInTopMenuItems' => Yii::t('CleanThemeModule.config', 'Hide the text of the top menu buttons on large screens'),
            'iconsInContentLinks' => Yii::t('CleanThemeModule.config', 'Icons instead of texts in the links under the contents'),

            // Dark mode colors
            'linkColorDark' => $variantForDarkModeLabel,
            'textColorHeadingDark' => $variantForDarkModeLabel,
            'textColorMainDark' => $variantForDarkModeLabel,
            'textColorDefaultDark' => $variantForDarkModeLabel,
            'textColorSecondaryDark' => $variantForDarkModeLabel,
            'textColorHighlightDark' => $variantForDarkModeLabel,
            'textColorSoftDark' => $variantForDarkModeLabel,
            'textColorSoft2Dark' => $variantForDarkModeLabel,
            'textColorSoft3Dark' => $variantForDarkModeLabel,
            'textColorContrastDark' => $variantForDarkModeLabel,
            'backgroundColorMainDark' => $variantForDarkModeLabel,
            'backgroundColorSecondaryDark' => $variantForDarkModeLabel,
            'backgroundColorPageDark' => $variantForDarkModeLabel,
            'backgroundColorHighlightDark' => $variantForDarkModeLabel,
            'backgroundColorHighlightSoftDark' => $variantForDarkModeLabel,
            'panelBorderColorDark' => $variantForDarkModeLabel,
            'menuTextColorDark' => $variantForDarkModeLabel,
            'menuBorderColorDark' => $variantForDarkModeLabel,
            'topMenuBackgroundColorDark' => $variantForDarkModeLabel,
            'topMenuTextColorDark' => $variantForDarkModeLabel,
            'topMenuButtonHoverBackgroundColorDark' => $variantForDarkModeLabel,
            'topMenuButtonHoverTextColorDark' => $variantForDarkModeLabel,
            'bottomMenuBackgroundColorDark' => $variantForDarkModeLabel,
            'bottomMenuTextColorDark' => $variantForDarkModeLabel,
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeHints()
    {
        $inPx = Yii::t('CleanThemeModule.config', 'In pixel');
        $inRem = Yii::t('CleanThemeModule.config', 'In rem: 1 is the font size of the browser (16px by default), e.g. 0.875 for 14px');
        $googleFonts
            = Yii::t('CleanThemeModule.config', 'Google Font name') . ' '
            . Button::info(Yii::t('CleanThemeModule.config', 'Browse fonts'))->icon('external-link')->link('https://fonts.google.com/')->options(['target' => '_blank'])->loader(false)->sm() . ' (' . Yii::t('CleanThemeModule.config', 'Use the name in the URL') . ')<br>'
            . Yii::t('CleanThemeModule.config', 'You must authorize HumHub to download Google Fonts in the configuration file: {seeDocumentationLink}', [
                'seeDocumentationLink' => Link::to(Yii::t('CleanThemeModule.config', 'see documentation'))->link('https://marketplace.humhub.com/module/clean-theme/installation')->options(['target' => '_blank']),
            ]) . ' '
            . Yii::t('CleanThemeModule.config', 'When saving, the fonts are downloaded to the server and served from it: this authorization is only needed if the server cannot reach Google Fonts.');

        return [
            'containerMaxWidth' => $inPx,
            'fontFamily' => $googleFonts,
            'fontSize' => $inRem,
            'headingFontFamily' => $googleFonts,
            'phFontSize' => $inRem,
            'menuFontSize' => $inRem,
            'h1FontSize' => $inRem,
            'h1StreamFontSize' => $inRem,
            'h2FontSize' => $inRem,
            'h2StreamFontSize' => $inRem,
            'h3FontSize' => $inRem,
            'h4FontSize' => $inRem,
            'h5FontSize' => $inRem,
            'h6FontSize' => $inRem,
            'panelBorderWidth' => $inPx,
            'panelBorderRadius' => $inPx,
            'panelBoxShadow' => Yii::t('CleanThemeModule.config', 'CSS value (e.g. {cssValue1} or {cssValue2}, see {documentation})', [
                'cssValue1' => '<code>0 1px 10px #00000019;</code>',
                'cssValue2' => '<code>none</code>',
                'documentation' => '<a href="https://developer.mozilla.org/en-US/docs/Web/CSS/box-shadow" target="_blank">' . Yii::t('CleanThemeModule.config', 'documentation') . '</a>',
            ]),
            'topBarSingleRow' => Yii::t('CleanThemeModule.config', 'Logo, navigation and account menu in one bar. If unchecked, the standard two-row top bar of HumHub is used on computers and tablets; phones and the mobile app keep the single-row top bar and the bottom menu.'),
            'topBarHeight' => $inPx,
            'topBarFontSize' => $inRem,
            'hideTextInTopMenuItems' => Yii::t('CleanThemeModule.config', 'Only the icons are shown, the text appears when the mouse is over a button.'),
            'iconsInContentLinks' => Yii::t('CleanThemeModule.config', 'E.g. "Comment", "Like", "Share", and the calendar event download and reminder links, with their counter.'),
        ];
    }

    public function loadBySettings(): void
    {
        foreach (static::getAllAttributeNames() as $attributeName) {
            $this->$attributeName = $this->settingsManager->get($attributeName, $this->$attributeName);
        }
        foreach (self::FONT_SIZE_ATTRIBUTES as $attributeName) {
            $this->$attributeName = static::fontSizeToRem($this->$attributeName);
        }
        $this->topBarSingleRow = (bool)$this->topBarSingleRow;
        $this->hideTopMenuOnScrollDown = (bool)$this->hideTopMenuOnScrollDown;
        $this->hideBottomMenuOnScrollDown = (bool)$this->hideBottomMenuOnScrollDown;
        $this->hideTextInBottomMenuItems = (bool)$this->hideTextInBottomMenuItems;
        $this->hideTextInTopMenuItems = (bool)$this->hideTextInTopMenuItems;
        $this->iconsInContentLinks = (bool)$this->iconsInContentLinks;
    }

    /**
     * Whether the single-row top bar is rendered for the current request: always if `$topBarSingleRow` is checked,
     * otherwise only on phones and in the mobile app (with the bottom menu), computers and tablets getting the
     * two-row top bar of HumHub.
     *
     * The top bar is chosen from the device, not from the screen width: both are usable at every width, so a
     * resized window keeps a working top bar until the next page load.
     *
     * @since 2.7.0
     */
    public function isTopBarSingleRowRendered(): bool
    {
        if (!Yii::$app->request instanceof \yii\web\Request) {
            // A console request (the queue worker rendering an email) has no headers to detect a device from
            return (bool)$this->topBarSingleRow;
        }

        return $this->topBarSingleRow
            || DeviceDetectorHelper::isAppRequest()
            || (DeviceDetectorHelper::isMobile() && !DeviceDetectorHelper::isTablet()); // `isMobile()` includes tablets
    }

    public function save(): bool
    {
        if (!$this->validate()) {
            return false;
        }

        if ($this->panelBorderStyle === 'none') {
            $this->panelBorderWidth = '0';
        }

        // Reset to default value if empty CSS value was entered
        $defaultConfiguration = new Configuration();
        foreach (static::getCssAttributeNames() as $attributeName) {
            // If empty value, reset to default value
            if (($this->$attributeName === '')) {
                $this->$attributeName = $defaultConfiguration->$attributeName;
            }
            if (static::isFontAttribute($attributeName)) {
                // Remove + in case the URL of the font was entered
                $this->$attributeName = str_replace('+', ' ', $this->$attributeName);
            }
        }

        // Save configuration attributes
        foreach (static::getAllAttributeNames() as $attributeName) {
            $this->settingsManager->set($attributeName, $this->$attributeName);
        }

        // Cache buster of the generated CSS file (see `getCssUrl()`)
        $this->settingsManager->set(self::CSS_VERSION_SETTING, (string)time());

        // Serve the Google Fonts from the server; if they cannot be downloaded, they are loaded from Google
        $this->_googleFontsDownloadFailed = !(new GoogleFontsService($this))->download();

        return true;
    }

    /**
     * Whether the Google Fonts could not be downloaded on the last `save()`, and are loaded from Google instead
     * @since 2.6.0
     */
    public function hasGoogleFontsDownloadFailed(): bool
    {
        return $this->_googleFontsDownloadFailed;
    }

    /**
     * URL of the CSS file generated from the configuration (see `getCss()`), with a cache buster
     * changing on each configuration save and module update.
     *
     * @since 2.5.1
     */
    public function getCssUrl(): string
    {
        $version = Yii::$app->getModule('clean-theme')?->getVersion() . '-' . $this->settingsManager->get(self::CSS_VERSION_SETTING, '0');

        return Url::to(['/clean-theme/css/index', 'v' => $version]);
    }

    /**
     * CSS variables generated from the configuration.
     *
     * The CSS is served by `CssController` (see `urlManagerRules` in `config.php`) and registered after the theme
     * CSS (see `Events::onViewBeginBody()`), so that these values overwrite the HumHub core defaults.
     * Nothing is written to the disk and the theme CSS doesn't need to be rebuilt when the configuration changes.
     *
     * @since 2.5.1
     */
    public function getCss(): string
    {
        $css = '/** This file is generated by the Clean Theme configuration. */' . PHP_EOL . PHP_EOL;

        // Start root variables
        $css .= ':root {' . PHP_EOL;

        // Configuration attributes (skip dark colors)
        foreach (self::CSS_ATTRIBUTE_UNITS as $name => $unit) {
            if (static::isDarkColorAttribute($name)) {
                continue;
            }
            $cssVarName = static::getCssVariableName($name);
            $value = static::isFontAttribute($name)
                // The emoji font of HumHub 1.20 (`humhub\assets\EmojiFontAsset`) after the text font
                ? '"' . $this->$name . '", "HumHub Emoji", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif'
                : $this->$name;

            if (in_array($name, self::FONT_SIZE_ATTRIBUTES, true)) {
                $value = static::fontSizeToRem($value);
            }

            // Example for `$containerMaxWidth` attribute: `--container-max-width: 1600px;`
            $css .= '    ' . $cssVarName . ': ' . $value . $unit . ';' . PHP_EOL;
            $css .= static::getCompanionCssVariables($cssVarName, $value . $unit, '    ');
        }
        $css .= PHP_EOL;

        // Dimensions
        $css .= '    --hh-ct-top-bar-bottom-spacing: ' . self::TOP_BAR_BOTTOM_SPACING . 'px;' . PHP_EOL;

        // End root variables
        $css .= '}' . PHP_EOL;
        $css .= PHP_EOL;

        // The top bar rendered for the request is given by a class of the `html` tag (see `isTopBarSingleRowRendered()`),
        // as this CSS is the same for all devices. The two-row top bar keeps the HumHub core header and footer heights.
        $css .= 'html.' . self::HTML_CLASS_TOP_BAR_SINGLE_ROW . ' {' . PHP_EOL;
        $css .= '    --hh-fixed-header-height: ' . ((int)$this->topBarHeight + self::TOP_BAR_BOTTOM_SPACING) . 'px;' . PHP_EOL;
        $css .= '    --hh-fixed-footer-height: 0px;' . PHP_EOL;
        $css .= '}' . PHP_EOL;
        $css .= PHP_EOL;
        // Height of both rows, for child themes positioning elements below the top bar
        $css .= 'html.' . self::HTML_CLASS_TOP_BAR_TWO_ROWS . ' {' . PHP_EOL;
        $css .= '    --hh-ct-top-bar-height: ' . self::TOP_BAR_HEIGHT_TWO_ROWS . ';' . PHP_EOL;
        $css .= '}' . PHP_EOL;
        $css .= PHP_EOL;

        // Dark mode configuration attributes (same selector as the Bootstrap `color-mode(dark, true)` mixin)
        $css .= '[data-bs-theme="dark"] {' . PHP_EOL;
        foreach (self::CSS_ATTRIBUTE_UNITS as $name => $unit) {
            if (!static::isDarkColorAttribute($name)) {
                continue;
            }
            $cssVarName = static::getCssVariableName($name);
            $cssVarName = preg_replace('/-dark$/', '', $cssVarName); // Remove the -dark suffix
            $value = $this->$name;
            $css .= '    ' . $cssVarName . ': ' . $value . $unit . ';' . PHP_EOL;
            $css .= static::getCompanionCssVariables($cssVarName, $value . $unit, '    ');
        }
        $css .= '}' . PHP_EOL;
        $css .= PHP_EOL;

        // Mobile CSS variables
        $css .= '@media (max-width: 767.98px) {' . PHP_EOL; // Don't use `max-width: var(--bs-breakpoint-md)`, because it doesn't work for CSS variables
        $css .= '    :root {' . PHP_EOL;
        $css .= '        --hh-ct-top-bar-height: ' . self::TOP_BAR_HEIGHT_SM . 'px;' . PHP_EOL;
        $css .= '        --hh-ct-top-bar-bottom-spacing: ' . self::TOP_BAR_BOTTOM_SPACING_SM . 'px;' . PHP_EOL;
        $css .= '    }' . PHP_EOL;
        $css .= '    html.' . self::HTML_CLASS_TOP_BAR_SINGLE_ROW . ' {' . PHP_EOL;
        $css .= '        --hh-fixed-header-height: ' . (self::TOP_BAR_HEIGHT_SM + self::TOP_BAR_BOTTOM_SPACING_SM) . 'px;' . PHP_EOL;
        $css .= '    }' . PHP_EOL;
        $css .= '}' . PHP_EOL;
        $css .= PHP_EOL;
        $css .= '@media (max-width: 575.98px) {' . PHP_EOL; // Don't use `max-width: var(--bs-breakpoint-sm)`, because it doesn't work for CSS variables
        $css .= '    html.' . self::HTML_CLASS_TOP_BAR_SINGLE_ROW . ' {' . PHP_EOL;
        $css .= '        --hh-fixed-footer-height: ' . (self::BOTTOM_BAR_HEIGHT_XS + 2) . 'px;' . PHP_EOL; // + 2px for the bottom border (bottom menu)
        $css .= '    }' . PHP_EOL;
        $css .= '}' . PHP_EOL;

        // Google Fonts downloaded to the server (see `GoogleFontsService`)
        $fontFaceCss = (new GoogleFontsService($this))->getFontFaceCss();
        if ($fontFaceCss !== '') {
            $css .= PHP_EOL . $fontFaceCss . PHP_EOL;
        }

        return $css;
    }

    public function getGoogleFontsCss2UrlParams(): string
    {
        $fonts = [];
        if (!in_array($this->fontFamily, Module::$locallyHostedFonts, true)) {
            $fonts[] = $this->fontFamily;
        }
        if (
            !in_array($this->headingFontFamily, Module::$locallyHostedFonts, true)
            && !in_array($this->headingFontFamily, $fonts, true)
        ) {
            $fonts[] = $this->headingFontFamily;
        }
        $fontsEncoded = [];
        foreach ($fonts as $font) {
            $fontsEncoded[] = 'family=' . urlencode($font);
        }
        return implode('&', $fontsEncoded);
    }

    /**
     * URL of the Google Fonts stylesheet of the configured fonts
     *
     * @return string|null null if no font is loaded from Google Fonts (see `Module::$locallyHostedFonts`)
     * @since 2.6.0
     */
    public function getGoogleFontsCss2Url(): ?string
    {
        $params = $this->getGoogleFontsCss2UrlParams();

        return $params ? 'https://fonts.googleapis.com/css2?' . $params . self::GOOGLE_FONTS_CSS2_URL_SUFFIX : null;
    }

    /**
     * @return string The size in rem, e.g. `0.875` for 14 (px)
     * @since 2.7.0
     */
    public static function pxToRem(float $px): string
    {
        return rtrim(rtrim(number_format($px / 16, 4, '.', ''), '0'), '.');
    }

    /**
     * A font size of `FONT_SIZE_ATTRIBUTES` in rem. Before 2.7.0 these sizes were in pixels: a value above
     * `MAX_FONT_SIZE_REM` can only be one (a configuration exported from an earlier version, a setting written by
     * another module) and is converted.
     *
     * @return string The size in rem, e.g. `0.875` for `0.875` or `14`
     * @since 2.7.0
     */
    public static function fontSizeToRem(mixed $value): string
    {
        $value = trim((string)$value);

        return is_numeric($value) && (float)$value > self::MAX_FONT_SIZE_REM ? static::pxToRem((float)$value) : $value;
    }

    /**
     * @param mixed $em a heading size in em, as saved before 2.7.0
     * @param string $baseRem the base font size in rem
     * @return string The size in rem, e.g. `1.4875` for 1.7em of 0.875rem
     * @since 2.7.0
     */
    public static function emToRem(mixed $em, string $baseRem): string
    {
        $em = trim((string)$em);
        if (!is_numeric($em) || !is_numeric($baseRem)) {
            return $em;
        }

        return rtrim(rtrim(number_format((float)$em * (float)$baseRem, 4, '.', ''), '0'), '.');
    }

    /**
     * Converts the saved font sizes from the units of the versions before 2.7.0 to rem, once: the base, panel
     * heading, menu and top bar sizes from pixels, the heading sizes from em (of the base font size). Called by the
     * migration of this module and by the modules that write into this configuration, whichever runs first.
     *
     * @since 2.7.0
     */
    public static function convertFontSizesToRem(SettingsManager $settings): void
    {
        if ($settings->get(self::FONT_SIZES_IN_REM_SETTING)) {
            return;
        }

        foreach (self::FONT_SIZE_ATTRIBUTES as $attributeName) {
            $value = $settings->get($attributeName);
            if ($value !== null) {
                $settings->set($attributeName, static::fontSizeToRem($value));
            }
        }

        // An em of the stored headings was relative to the base font size (14px if never changed)
        $baseRem = (string)$settings->get('fontSize', (new static())->fontSize);
        foreach (self::HEADING_FONT_SIZE_ATTRIBUTES as $attributeName) {
            $value = $settings->get($attributeName);
            if ($value !== null) {
                $settings->set($attributeName, static::emToRem($value, $baseRem));
            }
        }

        $settings->set(self::FONT_SIZES_IN_REM_SETTING, true);
    }

    public static function isDarkColorAttribute(string $name): bool
    {
        return str_ends_with($name, 'Dark');
    }
}
