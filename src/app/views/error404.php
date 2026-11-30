<?php
http_response_code(404);
require __DIR__ . '/partials/header.php';
echo "<h1>This page doesn't exist</h1>";
require __DIR__ . '/partials/footer.php';
?>