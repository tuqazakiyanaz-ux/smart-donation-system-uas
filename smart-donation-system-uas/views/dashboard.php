<?php

session_start();

if(!isset($_SESSION['user'])) {
    header("Location: login.php");
}

require_once '../config/Database.php';

$db = (new Database())->getConnection();

$totalRecipient =
$db->query("SELECT COUNT(*) as total FROM recipients")
   ->fetch(PDO::FETCH_ASSOC);

$totalDonation =
$db->query("SELECT SUM(amount) as total FROM donations")
   ->fetch(PDO::FETCH_ASSOC);

$totalDistribution =
$db->query("SELECT COUNT(*) as total FROM distributions")
   ->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1">

<title>Dashboard</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

</head>

<body class="hold-transition sidebar-mini">

<div class="wrapper">

<nav class="main-header navbar navbar-expand navbar-white navbar-light">

<ul class="navbar-nav">

<li class="nav-item">

<a class="nav-link"
   data-widget="pushmenu"
   href="#">

<i class="fas fa-bars"></i>

</a>

</li>

</ul>

<ul class="navbar-nav ms-auto">

<li class="nav-item">

<span class="me-3">

<?= $_SESSION['user']; ?>

</span>

<a href="../logout.php"
   class="btn btn-danger btn-sm">

Logout

</a>

</li>

</ul>

</nav>

<aside class="main-sidebar sidebar-dark-primary elevation-4">

<a href="#"
   class="brand-link text-center">

<span class="brand-text font-weight-light">

Smart Donation

</span>

</a>

<div class="sidebar">

<nav class="mt-2">

<ul class="nav nav-pills nav-sidebar flex-column">

<li class="nav-item">

<a href="dashboard.php"
   class="nav-link active">

<i class="nav-icon fas fa-tachometer-alt"></i>

<p>Dashboard</p>



</a>

</li>

<li class="nav-item">

<a href="donations/index.php"
   class="nav-link">

<i class="nav-icon fas fa-donate"></i>

<p>Donasi</p>

</a>

</li>

<li class="nav-item">

<a href="recipients/index.php"
   class="nav-link">

<i class="nav-icon fas fa-users"></i>

<p>Penerima</p>

</a>

</li>

<li class="nav-item">

<a href="distributions/index.php"
   class="nav-link">

<i class="nav-icon fas fa-box"></i>

<p>Distribusi</p>

</a>

</li>

</ul>

</nav>

</div>

</aside>

<div class="content-wrapper">

<section class="content-header">

<div class="container-fluid">

<h1 class="mt-3">

Dashboard

</h1>



</div>

</section>

<section class="content">

<div class="container-fluid">

<div class="row">

<div class="col-lg-4">

<div class="small-box bg-info">

<div class="inner">

<h3>

<?= $totalRecipient['total']; ?>

</h3>

<p>Total Penerima</p>

</div>

<div class="icon">

<i class="fas fa-users"></i>

</div>

</div>

</div>

<div class="col-lg-4">

<div class="small-box bg-success">

<div class="inner">

<h3>

Rp <?= number_format($totalDonation['total'] ?? 0); ?>

</h3>

<p>Total Donasi</p>

</div>

<div class="icon">

<i class="fas fa-donate"></i>

</div>

</div>

</div>

<div class="col-lg-4">

<div class="small-box bg-warning">

<div class="inner">

<h3>

<?= $totalDistribution['total']; ?>

</h3>

<p>Total Distribusi</p>

</div>

<div class="icon">

<i class="fas fa-box"></i>

</div>

</div>

</div>

</div>

</div>

</section>

</div>

</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<footer class="main-footer text-center">

<strong>
Smart Donation Distribution System
</strong>

</footer>

</body>
</html>