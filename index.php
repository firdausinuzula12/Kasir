<?php
session_start();
include 'koneksi.php';

// untuk cek username dan password 
if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    // mengambil data username dan password dari kasir_user
    $query = mysqli_query($koneksi, "SELECT * FROM kasir_user WHERE username='$username' AND password='$password'");
    $data  = mysqli_fetch_assoc($query);

    if ($data) {
        //menyimpan data ke session agar bisa diakses di semua halaman
        $_SESSION['id_user']  = $data['id_user'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['level']    = $data['level'];

        //arahkan berdasarkan level user
        if ($data['level'] == 'User') {
            header("Location: Kasir/index.php");
        } else {
            header("Location: Admin/index.php");
        }
        exit;
    } else {
        echo "<script>alert('Username atau password salah!');history.back();</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User - Login</title>
   <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin-top: 100px;
        }

        .login {
            background-color: #BADFDB;
            display: inline-block;
            text-align: left;
            padding: 20px;
            border: 3px solid #0d0101;
        }

        label, input {
            display: block;
            margin-bottom: 10px;
        }

        input {
            padding: 5px;
            width: 200px;
        }

        .btn-login {
            width: 100%;
            padding: 6px;
            background: #41A67E;
            color: #fff;
            border: none;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <center>
        <h2>Silahkan Login</h2>
        <form method="post" action="">
            <div class="login">
                <label>Username</label>
                <input type="text" name="username" placeholder="username" required>
                <label>Password</label>
                <input type="password" name="password" placeholder="password" required>
                <button class="btn-login" type="submit" name="login"> Login</button>
            </div>
        </form>
    </center>
</body>
</html>