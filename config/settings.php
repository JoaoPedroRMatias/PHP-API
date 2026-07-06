<?php

return [
    'db.host'     => $_ENV['HOST'],
    'db.database' => $_ENV['DBNAME'],
    'db.user'     => $_ENV['USERNAME'],
    'db.pass'     => $_ENV['PASSWORD'],
    'db.port'     => $_ENV['PORT'] ?? 3306,
    'redis.host'      => $_ENV['REDIS_HOST'] ?? 'redis_smt',
    'redis.port'      => $_ENV['REDIS_PORT'] ?? 6379,
    'redis.password'  => $_ENV['REDIS_PASSWORD'],
    'webhook.secret'  => $_ENV['WEBHOOK_SECRET'],
];