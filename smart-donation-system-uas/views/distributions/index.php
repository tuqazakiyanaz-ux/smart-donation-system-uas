<?php

require_once '../../config/Database.php';
require_once '../../models/Distribution.php';

$db = (new Database())->getConnection();

$distribution = new Distribution($db);

$data = $distribution->getAll();

$recipients = $db->query("SELECT * FROM recipients");
$donations = $db->query("SELECT * FROM donations");

?>

<!DOCTYPE html>
<html>
<head>

    <title>Distribusi Bantuan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="preconnect"
    href="https://fonts.googleapis.com">

    <link rel="preconnect"
    href="https://fonts.gstatic.com"
    crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
    rel="stylesheet">

</head>
<body>

<div class="container-fluid px-5 mt-5">
<h2>Distribusi Bantuan</h2>

<hr>

<div class="d-flex justify-content-between align-items-center mb-4">

<a href="../dashboard.php"
   class="btn btn-dark">

← Dashboard

</a>

</div>

<div class="card shadow-custom mb-4 w-100">

<div class="card-body">

<form method="POST">

<div class="row g-3">

<div class="col-md-3">

<select name="recipient_id"
        class="form-control">

<option>Pilih Penerima</option>

<?php while($r = $recipients->fetch(PDO::FETCH_ASSOC)) { ?>

<option value="<?= $r['id']; ?>">
    <?= $r['name']; ?>
</option>

<?php } ?>

</select>

</div>

<div class="col-md-3">

<select name="donation_id"
        class="form-control">

<option>Pilih Donasi</option>

<?php while($d = $donations->fetch(PDO::FETCH_ASSOC)) { ?>

<option value="<?= $d['id']; ?>">
    <?= $d['donor_name']; ?>
    - Rp <?= number_format($d['amount']); ?>
</option>

<?php } ?>

</select>

</div>

<div class="col-md-2">

<input type="date"
       name="distribution_date"
       class="form-control">

</div>

<div class="col-md-3">

<input type="text"
       name="notes"
       class="form-control"
       placeholder="Catatan">

</div>

<div class="col-md-1 d-grid">

<button class="btn btn-warning"
        name="save">

Distribusi

</button>

</div>

</div>

</form>

</div>

</div>

<br>

<?php

if(isset($_POST['save'])) {

    $distribution->distribute(
        $_POST['recipient_id'],
        $_POST['donation_id'],
        $_POST['distribution_date'],
        $_POST['notes']
    );

    header("Location:index.php");
}

?>

<table class="table table-bordered table-striped">

<thead>

<tr>

<th>No</th>
<th>Penerima</th>
<th>Donatur</th>
<th>Nominal</th>
<th>Tanggal</th>
<th>Catatan</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no = 1;

while($row = $data->fetch(PDO::FETCH_ASSOC)) {

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['recipient']; ?></td>

<td><?= $row['donor_name']; ?></td>

<td>Rp <?= number_format($row['amount']); ?></td>

<td><?= $row['distribution_date']; ?></td>

<td><?= $row['notes']; ?></td>

<td>

<a href="?delete=<?= $row['id']; ?>"
   class="btn btn-danger btn-sm">

Hapus

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

<?php

if(isset($_GET['delete'])) {

    $distribution->delete($_GET['delete']);

    header("Location:index.php");
}

?>

</div>

</body>
</html>