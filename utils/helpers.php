<?php

function _file(string $base_path_with_file): string
{
    return BASE_PATH . "$base_path_with_file.php";
}

function dd(mixed $param): never
{
    echo "<pre>";
    var_dump($param);
    echo "</pre>";
    die();
}

function controller($name)
{
    return "app\\http\\controllers\\{$name}Controller";
}

function handleRoutes($routes)
{
    foreach ($routes as $route) {
        if ($route['uri'] == $_SERVER['REQUEST_URI'] && $_SERVER['REQUEST_METHOD'] == $route['method']) {
            if (is_callable($route['handler'])) {
                $route['handler']();
            } else if (is_string($route['handler'])) {
                [$class, $method] = explode('::', $route['handler']);
                (new $class)->$method();
            }
            exit;
        }
    }
}