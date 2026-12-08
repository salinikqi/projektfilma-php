<?php
include("header.php");
if (!empty($_SESSION['username'])) {
    header('Location: movies.php');
    exit;
}
?>

<div class="auth-container">
    <div class="auth-box">
        <h1>Kyçu (Sign In)</h1>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error"><?= htmlspecialchars($_GET['error']) ?></div>
        <?php endif; ?>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success"><?= htmlspecialchars($_GET['success']) ?></div>
        <?php endif; ?>

        <form action="loginLogic.php" method="post">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Shkruaj username (p.sh. admin)" required autofocus>
            </div>
            <div class="form-group">
                <label>Fjalëkalimi</label>
                <input type="password" name="password" placeholder="Shkruaj fjalëkalimin (p.sh. 123456)" required>
            </div>

            <button class="btn-primary" type="submit" name="submit">Kyçu</button>
        </form>

        <div class="auth-footer">
            Nuk ke llogari? <a href="signup.php">Regjistrohu tani</a>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>
