<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'netflix';

try {
    // Lidhja me serverin MySQL dhe krijimi automatik i databazës nëse nuk ekziston
    $pdoInit = new PDO("mysql:host=$host;charset=utf8mb4", $user, $password);
    $pdoInit->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdoInit->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    // Lidhja direkt me databazën 'netflix'
    $connect = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Krijimi i tabelave nëse nuk ekzistojnë
    $connect->exec("
        CREATE TABLE IF NOT EXISTS `users` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `name` VARCHAR(100) NOT NULL,
            `surname` VARCHAR(100) NOT NULL,
            `username` VARCHAR(50) NOT NULL UNIQUE,
            `email` VARCHAR(150) NOT NULL UNIQUE,
            `password` VARCHAR(255) NOT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS `movies` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `title` VARCHAR(150) NOT NULL,
            `genre` VARCHAR(100) NOT NULL,
            `release_year` INT NOT NULL,
            `description` TEXT,
            `poster_url` VARCHAR(255) NOT NULL,
            `video_url` VARCHAR(255) DEFAULT NULL
        ) ENGINE=InnoDB;
    ");

    // Shtimi i filmave fillestarë nëse tabela movies është bosh
    $movieCount = $connect->query("SELECT COUNT(*) FROM `movies`")->fetchColumn();
    if ($movieCount == 0) {
        $connect->exec("
            INSERT INTO `movies` (`id`, `title`, `genre`, `release_year`, `description`, `poster_url`, `video_url`) VALUES
            (1, 'Big Buck Bunny', 'Animacion', 2008, 'Një lepur i madh dhe i butë përballet me tre brejtës ngacmues në pyll.', 'images/big_buck_bunny.jpg', 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4'),
            (2, 'Sintel', 'Fantashkencë', 2010, 'Një vajzë e re niset në një udhëtim të rrezikshëm në kërkim të dragoit të saj të humbur.', 'images/sintel.jpg', 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/Sintel.mp4'),
            (3, 'Tears of Steel', 'Sci-Fi', 2012, 'Një grup luftëtarësh dhe shkencëtarësh përpiqen të shpëtojnë botën nga robotët.', 'images/tears_of_steel.jpg', 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/TearsOfSteel.mp4'),
            (4, 'Elephants Dream', 'Mister', 2006, 'Dy personazhe eksplorojnë një botë misterioze dhe mekanike.', 'images/elephants_dream.jpg', 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ElephantsDream.mp4')
        ");
    }


    // Përditësim i rrugëve të imazheve lokale nëse kanë qenë me URL të jashtme
    $connect->exec("
        UPDATE `movies` SET `poster_url` = 'images/big_buck_bunny.jpg' WHERE `id` = 1 AND `poster_url` LIKE 'http%';
        UPDATE `movies` SET `poster_url` = 'images/sintel.jpg' WHERE `id` = 2 AND `poster_url` LIKE 'http%';
        UPDATE `movies` SET `poster_url` = 'images/tears_of_steel.jpg' WHERE `id` = 3 AND `poster_url` LIKE 'http%';
        UPDATE `movies` SET `poster_url` = 'images/elephants_dream.jpg' WHERE `id` = 4 AND `poster_url` LIKE 'http%';
    ");

    // Shtimi i një përdoruesi default (admin / 123456) nëse nuk ka përdorues
    $userCount = $connect->query("SELECT COUNT(*) FROM `users`")->fetchColumn();
    if ($userCount == 0) {
        $defaultPass = password_hash('123456', PASSWORD_DEFAULT);
        $stmt = $connect->prepare("INSERT INTO `users` (`name`, `surname`, `username`, `email`, `password`) VALUES ('Admin', 'User', 'admin', 'admin@netflix.local', :pass)");
        $stmt->execute([':pass' => $defaultPass]);
    }

} catch (PDOException $e) {
    die("Lidhja me databazën dështoi: " . $e->getMessage());
}
?>
