<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;

class ApiController extends Controller
{
    public $enableCsrfValidation = false; // Disable CSRF for API POST

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['contentNegotiator']['formats']['text/html'] = Response::FORMAT_JSON;

        return $behaviors;
    }

    public function actionTestPost()
    {
        $data = Yii::$app->request->post();
        return [
            'status' => 'success',
            'data' => $data
        ];
    }
}
