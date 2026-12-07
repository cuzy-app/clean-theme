<?php

use humhub\components\Migration;
use humhub\modules\cleanTheme\models\Configuration;
use humhub\modules\cleanTheme\Module;

class m261206_204623_font_sizes_in_rem extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // Since 3.0.0: the font sizes of the configuration are in rem instead of pixels, the heading sizes instead of em
        /** @var Module|null $module */
        $module = Yii::$app->getModule('clean-theme');
        if ($module) {
            Configuration::convertFontSizesToRem($module->settings);
            $module->settings->set(Configuration::CSS_VERSION_SETTING, (string)time());
        }
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m261206_204623_font_sizes_in_rem cannot be reverted.\n";

        return false;
    }
}
