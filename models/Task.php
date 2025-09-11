<?php

namespace app\models;

use yii\db\ActiveRecord;

class Task extends ActiveRecord {

    public static function tableName() {
        return 'task';
    }

    public static function primaryKey() {
        return ['task_id'];
    }

    public function rules() {
        return [
            [['title', 'completed'], 'required'],

            [['task_id'], 'integer'],
            [['title'], 'string'],
            [['desc'], 'string'],
            [['completed'], 'boolean'],
            [['completed'], 'default', 'value' => false],

            [['created_at', 'updated_at'], 'safe'],
        ];
    }

    public function behaviors() {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => new \yii\db\Expression('NOW()'),
            ]
        ];
    }



}