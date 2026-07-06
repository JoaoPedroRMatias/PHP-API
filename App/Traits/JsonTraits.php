<?php

namespace Traits;

trait JsonTraits
{
    /**
     * @param $response
     * @param mixed $data
     * @param array|null $message
     * @param int $code
     * @return mixed
     */
    public function success($response, mixed $data, int $code = 200): mixed
    {
        $data = ['result' => $data, 'error' => false];
        $response->getBody()->write(json_encode($data));
        return $response
            ->withHeader('Content-Type', 'application/json')
            ->withStatus($code);
    }


    public function error($response, ?array $message = ['title' => '', 'description' => '', 'code' => ''], $code = 400): mixed
    {
        $response->getBody()->write(json_encode(['error' => true, 'message' => $message]));
        return $response
            ->withHeader('Content-Type', 'application/json')
            ->withStatus($code);
    }
}