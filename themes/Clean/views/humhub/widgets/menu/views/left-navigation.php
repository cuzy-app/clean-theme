<?php

use humhub\components\View;
use humhub\helpers\Html;
use humhub\modules\cleanTheme\assets\CleanThemeLeftNavigationAsset;
use humhub\modules\cleanTheme\Module;
use humhub\widgets\bootstrap\Button;
use humhub\widgets\menu\LeftNavigation;
use humhub\widgets\menu\MenuEntry;

/**
 * Clean Theme: the core view (`@humhub/widgets/menu/views/left-navigation.php`, keep in sync) with the buttons
 * collapsing and expanding the navigation (`Module::$collapsibleLeftNavigation`)
 *
 * @var $this View
 * @var $menu LeftNavigation
 * @var $entries MenuEntry[]
 * @var $options []
 */

$collapseBtn = 'left-navigation-collapse-btn';
$expandBtn = 'left-navigation-expand-btn';

/** @var Module $module */
$module = Yii::$app->getModule('clean-theme');
$collapsible = (bool)$module?->collapsibleLeftNavigation;
if ($collapsible && empty($options['id'])) {
    $options['id'] = 'left-navigation-collapse';
}

CleanThemeLeftNavigationAsset::register($this);
$this->registerJsConfig('cleanTheme.leftNavigation', [
    'menuId' => $options['id'] ?? null,
    'collapseBtn' => $collapseBtn,
    'expandBtn' => $expandBtn,
]);
?>

<?= $collapsible
    ? Button::light()->icon('menu-2')->options(['aria-label' => Yii::t('CleanThemeModule.base', 'Expand navigation'), 'aria-controls' => $options['id']])->id($expandBtn)->cssClass('d-none')->sm()->loader(false)
    : '' ?>

<?= Html::beginTag('nav', $options) ?>
<?php if (!empty($menu->panelTitle)) : ?>
    <div class="card-header d-flex align-items-center justify-content-between gap-2">
        <h2 class="card-title"><?= $menu->panelTitle ?></h2>
        <?= $collapsible
            ? Button::light()->icon('chevron-left')->options(['aria-label' => Yii::t('CleanThemeModule.base', 'Collapse navigation'), 'aria-controls' => $options['id']])->id($collapseBtn)->sm()->loader(false)
            : '' ?>
    </div>
<?php endif; ?>

<div class="list-group list-group-horizontal list-group-vertical-lg">
    <?php foreach ($entries as $entry): ?>
        <?= $entry->render(['class' => 'list-group-item']) ?>
    <?php endforeach; ?>
</div>
<?= Html::endTag('nav') ?>
