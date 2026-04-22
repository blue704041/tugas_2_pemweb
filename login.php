<?php require 'db.php'; ?>

<div class="container mt-5">
    <div class="card p-4 shadow">
        <h3 class="text-center mb-3">Login</h3>

        <?php
        if (isset($_POST['login'])) {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user'] = $user;
                header("Location: profile.php");
            } else {
                echo "<div class='alert alert-danger'>Login gagal</div>";
            }
        }
        ?>

        <form method="POST">
            <input class="form-control mb-2" name="email" placeholder="Email" required>
            <input class="form-control mb-2" type="password" name="password" placeholder="Password" required>
            <button class="btn btn-success w-100" name="login">Login</button>
        </form>

        <a href="register.php" class="text-center mt-2">Belum punya akun? Register</a>
    </div>
</div>