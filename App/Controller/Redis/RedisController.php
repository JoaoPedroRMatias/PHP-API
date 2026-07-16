<?php

namespace Controller\Redis;

use Controller\Controller;
use Exception;

class RedisController extends Controller
{
    public function getStatus($request, $response): mixed
    {
        try {
            $keys = $this->redis->keys('vm:*');
            $vms = [];

            foreach ($keys as $key) {
                $data = $this->redis->get($key);
                $vms[] = json_decode($data, true);
            }

            return $this->success($response, $vms);

        } catch (Exception $e) {
            return $this->error($response, ['title' => 'OOPS', 'description' => $e->getMessage(), 'code' => 'RDS#001']);
        }
    }
}
