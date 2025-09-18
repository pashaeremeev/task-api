<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Task extends ActiveRecord {

    public static function tableName() {
        return 'task';
    }

    public static function primaryKey() {
        return ['id'];
    }

    public function fields() {
        $fields = parent::fields();

        $fields['created_at'] = function ($model) {
            return $model->created_at
                ? Yii::$app->formatter->asDatetime($model->created_at, \DateTime::ATOM)
                : null;
        };
        $fields['updated_at'] = function ($model) {
            return $model->created_at
                ? Yii::$app->formatter->asDatetime($model->updated_at, \DateTime::ATOM)
                : null;
        };

        return $fields;
    }

    public function rules() {
        return [
            [['title', 'completed'], 'required'],

            [['id'], 'integer'],
            [['title'], 'string'],
            [['desc'], 'string'],
            [['completed'], 'boolean'],
            [['completed'], 'default', 'value' => false],

            [['created_at', 'updated_at'], 'safe'],

            [['title'], 'filter', 'filter' => 'trim', 'skipOnEmpty' => true],
            [['title'], 'filter', 'filter' => 'htmlspecialchars', 'skipOnEmpty' => true],

            [['desc'], 'filter', 'filter' => 'trim', 'skipOnEmpty' => true],
            [['desc'], 'filter', 'filter' => 'htmlspecialchars', 'skipOnEmpty' => true],

        ];
    }

    public function behaviors() {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => function () {
                    return date('Y-m-d H:i:s');
                },
            ]
        ];
    }
}