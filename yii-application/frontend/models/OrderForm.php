<?php

namespace frontend\models;

use Yii;
use yii\base\Model;
use common\models\Order;

class OrderForm extends Model
{
    public $waste_type = '';
    public $container_volume = '';
    public $address = '';
    public $order_date = '';
    public $order_time = '';

    public function rules():array
    {
        return [
            [['waste_type', 'container_volume', 'address', 'order_date', 'order_time'], 'required'],
            ['waste_type', 'in', 'range' => array_keys(Order::getWasteTypes())],
            ['container_volume', 'in', 'range' => array_keys(Order::getContainerVolumes())],
            ['address', 'string', 'max' => 255],
            ['order_date', 'date', 'format' => 'php:Y-m-d'],
            ['order_time', 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'waste_type' => 'Тип отходов',
            'container_volume' => 'Объём контейнера',
            'address' => 'Адрес',
            'order_date' => 'Дата вывоза',
            'order_time' => 'Время вывоза',
        ];
    }

    public function save()
    {
        if (!$this->validate()) {
            return null;
            
        }

        $order = new Order();
        $order->user_id = Yii::$app->user->id;
        $order->waste_type = $this->waste_type;
        $order->container_volume = $this->container_volume;
        $order->address = $this->address;
        $order->order_date = $this->order_date;
        $order->order_time = $this->order_time;
        $order->status = Order::STATUS_NEW;

        return $order->save();
    }
}