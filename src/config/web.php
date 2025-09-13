<?php

$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'task-api',
    'basePath' => dirname(__DIR__),
    'components' => [
        'db' => $db,
         'user' => [
            'identityClass' => false, // Отключаем аутентификацию
            'enableAutoLogin' => false,
            'enableSession' => false,
        ],
        'request' => [
            'parsers' => [
                'application/json' => 'yii\web\JsonParser',
            ],
        ],
        'urlManager' => [
            'enablePrettyUrl' => true,    // Должно быть true
            'showScriptName' => false,    // Должно быть false
            'enableStrictParsing' => false, // Должно быть false для разработки
            'rules' => [
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => 'task',
                    'pluralize' => false,   // Отключает автоматическое множественное число
                ],
            ],
        ],
    ],
];

return $config;