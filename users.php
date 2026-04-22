<?php
require 'db.php';

// CEK LOGIN
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// HAPUS SEMUA USER
if (isset($_POST['clear'])) {
    $pdo->exec("DELETE FROM users");
    echo "<div style='color:red; margin-bottom:10px;'>Semua user berhasil dihapus</div>";
}

// AMBIL SEMUA USER
$stmt = $pdo->query("SELECT * FROM users");
$users = $stmt->fetchAll(); // WAJIB fetchAll()
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar User</title>
</head>
<body>

<h2>Daftar User</h2>

<!-- 🔥 TOMBOL DI BAWAH JUDUL -->
<form method="POST" style="display:inline;">
    <button name="clear" onclick="return confirm('Yakin hapus semua user?')">
        Hapus Semua User
    </button>
</form>

<a href="register.php">
    <button>Kembali ke Register</button>
</a>

<hr>

<!-- 🔥 TAMPILKAN DATA USER -->
<?php if (count($users) > 0): ?>
    <?php foreach ($users as $u): ?>
        <p>
            <b>Nama:</b> <?= $u['name'] ?><br>
            <b>Email:</b> <?= $u['email'] ?><br>
            <b>Bio:</b> <?= $u['bio'] ?>
        </p>
        <hr>
    <?php endforeach; ?>
<?php else: ?>
    <p>Tidak ada user</p>
<?php endif; ?>

</body>
</html>