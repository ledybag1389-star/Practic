<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \frontend\models\SignupForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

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
                        <?= $form->field($model, 'username', [
                            'options' => ['class' => 'mb-0'],
                            'template' => sprintf($htmlIcon, '&#128100;'),
                            'inputOptions' => [
                                'autofocus' => true,
                                'class' => 'form-control',
                                'placeholder' => 'Введите имя пользователя',
                            ],
                        ])->textInput()->label('Ваше имя пользователя', $labelOptions) ?>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'password', [
                            'options' => ['class' => 'mb-0'],
                            'template' => sprintf($htmlIcon, '&#128274;'),
                            'inputOptions' => [
                                'class' => 'form-control',
                                'placeholder' => 'Введите пароль',
                            ],
                        ])->passwordInput()->label('Ваш пароль', $labelOptions) ?>
                    </div>
                    
                    <div class="mb-3">
                        <?= $form->field($model, 'full_name', [
                            'options' => ['class' => 'mb-0'],
                            'template' => sprintf($htmlIcon, '&#128196;'),
                            'inputOptions' => [
                                'autofocus' => true,
                                'class' => 'form-control',
                                'placeholder' => 'Иванов Иван Иванович',
                            ],
                        ])->textInput()->label('ФИО', $labelOptions) ?>
                    </div>

                    <div class="mb-3">
                        <?= $form->field($model, 'phone', [
                            'options' => ['class' => 'mb-0'],
                            'template' => sprintf($htmlIcon, '&#128222;'),
                            'inputOptions' => [
                                'autofocus' => true,
                                'class' => 'form-control',
                                'placeholder' => '8(XXX)XXX-XX-XX',
                            ],
                        ])->widget(\yii\widgets\MaskedInput::class, ['mask' => '8(999)999-99-99',])?>
                    </div>

                    <div class="mb-3">
                        <?= $form->field($model, 'email', [
                            'options' => ['class' => 'mb-0'],
                            'template' => sprintf($htmlIcon, '&#9993;'),
                            'inputOptions' => [
                                'class' => 'form-control',
                                'placeholder' => 'email@example.com',
                            ],
                        ])->textInput()->label('Электронная почта', $labelOptions) ?>
                    </div>



                    <div class="d-grid">
                        <?= Html::submitButton(
                            'Зарегистрироваться',
                            [
                                'class' => 'btn login-btn btn-purple rounded-3 text-white',
                                'name' => 'signup',
                            ],
                        ) ?>
                    </div>

                    <?php ActiveForm::end(); ?>

                    <div class="text-body-secondary text-center mt-3 small">
                        Учётная запись есть? <?= Html::a('Войти', ['site/login']) ?>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
