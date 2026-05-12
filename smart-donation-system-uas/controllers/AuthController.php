<?php
session_start();

require_once '../config/Database.php';
require_once '../models/User.php';

$db = (new Database())->getConnection();

$user = new User($db);

if(isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $user->login($email, $password);

    if($stmt->rowCount() > 0) {

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        $_SESSION['user'] = $data['name'];

        header("Location: ../views/dashboard.php");

    } else {

        echo "Login gagal";
    }
}
?>