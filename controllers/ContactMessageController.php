<?php
namespace app\controllers;

use Yii;
use app\models\ContactMessage;
use yii\rest\ActiveController;
use yii\web\Response;

class ContactMessageController extends ActiveController
{
    public $modelClass = 'app\models\ContactMessage';

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        // Return JSON by default
        $behaviors['contentNegotiator']['formats']['text/html'] = Response::FORMAT_JSON;

        return $behaviors;
    }

    public function actions()
    {
        $actions = parent::actions();

        // Disable default 'create' action so we can handle JSON POST properly
        unset($actions['create']);

        return $actions;
    }

    public function actionCreate()
    {
        $model = new ContactMessage();
        $model->load(Yii::$app->request->post(), '');

        if ($model->validate() && $model->save()) {
            Yii::$app->response->statusCode = 201;
            return [
                'message' => 'Contact message saved',
                'data' => $model,
            ];
        }

        Yii::$app->response->statusCode = 400;
        return ['errors' => $model->errors];
    }
}
