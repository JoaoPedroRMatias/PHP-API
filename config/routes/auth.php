<?php

use Slim\Routing\RouteCollectorProxy;

/** @var $app */
$app->group('/api', function (RouteCollectorProxy $group)
{
    $group->group('/auth/login', function (RouteCollectorProxy $group)
    {
        $group->post('', [\Controller\Auth\AuthController::class, 'login']);
    });

    $group->group('/auth', function (RouteCollectorProxy $group)
    {
        $group->post('/push-token', [\Controller\Auth\AuthController::class, 'savePushToken']);
    })->add(\App\Middleware\AuthMiddleware::class);
});
