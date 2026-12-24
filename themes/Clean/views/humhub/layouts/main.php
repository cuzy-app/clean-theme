<?php
/* @var $this View */

/* @var $content string */

use humhub\assets\AppAsset;
use humhub\components\View;
use humhub\helpers\DeviceDetectorHelper;
use humhub\helpers\Html;
use humhub\modules\cleanTheme\models\Configuration;
use humhub\modules\cleanTheme\Module;
use humhub\modules\cleanTheme\services\GoogleFontsService;
use humhub\modules\space\widgets\Chooser;
use humhub\modules\user\widgets\AccountTopMenu;
use humhub\widgets\NotificationArea;
use humhub\widgets\SiteLogo;
use humhub\widgets\TopMenu;
use humhub\widgets\TopMenuRightStack;

/** @var Module $module */
$module = Yii::$app->getModule('clean-theme');
// Google Fonts are loaded from Google only if they could not be downloaded to the server (see `GoogleFontsService`)
// Published here, before the decision, as a failed publish clears the key (`Events::onViewBeginBody()` runs after the head)
$googleFontsService = $module ? new GoogleFontsService($module->configuration) : null;
$googleFontsService?->publish();
$googleFontsCss2Url = $googleFontsService && $googleFontsService->getKey() === null
    ? $module->configuration->getGoogleFontsCss2Url()
    : null;

AppAsset::register($this);

// Single-row top bar, or the two-row top bar of HumHub (see `Configuration::isTopBarSingleRowRendered()`)
$topBarSingleRow = $module?->configuration->isTopBarSingleRowRendered() ?? true;

$bodyClasses = DeviceDetectorHelper::getBodyClasses();
$bodyClasses[] = 'clean-theme';
$bodyClasses[] = 'hh-ct-menu-style-' . ($module?->configuration->menuStyle ?? Configuration::MENU_STYLE_BACKGROUND);
if ($module?->configuration->iconsInContentLinks ?? true) {
    $bodyClasses[] = 'hh-ct-icons-in-content-links';
}
if ($module?->configuration->hideTextInTopMenuItems) {
    $bodyClasses[] = 'hh-ct-hide-top-menu-texts';
}
if (Yii::$app->user->isGuest) {
    $bodyClasses[] = 'hh-ct-is-guest';
}
?>

<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="<?= $topBarSingleRow ? Configuration::HTML_CLASS_TOP_BAR_SINGLE_ROW : Configuration::HTML_CLASS_TOP_BAR_TWO_ROWS ?>">
    <head>
        <title><?= Html::encode($this->pageTitle) ?></title>
        <meta charset="<?= Yii::$app->charset ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <?php $this->head() ?>
        <?= $this->render('head') ?>

        <?php if ($googleFontsCss2Url) : ?>
            <link rel="preconnect" href="https://fonts.googleapis.com">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link rel="stylesheet" href="<?= $googleFontsCss2Url ?>">
        <?php endif; ?>
    </head>

    <?= Html::beginTag('body', ['class' => $bodyClasses]) ?>
    <?php $this->beginBody() ?>

        <?php if ($topBarSingleRow) : ?>
        <!-- start: top navigation bar -->
        <header id="topbar" class="topbar fixed-top navbar">
            <div class="container flex-nowrap">
                <div class="topbar-brand d-flex text-nowrap overflow-hidden" data-tooltip="overflow">
                    <?= SiteLogo::widget() ?>
                </div>

                <nav class="topbar-nav" aria-label="<?= Html::encode(Yii::t('base', 'Main navigation')) ?>">
                    <ul id="top-menu-nav" class="flex-grow-1 nav<?= $module?->configuration->hideTextInBottomMenuItems ? ' hide-menu-item-texts' : '' ?>">
                        <!-- load space chooser widget -->
                        <?= Chooser::widget() ?>

                        <!-- load navigation from widget -->
                        <?= TopMenu::widget() ?>
                    </ul>

                    <ul class="nav" id="search-menu-nav">
                        <?= TopMenuRightStack::widget() ?>
                    </ul>
                </nav>

                <div class="notifications">
                    <?= NotificationArea::widget() ?>
                </div>

                <div class="topbar-actions">
                    <?= AccountTopMenu::widget() ?>
                </div>
            </div>
        </header>
        <!-- end: top navigation bar -->
        <?php else : ?>
        <?php // Copy of the HumHub core top bars (`@humhub/views/layouts/main.php`), keep in sync ?>
        <!-- start: first top navigation bar -->
        <header id="topbar-first" class="topbar fixed-top navbar">
            <div class="container position-relative">
                <div class="topbar-brand d-none d-md-block" data-tooltip="overflow">
                    <?= SiteLogo::widget() ?>
                </div>

                <?php // "notifications" is centered independently of "brand" and "actions" block widths?>
                <div class="notifications position-absolute start-50 translate-middle-x">
                    <?= NotificationArea::widget() ?>
                </div>

                <div class="topbar-actions">
                    <?= AccountTopMenu::widget() ?>
                </div>
            </div>
        </header>
        <!-- end: first top navigation bar -->

        <!-- start: second top navigation bar -->
        <nav id="topbar-second" class="topbar fixed-top navbar" aria-label="<?= Html::encode(Yii::t('base', 'Main navigation')) ?>">
            <div class="container">
                <ul class="nav" id="top-menu-nav">
                    <!-- load space chooser widget -->
                    <?= Chooser::widget() ?>

                    <!-- load navigation from widget -->
                    <?= TopMenu::widget() ?>
                </ul>

                <ul class="nav float-end" id="search-menu-nav">
                    <?= TopMenuRightStack::widget() ?>
                </ul>
            </div>
        </nav>
        <!-- end: second top navigation bar -->
        <?php endif; ?>

        <main id="main-content">
            <?= $content ?>
        </main>

        <?php $this->endBody() ?>
    <?= Html::endTag('body') ?>
</html>
<?php $this->endPage() ?>
