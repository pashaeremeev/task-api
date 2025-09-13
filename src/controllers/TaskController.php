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
        $data = json_decode(Yii::$app->request->getRawBody(), true);

        if (isset($data['title'])) {
            $task->title = trim(htmlspecialchars($data['title']));
        }

        if (isset($data['desc'])) {
            $task->desc = trim(htmlspecialchars($data['desc']));
        }

        if (isset($data['completed']) && filter_var($data['completed'], FILTER_VALIDATE_BOOLEAN)) {
            $task->completed = $data['completed'];
        } else {
            $task->completed = false;
        }

        if ($task->validate() && $task->save()) {
            return $task;
        } else {
            return $task->getErrors();
        }
    }

    public function actionUpdate($id) {
        $task = Task::findOne($id);

        if ($task) {
            $data = json_decode(Yii::$app->request->getRawBody(), true);

            if (isset($data['completed']) && filter_var($data['completed'], FILTER_VALIDATE_BOOLEAN)) {
                $task->completed = $data['completed'];
            }

            if (isset($data['title'])) {
                $task->title =  trim(htmlspecialchars($data['title']));
            }

            if (isset($data['desc'])) {
                $task->desc =  trim(htmlspecialchars($data['desc']));
            }

            if ($task->validate()) {
                if ($task->update()) {
                    return $task;
                } else {
                   return $task->getErrors();
                }
            } else {
                return $task->getErrors();
            }

        } else {
            throw new NotFoundHttpException('Задача не найдена');
        }
    }

    public function actionDelete($id) {
        $task = Task::findOne($id);

        if ($task) {
            if ($task->delete()) {
                return;
            } else {
                return $task->getErrors();
            }
        } else {
            throw new NotFoundHttpException('Задача не найдена');
        }
    }
}