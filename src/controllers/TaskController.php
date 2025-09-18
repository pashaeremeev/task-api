<?php

namespace app\controllers;

use yii\rest\ActiveController;
use app\models\Task;
use yii\web\NotFoundHttpException;

class TaskController extends ActiveController
{
    public $modelClass = 'app\models\Task';
    
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        
        $behaviors['cors'] = [
            'class' => \yii\filters\Cors::className(),
            'cors' => [
                'Origin' => ['*'],
                'Access-Control-Request-Method' => ['GET', 'POST', 'PUT', 'DELETE'],
            ],
        ];
        
        return $behaviors;
    }

    public function actionIndex() {
        return Task::find()->all();
    }

    public function actionView($id) {
        $task = Task::findOne($id);

        if (!$task) {
            throw new NotFoundHttpException('Задача не найдена');
        }
        
        return $task;
    }

    public function actionCreate() {
        $task = new Task();
        $task->load(Yii::$app->request->getRawBody(), '');

        if (!$task->validate()) {
            return $task->getErrors();
        }

        if ($task->save()) {
            return $task;
        }

        return $task->getErrors();
    }

    public function actionUpdate($id)
    {
        $task = Task::findOne($id);
        if (!$task) {
            throw new NotFoundHttpException('Задача не найдена');
        }

        $task->load(\Yii::$app->request->getRawBody(), '');

        if (!$task->validate()) {
            return $task->getErrors();
        }

        if ($task->save()) {
            return $task;
        }

        return $task->getErrors();
    }

    public function actionDelete($id) {
        $task = Task::findOne($id);

        if (!$task) {
            throw new NotFoundHttpException('Задача не найдена');
        }

        if ($task->delete()) {
            return;
        }

        return $task->getErrors();
    }
}