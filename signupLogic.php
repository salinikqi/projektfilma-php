<?php
require_once('config.php');

if (isset($_POST['submit'])) {
    $name     = trim($_POST['name'] ?? '');
    $surname  = trim($_POST['surname'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($name) || empty($surname) || empty($username) || empty($email) || empty($password)) {
        header("Location: signup.php?error=Plotësoni të gjitha fushat!");
        exit;
    }

    $check = $connect->prepare("SELECT id FROM users WHERE username = :username OR email = :email");
    $check->execute([':username' => $username, ':email' => $email]);

    if ($check->fetch()) {
        header("Location: signup.php?error=Username ose Email ekziston tashmë!");
        exit;
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $connect->prepare("INSERT INTO users (name, surname, username, email, password) VALUES (:name, :surname, :username, :email, :password)");
    $stmt->execute([
        ':name'     => $name,
        ':surname'  => $surname,
        ':username' => $username,
        ':email'    => $email,
        ':password' => $hashedPassword
    ]);

    header("Location: login.php?success=Regjistrimi u krye me sukses! Tani mund të kyçeni.");
    exit;
} else {
    header("Location: signup.php");
    exit;
}
?>
