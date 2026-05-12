<?php

require_once '../../config/Database.php';
require_once '../../models/Donation.php';

$db = (new Database())->getConnection();

$donation = new Donation($db);

$data = $donation->getAll();

?>

<!DOCTYPE html>
<html>
<head>

    <title>Data Donasi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

    <h2>Data Donasi</h2>

    <hr>

<div class="d-flex justify-content-between align-items-center mb-4">


<a href="../dashboard.php"
   class="btn btn-dark">

← Dashboard

</a>

</div>

<div class="card shadow mb-4">

<div class="card-body">

<form method="POST">

<div class="row">

    <div class="col-md-3">
        <input type="text"
               name="donor_name"
               class="form-control"
               placeholder="Nama Donatur">
    </div>

    <div class="col-md-3">
        <input type="text"
               name="donation_type"
               class="form-control"
               placeholder="Jenis Donasi">
    </div>

    <div class="col-md-2">
        <input type="number"
               name="amount"
               class="form-control"
               placeholder="Nominal">
    </div>

    <div class="col-md-2">
        <input type="date"
               name="donation_date"
               class="form-control">
    </div>

    <div class="col-md-2">
        <button class="btn btn-success"
                name="save">

            Simpan

        </button>
    </div>

</div>

</form>

</div>

</div>

<br>

<?php

if(isset($_POST['save'])) {

    $donation->create(
        $_POST['donor_name'],
        $_POST['donation_type'],
        $_POST['amount'],
        $_POST['donation_date']
    );

    header("Location:index.php");
}

?>

<table class="table table-bordered table-striped">

<thead>

<tr>

    <th>No</th>
    <th>Donatur</th>
    <th>Jenis</th>
    <th>Nominal</th>
    <th>Tanggal</th>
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
    <td><?= $row['donor_name']; ?></td>
    <td><?= $row['donation_type']; ?></td>
    <td>Rp <?= number_format($row['amount']); ?></td>
    <td><?= $row['donation_date']; ?></td>

    <td>
        <a href="edit.php?id=<?= $row['id']; ?>"
            class="btn btn-warning btn-sm">

            Edit

        </a>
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

    $donation->delete($_GET['delete']);

    header("Location:index.php");
}

?>

</div>

</body>
</html>