<?php
require_once('config.php');
if (!empty($_SESSION['username'])) {
    header('Location: movies.php');
} else {
    header('Location: login.php');
}
exit;
?>
