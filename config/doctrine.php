<?php

use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\ORMSetup;
use Predis\Client as PredisClient;
use Symfony\Component\Cache\Adapter\RedisAdapter;

return [

    \Doctrine\ORM\EntityManager::class => Di\factory(function (
        $host,
        $db,
        $user,
        $pass,
        $port,
        $redisHost,
        $redisPort,
        $redisPassword
    ) {

        $cache = new RedisAdapter(new PredisClient([
            'scheme' => 'tcp',
            'host' => $redisHost,
            'port' => (int) $redisPort,
            'password' => $redisPassword !== '' ? $redisPassword : null,
        ]), namespace: 'php_api_doctrine');

        $config = ORMSetup::createAttributeMetadataConfiguration(
            paths: [__DIR__ . '/../App/Entity'],
            cache: $cache,
        );

        $connection = DriverManager::getConnection([
            'driver' => 'pdo_mysql',
            'driverOptions' => [1002 => 'SET NAMES utf8'],
            'host' => $host,
            'port' => $port,
            'dbname' => $db,
            'user' => $user,
            'password' => $pass,
            'charset' => 'utf8mb4',
        ], $config);

        return new EntityManager($connection, $config);
    })
        ->parameter('host', DI\get('db.host'))
        ->parameter('db', DI\get('db.database'))
        ->parameter('user', DI\get('db.user'))
        ->parameter('pass', DI\get('db.pass'))
        ->parameter('port', DI\get('db.port'))
        ->parameter('redisHost', DI\get('redis.host'))
        ->parameter('redisPort', DI\get('redis.port'))
        ->parameter('redisPassword', DI\get('redis.password'))

];