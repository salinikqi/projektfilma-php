<?php
include("header.php");

if (empty($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

$id = (int)($_GET['id'] ?? $_SESSION['user_id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $surname  = trim($_POST['surname'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');

    if (!empty($name) && !empty($surname) && !empty($username) && !empty($email)) {
        $update = $connect->prepare("UPDATE users SET name = :name, surname = :surname, username = :username, email = :email WHERE id = :id");
        $update->execute([
            ':name'     => $name,
            ':surname'  => $surname,
            ':username' => $username,
            ':email'    => $email,
            ':id'       => $id
        ]);

        if ($id == $_SESSION['user_id']) {
            $_SESSION['username'] = $username;
            $_SESSION['name']     = $name;
        }

        header("Location: dashboard.php?success=Të dhënat u përditësuan me sukses!");
        exit;
    }
}

$stmt = $connect->prepare("SELECT id, name, surname, username, email FROM users WHERE id = :id");
$stmt->execute([':id' => $id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header("Location: dashboard.php");
    exit;
}
?>

<div class="auth-container">
    <div class="auth-box">
        <h1>Përditëso Përdoruesin</h1>

        <form method="post">
            <div class="form-group">
                <label>Emri</label>
                <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
            </div>
            <div class="form-group">
                <label>Mbiemri</label>
                <input type="text" name="surname" value="<?= htmlspecialchars($user['surname']) ?>" required>
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>

            <button class="btn-primary" type="submit">Ruaj Ndryshimet</button>
        </form>

        <div class="auth-footer">
            <a href="dashboard.php">&larr; Kthehu te Dashboard</a>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>
