<?php

declare(strict_types=1);

namespace backend\controllers;

use andrewdanilov\adminpanel\controllers\BackendController;
use common\models\Order;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * Управление заказами пользователей (только для админа).
 */
class OrderController extends BackendController
{
    public function behaviors(): array
    {
        return array_merge(parent::behaviors(), [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                        // пускаем только админов
                        'matchCallback' => function () {
                            $identity = Yii::$app->user->identity;
                            return $identity !== null && !empty($identity->is_admin);
                        },
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'change-status' => ['post'],
                ],
            ],
        ]);
    }

    /**
     * Список всех заказов. Можно отфильтровать по пользователю: /order/index?user_id=5
     */
    public function actionIndex(?int $user_id = null, ?string $status = null): string
    {
        $query = Order::find()->with('user')->orderBy(['created_at' => SORT_DESC]);

        if ($user_id) {
            $query->andWhere(['user_id' => $user_id]);
        }

        if ($status !== null && $status !== '' && array_key_exists($status, Order::getStatuses())) {
            $query->andWhere(['status' => $status]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 20],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'userId' => $user_id,
            'currentStatus' => $status,
        ]);
    }

    /**
     * Смена статуса заказа (POST).
     */
    public function actionChangeStatus(int $id): Response
{
    $order = Order::findOne($id);
    if ($order === null) {
        throw new NotFoundHttpException('Заказ не найден.');
    }

    $status = Yii::$app->request->post('status');
    $reason = trim((string)Yii::$app->request->post('cancel_reason', ''));

    if (is_string($status) && array_key_exists($status, Order::getStatuses())) {
        if ($status === Order::STATUS_CANCELLED && $reason === '') {
            Yii::$app->session->setFlash('error', 'Укажите причину отмены.');
            return $this->redirect(Yii::$app->request->referrer ?: ['index']);
        }

        $order->status = $status;
        // причина хранится только у отменённых заказов
        $order->cancel_reason = $status === Order::STATUS_CANCELLED ? mb_substr($reason, 0, 255) : null;

        if ($order->save(false)) {
            Yii::$app->session->setFlash('success', "Статус заказа №{$order->id} изменён.");
        } else {
            Yii::$app->session->setFlash('error', 'Не удалось сохранить статус.');
        }
    } else {
        Yii::$app->session->setFlash('error', 'Неверный статус.');
    }

    return $this->redirect(Yii::$app->request->referrer ?: ['index']);
}
}   // ← это закрывающая скобка класса OrderController