<?php

/* @var $this \yii\web\View */
/**  @var UserSearch $searchModel  */
/**  @var \yii\data\ActiveDataProvider $dataProvider  */

use andrewdanilov\adminpanel\models\User;
use andrewdanilov\adminpanel\models\UserSearch;
use andrewdanilov\gridtools\FontawesomeActionColumn;
use yii\grid\GridView;
use yii\bootstrap5\Html;

$this->title = 'Пользователи';

?>

    <div class="form-group">
        <?= Html::a('Новый пользователь', ['update'], ['class' => 'btn btn-danger']) ?>
    </div>

<?= GridView::widget([
    'filterModel' => $searchModel,
    'dataProvider' => $dataProvider,
    'columns' => [
        [
            'attribute' => 'id',
            'headerOptions' => ['width' => 100],
        ],
        'username',
        'email',
        [
            'attribute' => 'status',
            'value' => function(User $model) {
                $statuses = User::getStatuses();
                return $statuses[$model->status];
            },
            'filter' => User::getStatuses(),
        ],
        'is_admin:boolean',
        [
        'label' => 'Заказы',
        'format' => 'raw',
        'value' => function ($model) {
            $count = \common\models\Order::find()->where(['user_id' => $model->id])->count();
            return Html::a("Заказы ($count)", ['order/index', 'user_id' => $model->id]);
        },
        ],
        

        [
            'class' => FontawesomeActionColumn::class,
            'template' => '{update}{delete}',
        ]
    ]
]) ?> 