<?php
const BASE_PATH = __DIR__ . '/../';
include BASE_PATH . "utils/helpers.php";
_include('vendor/autoload');

use App\Core\Router;


$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
    strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
if ($isAjax) {
    $router = new Router;

    $router->get('/', 'Main');
    $router->get('/about', 'About');
    $router->get('/contacts', 'Contacts');

    if ($_SERVER['REQUEST_URI'] === '/' || $_SERVER['REQUEST_URI'] === '/main') {
        $router->smallBang('/', 'GET');
    } else if ($_SERVER['REQUEST_URI'] === '/about') {
        $router->smallBang('/about', 'GET');
    } else if ($_SERVER['REQUEST_URI'] === '/contacts') {
        $router->smallBang('/contacts', 'GET');
    }
    exit;
}

_include('pages/head');
_include('pages/nav-links');

?>
<section id="content">
    <?php
    $router = new Router;

    $router->get('/', 'Main');
    $router->get('/about', 'About');
    $router->get('/contacts', 'Contacts');

    if ($_SERVER['REQUEST_URI'] === '/' || $_SERVER['REQUEST_URI'] === '/main') {
        $router->smallBang('/', 'GET');
    } else if ($_SERVER['REQUEST_URI'] === '/about') {
        $router->smallBang('/about', 'GET');
    } else if ($_SERVER['REQUEST_URI'] === '/contacts') {
        $router->smallBang('/contacts', 'GET');
    }
    ?>
</section>
<?php

_include('pages/footer');