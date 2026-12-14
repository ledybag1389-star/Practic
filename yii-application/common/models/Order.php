<?php

namespace common\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

class Order extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%orders}}';
    }

    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'value' => new Expression('NOW()'),
            ],
        ];
    }

    public function rules()
    {
        return [
            [['waste_type', 'container_volume', 'address', 'order_date', 'order_time'], 'required', 'message' => 'Заполните это поле.'],
            [['user_id'], 'integer'],
            [['waste_type', 'container_volume', 'status'], 'string'],
            [['order_date', 'order_time', 'created_at', 'updated_at'], 'safe'],
            [['address'], 'string', 'max' => 255],
            ['status', 'default', 'value' => 'new'],
            ['waste_type', 'in', 'range' => ['construction_debris', 'old_furniture', 'household_appliances', 'Branches_foliage']],
            ['container_volume', 'in', 'range' => ['8m³', '20m³', '27m³']],
            ['status', 'in', 'range' => ['new', 'vehicle_assigned', 'waste_removed', 'cancelled']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'Номер заказа',
            'user_id' => 'Пользователь',
            'waste_type' => 'Тип отходов',
            'container_volume' => 'Объем контейнера',
            'address' => 'Адрес',
            'order_date' => 'Дата заказа',
            'order_time' => 'Время заказа',
            'status' => 'Статус',
            'created_at' => 'Дата создания',
            'updated_at' => 'Дата изменения',
        ];
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public static function getWasteTypes()
    {
        return [
            'construction_debris' => 'Строительный мусор',
            'old_furniture' => 'Старая мебель',
            'household_appliances' => 'Бытовая техника',
            'Branches_foliage' => 'Ветки и листва',
        ];
    }

    public static function getContainerVolumes()
    {
        return [
            '8m³' => '8 м³',
            '20m³' => '20 м³',
            '27m³' => '27 м³',
        ];
    }

    public static function getStatuses()
    {
        return [
            'new' => 'Новая заявка',
            'vehicle_assigned' => 'Назначена машина',
            'waste_removed' => 'Отходы вывезены',
            'cancelled' => 'Отменена',
        ];
    }
}
