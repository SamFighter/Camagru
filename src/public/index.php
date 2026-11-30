<?php

$url = $_SERVER['REQUEST_URI'];
$path = parse_url($url, PHP_URL_PATH);

if ($path === '/') {
    $title = "Camagru";
    require __DIR__ . '/../app/views/partials/header.php';
    require __DIR__ . '/../app/views/homepage.php';
    require __DIR__ . '/../app/views/partials/footer.php';
} else {
    $title = "Camagru";
    require __DIR__ . '/../app/views/error404.php';
}
?>