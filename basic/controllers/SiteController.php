<?php

declare(strict_types=1);

namespace app\controllers;

use Yii;
use app\models\ContactForm;
use app\models\LoginForm;
use Stringable;
use yii\captcha\CaptchaAction;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\base\Security;
use yii\mail\MailerInterface;
use yii\web\Controller;
use yii\web\ErrorAction;
use yii\web\Response;

class SiteController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly MailerInterface $mailer,
        private readonly Security $security,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    public function actionError(){
        $error = Yii::$app->response->statusCode;
        if ($error === 404){
            $this->layout = 'error';
            return $this->render('404');
        };
    }

    /**
     * Displays home page.
     *
     * @return string
     */
    public function actionIndex(): string
    {
        return $this->render('index');
    }

    /**
     * Displays order page.
     *
     * @return string
     */
    public function actionOrder(): string
    {
        return $this->render('order');
    }

    /**
     * Displays Personal accaunt page.
     *
     * @return string
     */
    public function actionAccaunt(): string
    {
        return $this->render('accaunt');
    }

    /**
     * Displays Login page.
     *
     * @return string
     */
    public function actionLogin(): string
    {
        return $this->render('login');
    }
}
