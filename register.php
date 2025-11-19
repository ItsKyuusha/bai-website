<?php
session_start();
include('koneksi.php');

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string(koneksiDB(), $_POST['username']);
    $password = md5($_POST['password']);
    $confirm_password = md5($_POST['confirm_password']);

    if ($password != $confirm_password) {
        $error = "Password dan Konfirmasi Password tidak sesuai!";
    } else {
        $query = "SELECT * FROM users WHERE username='$username'";
        $result = mysqli_query(koneksiDB(), $query);

        if (mysqli_num_rows($result) > 0) {
            $error = "Username sudah terdaftar!";
        } else {
            $query = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
            if (mysqli_query(koneksiDB(), $query)) {
                $_SESSION['username'] = $username;
                header("Location: dashboard_admin.php");
                exit;
            } else {
                $error = "Terjadi kesalahan, silakan coba lagi!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="Website Official Badan Amalan Islam Matholi'ul Anwar UDINUS">
    <meta name="keywords" content="HTML, CSS, JavaScript, Bootstrap, PHP">
    <meta name="author" content="Kyuusha">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="img/logo bai.png" type="image/x-icon">
    <title>Register - BAI Matholi'ul Anwar UDINUS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(to right, #0066cc, #66ccff);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .register-container {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 30px;
            width: 100%;
            max-width: 400px;
        }
        .btn-primary {
            background-color: #0066cc;
            border-color: #0066cc;
        }
        .btn-primary:hover {
            background-color: #005bb5;
            border-color: #005bb5;
        }
        .back-home {
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <h3 class="text-center mb-4">Register</h3>
        <?php if (isset($error)) { ?>
            <div class="alert alert-danger text-center" role="alert">
                <?php echo $error; ?>
            </div>
        <?php } ?>
        <form method="POST" action="">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <div class="mb-3">
                <label for="confirm_password" class="form-label">Konfirmasi Password</label>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
            </div>
            <button type="submit" name="register" class="btn btn-primary w-100 mb-3">Register</button>
            <a href="login.php" class="btn btn-outline-secondary w-100">Sudah punya akun? Login</a>
        </form>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
