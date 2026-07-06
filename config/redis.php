<?php

return [
    \Predis\Client::class => DI\factory(function ($host, $port, $password) {
        return new \Predis\Client([
            'scheme'   => 'tcp',
            'host'     => $host,
            'port'     => $port,
            'password' => $password,
        ]);
    })
        ->parameter('host', DI\get('redis.host'))
        ->parameter('port', DI\get('redis.port'))
        ->parameter('password', DI\get('redis.password')),
];
