<?php

$routes = [
    [
        'uri' => '/',
        'method' => 'GET',
        'handler' => function () {
            header('Location: /main');
        }
    ],
    [
        'uri' => '/main',
        'method' => 'GET',
        'handler' => controller('Main') . '::index'
    ],
    [
        'uri' => '/about',
        'method' => 'GET',
        'handler' => controller('About') . '::index'
    ],
    [
        'uri' => '/contacts',
        'method' => 'GET',
        'handler' => controller('Contacts') . '::index'
    ]
];