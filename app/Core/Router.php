<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Small path router. {id} matches digits, any other {name} matches a lowercase
 * slug. Matched values are passed to the handler as named string arguments.
 * Handlers are closures or [ControllerClass::class, 'method'] pairs.
 */
final class Router
{
    private array $routes = [];
    /** @var callable|null */
    private $notFound = null;

    public function get(string $pattern, callable|array $handler): void
    {
        $this->add('GET', $pattern, $handler);
    }

    public function post(string $pattern, callable|array $handler): void
    {
        $this->add('POST', $pattern, $handler);
    }

    public function notFound(callable $handler): void
    {
        $this->notFound = $handler;
    }

    private function add(string $method, string $pattern, callable|array $handler): void
    {
        $pattern = rtrim($pattern, '/') ?: '/';
        $regex = preg_replace_callback('#\{([a-z_]+)\}#', static function (array $m): string {
            return $m[1] === 'id'
                ? '(?P<id>[0-9]+)'
                : '(?P<' . $m[1] . '>[a-z0-9]+(?:-[a-z0-9]+)*)';
        }, $pattern);
        $this->routes[] = [$method, '#^' . $regex . '$#', $handler];
    }

    public function dispatch(string $method, string $path): void
    {
        $path = rtrim($path, '/') ?: '/';
        $method = $method === 'HEAD' ? 'GET' : $method;
        $allowed = [];

        foreach ($this->routes as [$routeMethod, $regex, $handler]) {
            if (!preg_match($regex, $path, $matches)) {
                continue;
            }
            if ($routeMethod !== $method) {
                $allowed[] = $routeMethod;
                continue;
            }
            $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
            if (is_array($handler) && is_string($handler[0])) {
                $handler = [new $handler[0](), $handler[1]];
            }
            $handler(...$params);
            return;
        }

        if ($allowed) {
            http_response_code(405);
            header('Allow: ' . implode(', ', array_unique($allowed)));
            echo 'Method not allowed';
            return;
        }

        if ($this->notFound) {
            ($this->notFound)();
        } else {
            http_response_code(404);
            echo 'Not found';
        }
    }
}
