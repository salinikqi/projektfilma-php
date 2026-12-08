<?php
include("header.php");
if (!empty($_SESSION['username'])) {
    header('Location: movies.php');
    exit;
}
?>

<div class="auth-container">
    <div class="auth-box">
        <h1>Regjistrohu (Sign Up)</h1>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error"><?= htmlspecialchars($_GET['error']) ?></div>
        <?php endif; ?>

        <form action="signupLogic.php" method="post">
            <div class="form-group">
                <label>Emri</label>
                <input type="text" name="name" placeholder="Shkruaj emrin" required>
            </div>
            <div class="form-group">
                <label>Mbiemri</label>
                <input type="text" name="surname" placeholder="Shkruaj mbiemrin" required>
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Zgjidh një username" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Shkruaj email-in" required>
            </div>
            <div class="form-group">
                <label>Fjalëkalimi</label>
                <input type="password" name="password" placeholder="Krijo një fjalëkalim" required>
            </div>

            <button class="btn-primary" type="submit" name="submit">Krijo Llogarinë</button>
        </form>

        <div class="auth-footer">
            Ke tashmë një llogari? <a href="login.php">Kyçu këtu</a>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>
