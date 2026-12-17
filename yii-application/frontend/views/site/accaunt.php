<?php
/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = 'История заказов';
?>
<h1><?= $this->title ?></h1>

<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'columns' => [
        'id',
        ['attribute' => 'waste_type', 'value' => fn($m) => $m->getWasteTypeLabel()],
        'container_volume',
        'address',
        'order_date',
        'order_time',
        ['attribute' => 'status', 'value' => fn($m) => $m->getStatusLabel()],
        'created_at',
        [
    'label' => 'Действия',
    'format' => 'raw',
    'value' => function ($m) {
        if (!$m->canBeCancelled()) {
            return '';
        }
        return Html::a('Отменить', ['site/cancel-order', 'id' => $m->id], [
            'class' => 'btn btn-sm btn-outline-danger',
            'data' => [
                'method' => 'post',
                'confirm' => 'Отменить этот заказ?',
            ],
        ]);
    },
],
    ],
]) ?>