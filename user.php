<?php
require 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->query("SELECT name, email FROM users");
$users = $stmt->fetchAll(); // WAJIB fetchAll()
?>

<h3>Daftar User</h3>

<?php foreach ($users as $u): ?>
    <?= $u['name'] ?> - <?= $u['email'] ?><br>
<?php endforeach; ?>

<br><a href="profile.php">Kembali</a>