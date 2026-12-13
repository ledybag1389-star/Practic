<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \common\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Войти в аккаунт';
$this->params['meta_description'] = 'Войдите в свой аккаунт чтобы заказать транспорт для вывоза крупногабаритного мусора.';
$this->params['meta_keywords'] = 'yii, yii2, login, sign in, authentication';
$htmlIcon = <<<HTML
{label}<div class="input-group"><span class="input-group-text" aria-hidden="true">%s</span>{input}</div>{error}{hint}
HTML;
$labelOptions = ['class' => 'form-label fw-semibold small'];
?>
<div class="site-login d-flex align-items-center justify-content-center py-5">
    <div class="card border-0 overflow-hidden login-split-card">
        <div class="row g-0 align-items-center justify-content-center">

            <!-- Form panel -->
            <div class="col-md-7 ">
                <div class="p-4 p-lg-5 align-items-center justify-content-center">
                    <div class="text-center mb-4">
                        <h1 class="h3 fw-bold mb-1"><?= Html::encode($this->title) ?></h1>
                        <p class="text-body-secondary small">Введите свои данные чтобы продолжить</p>
                    </div>

                    <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>

                    <div class="mb-3">
                        <?= $form->field($model, 'username', [
                            'options' => ['class' => 'mb-0'],
                            'template' => sprintf($htmlIcon, '&#128100;'),
                            'inputOptions' => [
                                'class' => 'form-control',
                                'placeholder' => 'Введите имя пользователя',
                                'autofocus' => true,
                            ],
                        ])->textInput()->label('Ваше имя пользователя', $labelOptions) ?>
                    </div>

                    <div class="mb-3">
                        <?= $form->field($model, 'password', [
                            'options' => ['class' => 'mb-0'],
                            'template' => sprintf($htmlIcon, '&#128274;'),
                            'inputOptions' => [
                                'class' => 'form-control',
                                'placeholder' => 'Введите пароль',
                            ],
                        ])->passwordInput()->label('Ваш пароль', $labelOptions) ?>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'rememberMe')->checkbox()->label('Запомнить меня') ?>
                    </div>

                    <div class="d-grid">
                        <?= Html::submitButton(
                            'Войти',
                            [
                                'class' => 'btn login-btn btn-lg rounded-3 text-white',
                                'name' => 'login-button',
                            ],
                        ) ?>
                    </div>

                    <?php ActiveForm::end(); ?>

                    <div class="text-body-secondary text-center mt-3 small">
                        Нет учетной записи? <?= Html::a('Создать', ['site/signup']) ?>
                     <!--< ?= Html::a('Forgot your password?', ['site/request-password-reset']) ?>
                        <span class="mx-1">&middot;</span>
                        < ?= Html::a('Resend verification email', ['site/resend-verification-email']) ?> 
                    </div>
                    -->
                </div>
            </div>

        </div>
    </div>
</div>
