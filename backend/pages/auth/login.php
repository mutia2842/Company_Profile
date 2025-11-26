<?php
session_start();
include '../../app.php';

// Jika sudah login, arahkan ke dashboard
if (isset($_SESSION['email'])) {
    echo "
        <script>
            alert('Anda harus logout dahulu');
            window.location.href='../dashboard/index.php';
        </script>
    ";
}
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - SMKN 1 Sanden</title>
    <link rel="shortcut icon" type="image/png" href="../../templates_admin/assets/images/logosmk.jpeg" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #54a7ef;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            padding: 2rem;
            max-width: 400px;
            width: 100%;
        }

        .logo {
            display: block;
            margin: 0 auto 1rem;
        }
    </style>
</head>

<body>
    <div class="login-card">
        <img src="../../templates_admin/assets/images/logosmk.jpeg" width="150" alt="Logo SMK" class="logo">
        <h4 class="text-center mb-4">Login</h4>

        <!-- Ganti action sesuai file login yang benar -->
        <form action="../../actions/auth/login.php" method="POST">
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" class="form-control" id="email" required placeholder="Masukan Email...">
            </div>
            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" class="form-control" id="password" required placeholder="Masukan Password...">
            </div>
            <button type="submit" class="btn btn-primary w-100 mb-3">Masuk</button>
            
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>