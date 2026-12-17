<?php

use andrewdanilov\adminpanel\widgets\Menu;

/* @var $this \yii\web\View */
/**  @var  string $siteName  */
/* @var $directoryAsset false|string */

?>

<div class="page-left">
	<div class="sidebar-heading"><?= $siteName ?></div>
	<?= Menu::widget(['items' => [
		['label' => 'Dashboard', 'url' => ['/site/index'], 'icon' => 'desktop'],
		[],
		[],
		['label' => 'System'],
		['label' => 'Users', 'url' => ['/user/index']],
		['label' => 'Orders', 'url' => ['/order/index']],
	]]) ?>
</div>
