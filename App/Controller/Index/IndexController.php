<?php

namespace Controller\Index;

use Controller\Controller;
use Exception;

class IndexController extends Controller
{
    public function get($request, $response): mixed
    {
        try {
            return $this->success($response, ['API' => true]);

        } catch (Exception $e) {
            return $this->error($response, ['title' => 'OOPS', 'description' => $e->getMessage(), 'code' => 'IDX#001']);
        }
    }

    public function getAuth($request, $response): mixed
    {
        try {
            return $this->success($response, ['API AUTH' => true]);

        } catch (Exception $e) {
            return $this->error($response, ['title' => 'OOPS', 'description' => $e->getMessage(), 'code' => 'IDX#002']);
        }
    }
}
