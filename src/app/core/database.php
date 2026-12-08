<?php
function connectDB(): PDO {
    $host = getenv('DB_HOST');
    $db = getenv('POSTGRES_DB');
    $pdo = new PDO("pgsql=host=$host;dbname=$db", getenv('POSTGRES_USER'), getenv('POSTGRESS_PASSWORD') , [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    return $pdo;
}
?>