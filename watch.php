<?php
include("header.php");

if (empty($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

$id = (int)($_GET['id'] ?? 0);
$stmt = $connect->prepare("SELECT * FROM movies WHERE id = :id");
$stmt->execute([':id' => $id]);
$movie = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$movie) {
    header('Location: movies.php');
    exit;
}
?>

<div class="container">
    <div style="margin-bottom: 15px;">
        <a href="movies.php" class="action-btn btn-edit">&larr; Kthehu te Filmat</a>
    </div>

    <div class="watch-box">
        <h1><?= htmlspecialchars($movie['title']) ?> (<?= htmlspecialchars($movie['release_year']) ?>)</h1>
        <p class="movie-meta" style="margin-bottom: 15px;">Zhanri: <?= htmlspecialchars($movie['genre']) ?></p>

        <?php if (!empty($movie['video_url'])): ?>
            <video controls autoplay style="width:100%; max-height:540px; background:#000; border-radius:8px;">
                <source src="<?= htmlspecialchars($movie['video_url']) ?>" type="video/mp4">
                Shfletuesi juaj nuk e mbështet videon.
            </video>
        <?php else: ?>
            <p>Videoja nuk është e disponueshme.</p>
        <?php endif; ?>

        <p style="margin-top: 15px; color: #ccc; line-height: 1.6;"><?= htmlspecialchars($movie['description']) ?></p>
    </div>
</div>

<?php include("footer.php"); ?>
