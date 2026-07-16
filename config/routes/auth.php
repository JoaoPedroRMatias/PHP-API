<?php

use Slim\Routing\RouteCollectorProxy;

/** @var $app */
$app->group('/api', function (RouteCollectorProxy $group)
{
    $group->group('/auth/login', function (RouteCollectorProxy $group)
    {
        $group->post('', [\Controller\Auth\AuthController::class, 'login']);
    });

});
