<?php

require __DIR__ . '/../../vendor/autoload.php';

$http = new OpenSwoole\Http\Server("0.0.0.0", $argv[1]);
$http->set([
    'worker_num' => 2
]);
$http->on('request', function ($request, $response) {
    $requestUri = $request->server['request_uri'];

    try {
        if ($requestUri == "/error") {
            throw new \Exception("Error page");
        }

        $response->status(200);
        $response->end('Hello OpenSwoole!');
    } catch (\Throwable $e) {
        $response->status(500);
        $response->end('Something Went Wrong!');
    }
});

$http->start();
