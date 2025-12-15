<?php
const BASE_PATH = __DIR__ . '/../';
include BASE_PATH . "utils/helpers.php";
include _file('vendor/autoload');
include _file('routes');

include _file('routes');

$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
    strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

if ($isAjax) {
    handleRoutes($routes);
    exit;
}

if ($_SERVER['REQUEST_URI'] === '/') {
    header('Location: /main');
    exit;
}

include _file('pages/head');
include _file('pages/nav-links');

?>
<section id="content">
    <?php
    handleRoutes($routes);
    ?>
</section>
<?php

include _file('pages/footer');