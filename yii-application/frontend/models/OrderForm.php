<?php
declare(strict_types=1);

namespace frontend\models;

use common\models\Order;
use Yii;
use yii\base\Model;
use yii\mail\MailerInterface;

class OrderForm extends Model
{
 public string $username = '';
    public string $email = '';
    public string $full_name = '';
    public string $phone ='';
    public string $password = '';
    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            ['username', 'trim'],
            ['username', 'required'],
            ['username', 'unique', 'targetClass' => Order::class, 'message' => 'Данное имя пользователя уже занято.'],
            ['username', 'string', 'min' => 6, 'max' => 255],
            ['username', 'match', 
            'pattern' => '/^[а-яА-ЯёЁ0-9]+$/u', 
            'message' => 'Имя пользователя должно содержать только русские буквы и цифры.'],

            ['email', 'trim'],
            ['email', 'required'],
            ['email', 'email'],
            ['email', 'string', 'max' => 255],
            ['email', 'unique', 'targetClass' => Order::class, 'message' => 'Пользователь с данным email уже есть.'],

            ['password', 'required'],
            ['password', 'string', 'min' => Yii::$app->params['user.passwordMinLength']],

            ['full_name', 'trim'],
            ['full_name', 'required'],
            ['full_name', 'string', 'max'=> 255],
            

            ['phone', 'trim'],
            ['phone', 'required'],
            ['phone', 'string'],
            ['phone', 'match',
            'pattern' => '/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/', 
            'message' => 'Введите номер телефона в формате 8(XXX)XXX-XX-XX.']
        ];
    }

    /**
     * Signs user up.
     *
     * @param MailerInterface $mailer the mailer component.
     * @param string $supportEmail the support email address.
     * @param string $appName the application name.
     *
     * @return bool|null whether the creating new account was successful and email was sent.
     */
    public function signup(MailerInterface $mailer, string $supportEmail, string $appName): bool|null
    {
        if (!$this->validate()) {
            return null;
        }

        $user = new Order();

        $user->username = $this->username;
        $user->full_name= $this->full_name;
        $user->phone=$this->phone;
        $user->email = $this->email;

        $user->setPassword($this->password);
        $user->generateAuthKey();
        $user->generateEmailVerificationToken();

        return $user->save() && $this->sendEmail($mailer, $user, $supportEmail, $appName);
    }
}