<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \frontend\models\OrderForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use common\models\Order;

$this->title = 'Создай новый аккаунт';
$this->params['meta_description'] = 'Создай себе аккаунт чтобы заказать транспорт для вывоза крупногабаритного мусора.';
$this->params['meta_keywords'] = 'yii, yii2, signup, register, create account';
$htmlIcon = <<<HTML
{label}<div class="input-group"><span class="input-group-text" aria-hidden="true">%s</span>{input}</div>{error}{hint}
HTML;
$labelOptions = ['class' => 'form-label fw-semibold small'];
?>
<div class="site-signup d-flex align-items-center justify-content-center py-5">
    <div class="card border-0 overflow-hidden login-split-card">
        <div class="row g-0 align-items-center justify-content-center ">


            <!-- Form panel -->
            <div class="col-md-7">
                <div class="p-4 p-lg-5 align-items-center justify-content-center">
                    <div class="text-center mb-4">
                        <h1 class="h3 fw-bold mb-1"><?= Html::encode($this->title) ?></h1>
                        <p class="text-body-secondary small">заказать транспортное средство может только зарегистрированный пользователь!</p>
                    </div>

                    <?php $form = ActiveForm::begin(['id' => 'form-signup']); ?>

                    <div class="mb-3">
                        <?= $form->field($model, 'waste_type', [
                            'options' => ['class' => 'mb-0'],
                            'inputOptions' => [
                                'autofocus' => true,
                                'class' => 'form-control',
                                'placeholder' => 'Выберите тип отходов',
                            ],
                        ])->dropDownList(Order::getWasteTypes()) ?>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'container_volume', [
                            'options' => ['class' => 'mb-0'],
                            'inputOptions' => [
                                'placeholder' => 'Выберите объем контейнера',
                            ],
                        ])->dropDownList(Order::getContainerVolumes()) ?>
                    </div>
                    
                    <div class="mb-3">
                        <?= $form->field($model, 'address', [
                            'options' => ['class' => 'mb-0'],
                            'inputOptions' => [
                                'autofocus' => true,
                                'placeholder' => 'Введите ваш адрес',
                            ],
                        ])->textInput()->label('Адрес', $labelOptions) ?>
                    </div>

                    <div class="mb-3">
                        <?= $form->field($model, 'order_date', [
                            'options' => ['class' => 'mb-0'],
                            'inputOptions' => [
                                'autofocus' => true,
                                'class' => 'form-control',
                                'placeholder' => 'дн.мс.год',
                            ],
                        ])->Input('date')->label('Дата заказа', $labelOptions)?>
                    </div>

                    <div class="mb-3">
                        <?= $form->field($model, 'order_time', [
                            'options' => ['class' => 'mb-0'],
                            'inputOptions' => [
                                'class' => 'form-control',
                                'placeholder' => '00:00',
                            ],
                        ])->Input('time')->label('Дата заказа', $labelOptions)?>
                    </div>



                    <div class="d-grid">
                        <?= Html::submitButton(
                            'Заказать',
                            [
                                'class' => 'btn login-btn rounded-3 text-white',
                                'name' => 'order-button',
                            ],
                        ) ?>
                    </div>

                    <?php ActiveForm::end(); ?>


                </div>
            </div>

        </div>
    </div>
</div>