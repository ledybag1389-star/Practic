<?php
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \frontend\models\SignupForm $model */
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use common\models\Order;

$this->title = 'Оформить заказ';
?>
<h1><?= Html::encode($this->title) ?></h1>

<?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'waste_type')->dropDownList(
        Order::getWasteTypes(), ['prompt' => 'Выберите тип отходов']) ?>

    <?= $form->field($model, 'container_volume')->dropDownList(
        Order::getContainerVolumes(), ['prompt' => 'Выберите объём']) ?>

    <?= $form->field($model, 'address')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'order_date')->input('date') ?>

    <?= $form->field($model, 'order_time')->input('time') ?>

    <?= Html::submitButton('Оформить заказ', ['class' => 'btn login-btn']) ?>

<?php ActiveForm::end(); ?>