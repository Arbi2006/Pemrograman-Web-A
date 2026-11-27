<?php

declare(strict_types=1);

class App
{
    protected object|string $controller = 'HomeController';
    protected string $method = 'index';
    protected array $params = [];

    public function __construct()
    {
        $url = $this->parseURL();

        if (!empty($url[0])) {
            $candidate = ucfirst($url[0]) . 'Controller';
            $file = ROOT_PATH . '/app/controllers/' . $candidate . '.php';
            if (file_exists($file)) {
                $this->controller = $candidate;
                unset($url[0]);
            } else {
                $this->notFound();
                return;
            }
        }

        $className = (string) $this->controller;
        $controllerObj = new $className();

        if (!empty($url[1])) {
            if (method_exists($controllerObj, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            } else {
                $this->notFound();
                return;
            }
        }

        $this->params = !empty($url) ? array_values($url) : [];
        call_user_func_array([$controllerObj, $this->method], $this->params);
    }

    public function parseURL(): array
    {
        if (!isset($_GET['url'])) {
            return [];
        }

        $url = trim((string) $_GET['url'], '/');
        if ($url === '') {
            return [];
        }

        $url = filter_var($url, FILTER_SANITIZE_URL);
        if (!is_string($url) || $url === '') {
            return [];
        }

        return explode('/', $url);
    }

    private function notFound(): void
    {
        http_response_code(404);
        extract(array_merge(view_shared_data(), [
            'title' => '404 Not Found',
            'path' => '/' . trim((string) ($_GET['url'] ?? ''), '/'),
        ]));
        require ROOT_PATH . '/app/views/errors/404.php';
    }
}