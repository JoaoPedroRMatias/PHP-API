<?php

namespace Controller\Webhook;

use Controller\Controller;
use Exception;

class WebhookController extends Controller
{
    public function post($request, $response): mixed
    {
        try {
            $params = $request->getParsedBody();
            return $this->success($response, $params);

        } catch (Exception $e) {
            return $this->error($response, ['title' => 'OOPS', 'description' => $e->getMessage(), 'code' => 'WHK#001']);
        }
    }
}
