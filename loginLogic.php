<?php
require_once('config.php');

if (isset($_POST['submit'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        header("Location: login.php?error=Plotësoni username dhe fjalëkalimin!");
        exit;
    }

    $sql = $connect->prepare("SELECT * FROM users WHERE username = :username");
    $sql->execute([':username' => $username]);
    $user = $sql->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['name']     = $user['name'];

        header("Location: movies.php");
        exit;
    } else {
        header("Location: login.php?error=Username ose fjalëkalimi është i gabuar!");
        exit;
    }
} else {
    header("Location: login.php");
    exit;
}
?>
