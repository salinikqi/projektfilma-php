<?php
include("header.php");

if (empty($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

$search = trim($_GET['search'] ?? '');
$genre  = trim($_GET['genre'] ?? '');

$query = "SELECT * FROM movies WHERE 1=1";
$params = [];

if (!empty($search)) {
    $query .= " AND title LIKE :search";
    $params[':search'] = "%$search%";
}

if (!empty($genre)) {
    $query .= " AND genre LIKE :genre";
    $params[':genre'] = "%$genre%";
}

$stmt = $connect->prepare($query);
$stmt->execute($params);
$movies = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <div class="hero-banner">
        <h1>Mirë se erdhe në NetFlix, <?= htmlspecialchars($_SESSION['name'] ?? $_SESSION['username']) ?>!</h1>
        <p>Shiko filmat më të fundit në cilësi të lartë. Zgjidh filmin tënd të preferuar më poshtë ose kërko sipas kategorisë.</p>
        <a href="watch.php?id=2" class="btn-watch" style="display:inline-block; padding: 12px 28px;">&#9654; Shiko Filmin Kryesor (Sintel)</a>
    </div>

    <div class="filter-bar">
        <h2>Katalogu i Filmave</h2>
        <form class="search-form" method="get" action="movies.php">
            <input type="text" name="search" placeholder="Kërko film..." value="<?= htmlspecialchars($search) ?>">
            <select name="genre">
                <option value="">Të gjitha zhanret</option>
                <option value="Animacion" <?= $genre === 'Animacion' ? 'selected' : '' ?>>Animacion</option>
                <option value="Fantashkencë" <?= $genre === 'Fantashkencë' ? 'selected' : '' ?>>Fantashkencë</option>
                <option value="Sci-Fi" <?= $genre === 'Sci-Fi' ? 'selected' : '' ?>>Sci-Fi</option>
                <option value="Mister" <?= $genre === 'Mister' ? 'selected' : '' ?>>Mister</option>
            </select>
            <button type="submit">Kërko</button>
        </form>
    </div>

    <?php if (count($movies) > 0): ?>
        <div class="movies-grid">
            <?php foreach ($movies as $movie): ?>
                <div class="movie-card">
                    <img src="<?= htmlspecialchars($movie['poster_url']) ?>" alt="<?= htmlspecialchars($movie['title']) ?>">
                    <div class="movie-info">
                        <h3><?= htmlspecialchars($movie['title']) ?></h3>
                        <div class="movie-meta"><?= htmlspecialchars($movie['genre']) ?> &bull; <?= htmlspecialchars($movie['release_year']) ?></div>
                        <p class="movie-desc"><?= htmlspecialchars($movie['description']) ?></p>
                        <a href="watch.php?id=<?= $movie['id'] ?>" class="btn-watch">&#9654; Shiko Tani</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p style="color:#aaa; text-align:center; padding:40px;">Nuk u gjet asnjë film me këto kritere.</p>
    <?php endif; ?>
</div>

<?php include("footer.php"); ?>
