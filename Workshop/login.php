<?php
require 'session_config.php';
require 'connect.php';
require 'blade.php';

$error = '';
$typedUsername = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $typedUsername = trim($_POST['username'] ?? '');

    // find the user
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$typedUsername]);
    $user = $stmt->fetch();

    // correct password? then log in
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: index.php');
        exit;
    }

    $error = 'Incorrect username or password.';
}

echo $blade->run('login', [
    'error'         => $error,
    'typedUsername' => $typedUsername,
]);