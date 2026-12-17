<?php

/* @var $this \yii\web\View */
/** @var \yii\data\ActiveDataProvider $dataProvider  */
/** @var int|null $userId  */
/** @var string|null $currentStatus  */

use common\models\Order;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = 'Заказы';

foreach (['success' => 'success', 'error' => 'danger'] as $key => $class) {
    if (Yii::$app->session->hasFlash($key)) {
        echo Html::tag('div', Html::encode(Yii::$app->session->getFlash($key)), ['class' => "alert alert-$class"]);
    }
}
?>

<div class="mb-3 d-flex flex-wrap gap-2 align-items-center">
    <?= Html::a('Все', ['index', 'user_id' => $userId], [
        'class' => 'btn btn-sm ' . ($currentStatus ? 'btn-outline-secondary' : 'btn-secondary'),
    ]) ?>
    <?php foreach (Order::getStatuses() as $key => $label): ?>
        <?= Html::a(Html::encode($label), ['index', 'user_id' => $userId, 'status' => $key], [
            'class' => 'btn btn-sm ' . ($currentStatus === $key ? 'btn-secondary' : 'btn-outline-secondary'),
        ]) ?>
    <?php endforeach; ?>

    <?php if ($userId): ?>
        <span class="ms-3 text-muted">Заказы пользователя №<?= (int)$userId ?></span>
        <?= Html::a('Показать всех', ['index'], ['class' => 'btn btn-sm btn-link']) ?>
    <?php endif; ?>
</div>

<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'columns' => [
        ['attribute' => 'id', 'headerOptions' => ['width' => 80]],
        [
            'label' => 'Пользователь',
            'format' => 'raw',
            'value' => function (Order $m) {
                if ($m->user === null) {
                    return '—';
                }
                $name = $m->user->full_name ?: $m->user->username;
                return Html::a(Html::encode($name), ['index', 'user_id' => $m->user_id]);
            },
        ],
        [
            'attribute' => 'waste_type',
            'value' => fn(Order $m) => $m->getWasteTypeLabel(),
        ],
        'container_volume',
        'address',
        'order_date',
        'order_time',
        [
            'attribute' => 'status',
            'format' => 'raw',
            'headerOptions' => ['width' => 220],
            'value' => function (Order $m) {
                $js = "if (this.value === 'cancelled') {"
                    . "var r = prompt('Укажите причину отмены заказа:');"
                    . "if (!r || !r.trim()) { this.value = this.dataset.old; return; }"
                    . "this.form.cancel_reason.value = r.trim();"
                    . "}"
                    . "this.form.submit();";
 
                return Html::beginForm(['order/change-status', 'id' => $m->id], 'post')
                    . Html::hiddenInput('cancel_reason', '')
                    . Html::dropDownList('status', $m->status, Order::getStatuses(), [
                        'class' => 'form-select form-select-sm',
                        'data-old' => $m->status,
                        'onchange' => $js,
                    ])
                    . Html::endForm();
            },
        ],
        [
            'attribute' => 'cancel_reason',
            'value' => fn(Order $m) => $m->cancel_reason ?: '',
        ],
        'created_at',
    ],
]) ?>