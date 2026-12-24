<?php

/**
 * Clean Theme
 * @link https://github.com/cuzy-app/clean-theme
 * @license https://github.com/cuzy-app/clean-theme/blob/master/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [CUZY.app](https://www.cuzy.app)
 */

namespace humhub\modules\cleanTheme\tests\codeception\unit;

use humhub\modules\cleanTheme\controllers\ConfigController;
use Yii;
use yii\web\Controller;

/**
 * The configuration page renders in a HumHub 1.20 content card
 */
class ConfigPageTest extends CleanThemeTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Rendering a view needs a current controller and URL
        Yii::$app->controller = new Controller('test', Yii::$app);
        Yii::$app->request->setUrl('/index-test.php?r=test');
        $_SERVER['REQUEST_METHOD'] = 'GET';
    }

    protected function tearDown(): void
    {
        unset($_SERVER['REQUEST_METHOD']);

        parent::tearDown();
    }

    public function testConfigPageRendersInAContentCard(): void
    {
        $this->becomeUser('Admin');

        $controller = new ConfigController('config', $this->getCleanThemeModule());
        $controller->action = $controller->createAction('index');
        Yii::$app->controller = $controller;
        $html = (string) $controller->runAction('index');

        $this->assertStringContainsString('content-card', $html);
        $this->assertStringContainsString('Choose the theme', $html);
        $this->assertStringContainsString('id="clean-theme-configuration-import-export"', $html);
        $this->assertStringNotContainsString('panel-heading', $html);
        $this->assertStringContainsString('[textColorMain]', $html);
        $this->assertStringContainsString('[iconsInContentLinks]', $html);
        foreach (['textColorDefault', 'textColorSoft', 'textColorSoft3', 'textColorContrast'] as $attribute) {
            $this->assertStringNotContainsString('[' . $attribute . ']', $html, $attribute . ': no HumHub 1.20 token, no field');
            $this->assertStringNotContainsString('[' . $attribute . 'Dark]', $html);
        }
    }
}
