<?php
session_start();
$username_valid = "unnes";
$password_valid = "123456";

if (!isset($_POST['username']) || !isset($_POST['password'])){
    header('Location: index.php');
    exit;
}

$username = $_POST["username"];
$password = $_POST["password"];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: radial-gradient(circle, #e46a84, #f6ff44);
            height: 85vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .card {
            min-width: 550px;
            box-shadow: 0px 8px 24px rgba(0,0,0,0.15);
        }
        pre {
            background-color: #f6ff44;
            border-radius: 10px;
            padding: 10px;
        }
    </style>
</head>
<body>
    <div class="card p-4 text-center">
        <?php
        if (($username == $username_valid) && ($password == $password_valid)){

            $_SESSION['login'][] = [
                'username' => $username,
                'login_at' => date('Y-m-d H:i:s')
            ];

            echo '<h4 class="text-success">Selamat datang, <b>' . htmlspecialchars($username) . '</b></h4>';
            echo '<p>Anda telah login sebanyak: <b>' . count($_SESSION['login']) . '</b> kali</p>';
            echo '<br>';
            echo '<a href="logout.php" class="btn btn-danger mt-2">Logout</a>';

            echo '<hr><h6 class="text-muted mt-3">Detail Session:</h6>';
            echo '<pre class="text-start">';
            print_r($_SESSION['login']);
            echo '</pre>';
        } else {
            echo '<div class="alert alert-danger" role="alert">
                    <strong>Username atau Password salah!</strong>
                  </div>';
            echo '<a href="index.php" class="btn btn-secondary mt-2">Kembali ke Login</a>';
        }
        ?>
    </div>
</body>
</html>
