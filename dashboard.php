<?php
include("header.php");

if (empty($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

$selectUsers = $connect->prepare("SELECT id, name, surname, username, email FROM users");
$selectUsers->execute();
$users = $selectUsers->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:10px;">
        <h1>Menaxhimi i Përdoruesve (Dashboard)</h1>
        <a href="profile.php?id=<?= $_SESSION['user_id'] ?>" class="btn-watch" style="padding:10px 18px;">Profili Im</a>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_GET['success']) ?></div>
    <?php endif; ?>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Emri</th>
                    <th>Mbiemri</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Veprimet</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= htmlspecialchars($user['id']) ?></td>
                    <td><?= htmlspecialchars($user['name']) ?></td>
                    <td><?= htmlspecialchars($user['surname']) ?></td>
                    <td><?= htmlspecialchars($user['username']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td>
                        <a href="profile.php?id=<?= $user['id'] ?>" class="action-btn btn-edit">Përditëso</a>
                        <a href="delete.php?id=<?= $user['id'] ?>" class="action-btn btn-delete" onclick="return confirm('A jeni i sigurt që doni ta fshini këtë përdorues?')">Fshij</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include("footer.php"); ?>
