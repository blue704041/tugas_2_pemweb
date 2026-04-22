<?php require 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
?>

<div class="container mt-5">
    <div class="card p-4 shadow">
        <h3>Profil</h3>
        <p><b>Nama:</b> <?= $user['name'] ?></p>
        <p><b>Email:</b> <?= $user['email'] ?></p>
        <p><b>Bio:</b> <?= $user['bio'] ?></p>

        <a class="btn btn-warning" href="edit.php">Edit</a>
        <a class="btn btn-info" href="users.php">Daftar User</a>
        <a class="btn btn-danger" href="logout.php">Logout</a>
    </div>
</div>