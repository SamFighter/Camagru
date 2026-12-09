<?php

require_once __DIR__ . '/../app/core/database.php';

$url = $_SERVER['REQUEST_URI'];
$path = parse_url($url, PHP_URL_PATH);
$errors = [];

function viewsBuilder(string $view, string $title, $errors = []) {
    require __DIR__ . '/../app/views/partials/header.php';
    require __DIR__ . '/../app/views/' . $view . '.php';
    require __DIR__ . '/../app/views/partials/footer.php';
}

function checkUsername(string $username): array {
    $errors = [];

    if ($username === '') {
        $errors[] = 'username needed';
        return $errors;
    }
    if (strlen($username) > 20) {
        $errors[] = 'username too big';
        return $errors;
    }
    elseif (strlen($username) < 3) {
        $errors[] = 'username too small';
        return $errors;
    }
    if (!ctype_alnum($username)) {
        $errors[] = 'username contain special character';
        return $errors;
    }
    return $errors;
}

function checkEmail(string $email): array {
    $errors = [];

    if ($email === '') {
        $errors[] = 'Adress mail needed';
        return $errors;
    }
    if (strlen($email) > 255) {
        $errors[] = 'Adress mail too big';
        return $errors;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Adress mail is not valide';
        return $errors;

    }
    return $errors;
}

function checkPassword(string $password): array {
    $errors = [];

    if ($password === '') {
        $errors[] = 'Password needed';
        return $errors;
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password too small';
        return $errors;
    }
    if (!preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password)) {
        $errors[] = 'Password must have at least one uppercase and one number';
        return $errors;
    }
    return $errors;
}

if ($path === '/') {
    viewsBuilder("homepage", "Camagru");
} 
elseif ($path === '/register') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $value = trim($_POST['username'] ?? '');
        $errors = array_merge($errors, checkUsername($value));

        $value = trim($_POST['email'] ?? '');
        $errors = array_merge($errors, checkEmail($value));

        $value = $_POST['password'] ?? '';
        $errors = array_merge($errors, checkPassword($value));
    }
    $pdo = connectDB();
    viewsBuilder("register", "Camagru", $errors);
} 
else {
    http_response_code(404);
    viewsBuilder("error404", "Camagru");
}
