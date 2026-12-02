<?php

$url = $_SERVER['REQUEST_URI'];
$path = parse_url($url, PHP_URL_PATH);

function viewsBuilder(string $view, string $title) {
    require __DIR__ . '/../app/views/partials/header.php';
    require __DIR__ . '/../app/views/' . $view . '.php';
    require __DIR__ . '/../app/views/partials/footer.php';
}

if ($path === '/') {
    viewsBuilder("homepage", "Camagru");
} 
elseif ($path === '/register') {
    viewsBuilder("register", "Camagru");
} 
else {
    http_response_code(404);
    viewsBuilder("error404", "Camagru");
}
?>