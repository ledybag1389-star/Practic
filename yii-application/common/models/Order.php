<?php

namespace common\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

class Order extends ActiveRecord
{
    const STATUS_NEW = 'new';
    const STATUS_VEHICLE_ASSIGNED = 'vehicle_assigned';
    const STATUS_WASTE_REMOVED = 'waste_removed';
    const STATUS_CANCELLED = 'cancelled';
    public static function tableName()
    {
        return '{{%order}}';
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
            [['order_time', 'created_at', 'updated_at'], 'safe'],
            [['address', 'cancel_reason'], 'string', 'max' => 255],
            ['status', 'default', 'value' => self::STATUS_NEW],
            ['waste_type', 'in', 'range' => array_keys(self::getWasteTypes())],
            ['container_volume', 'in', 'range' => array_keys(self::getContainerVolumes())],
            ['status', 'in', 'range' => array_keys(self::getStatuses())],
            ['order_date', 'date', 'format' => 'php:Y-m-d'],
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
            'cancel_reason' => 'Причина отмены',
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
            '8m³' => '8м³',
            '20m³' => '20м³',
            '27m³' => '27м³',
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
    public function getStatusLabel()
    {
        return self::getStatuses()[$this->status] ?? $this->status;
    }

    public function getWasteTypeLabel()
    {
        return self::getWasteTypes()[$this->waste_type] ?? $this->waste_type;
    }
    public function canBeCancelled(): bool
{
    return $this->status === self::STATUS_NEW;
}
}
