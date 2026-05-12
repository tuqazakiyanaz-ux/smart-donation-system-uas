<?php

session_start();

require_once '../config/Database.php';
require_once '../models/User.php';

$db = (new Database())->getConnection();

$user = new User($db);

if(isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = $user->login($username, $password);

    if($result) {

        $_SESSION['user'] = $username;

        header("Location: dashboard.php");

    } else {

        $error = "Username atau password salah!";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
      rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>

body {

    height: 100vh;

    display: flex;

    justify-content: center;

    align-items: center;

    background: linear-gradient(
        135deg,
        #1a1a1e,
        #cacad1
    );
}

.login-card {

    width: 400px;

    border: none;

    border-radius: 20px;

    overflow: hidden;

    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}

.card-header {

    background: #343a40;

    color: white;

    text-align: center;

    padding: 25px;
}

.card-header i {

    font-size: 50px;

    margin-bottom: 10px;
}

.card-body {

    padding: 35px;
}

.form-control {

    border-radius: 10px;

    padding: 12px;
}

.btn-login {

    border-radius: 10px;

    padding: 12px;

    font-weight: bold;
}

.system-title {

    font-size: 18px;

    margin-top: 10px;
}

</style>

</head>

<body>

<div class="card login-card">

<div class="card-header">

<i class="fas fa-hand-holding-heart"></i>

<h3>

Smart Donation

</h3>

<div class="system-title">

Distribution System

</div>

</div>

<div class="card-body">

<?php if(isset($error)) : ?>

<div class="alert alert-danger">

<?= $error; ?>

</div>

<?php endif; ?>

<form method="POST">

<div class="mb-3">

<label>

Username

</label>

<input type="text"
       name="username"
       class="form-control"
       placeholder="Masukkan username"
       required>

</div>

<div class="mb-4">

<label>

Password

</label>

<input type="password"
       name="password"
       class="form-control"
       placeholder="Masukkan password"
       required>

</div>

<button type="submit"
        name="login"
        class="btn btn-dark w-100 btn-login">

<i class="fas fa-sign-in-alt"></i>

Login

</button>

</form>

</div>

</div>

</body>
</html>