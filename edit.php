<?php
require 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $bio = $_POST['bio'];
    $id = $_SESSION['user']['id'];

    $stmt = $pdo->prepare("UPDATE users SET name=?, bio=? WHERE id=?");
    $stmt->execute([$name, $bio, $id]);

    $_SESSION['user']['name'] = $name;
    $_SESSION['user']['bio'] = $bio;

    echo "Update berhasil <br>";
}
?>

<h3>Edit Profil</h3>
<form method="POST">
    <input name="name" value="<?= $_SESSION['user']['name'] ?>"><br>
    <textarea name="bio"><?= $_SESSION['user']['bio'] ?></textarea><br>
    <button name="update">Update</button>
</form>

<a href="profile.php">Kembali</a>