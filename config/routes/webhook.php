<?php

use Slim\Routing\RouteCollectorProxy;

/** @var $app */
$app->group('', function (RouteCollectorProxy $group)
{
    $group->group('/webhook', function (RouteCollectorProxy $group)
    {
        $group->post('', [\Controller\Webhook\WebhookController::class, 'post']);

    })->add(\App\Middleware\WebhookMiddleware::class);
});
