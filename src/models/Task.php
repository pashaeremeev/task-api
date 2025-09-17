<?php

namespace app\models;

use yii\db\ActiveRecord;

class Task extends ActiveRecord {

    public static function tableName() {
        return 'task';
    }

    public static function primaryKey() {
        return ['id'];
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
                'value' => new \yii\db\Expression('NOW()'),
            ]
        ];
    }
}