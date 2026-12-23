<?php
declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';

use App\Controller;
use App\Router;

try {
    $router = new Router();

    require __DIR__ . '/../routes.php';

    $router->dispatch(
        $_SERVER['REQUEST_METHOD'],
        $_SERVER['REQUEST_URI']
    );

} catch (Throwable $e) {

    error_log((string) $e);

    http_response_code(500);

    $debug = getenv('APP_ENV') !== 'production';

    (new Controller())->render(
        'errors/500',
        [
            'message' => $debug ? $e->getMessage() : null,
        ],
        'Server Error'
    );
}
