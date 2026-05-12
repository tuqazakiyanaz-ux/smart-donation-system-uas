<?php

require_once '../../config/Database.php';
require_once '../../models/Recipient.php';

$db = (new Database())->getConnection();

$recipient = new Recipient($db);

$data = $recipient->getAll();

?>

<!DOCTYPE html>
<html>
<head>

    <title>Data Penerima</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

    <h2>Data Penerima Bansos</h2>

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

            <div class="col-md-2">
                <input type="text" name="nik" class="form-control" placeholder="NIK">
            </div>

            <div class="col-md-2">
                <input type="text" name="name" class="form-control" placeholder="Nama">
            </div>

            <div class="col-md-3">
                <input type="text" name="address" class="form-control" placeholder="Alamat">
            </div>

            <div class="col-md-2">
                <input type="text" name="phone" class="form-control" placeholder="Telepon">
            </div>

            <div class="col-md-2">
                <select name="status" class="form-control">
                    <option>Layak</option>
                    <option>Tidak Layak</option>
                </select>
            </div>

            <div class="col-md-1">
                <button class="btn btn-primary" name="save">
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

    $recipient->create(
        $_POST['nik'],
        $_POST['name'],
        $_POST['address'],
        $_POST['phone'],
        $_POST['status']
    );

    header("Location:index.php");
}

?>

<div class="card shadow">

<div class="card-body">

<table class="table table-bordered table-striped table-hover">

    <thead>

        <tr>
            <th>No</th>
            <th>NIK</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Telepon</th>
            <th>Status</th>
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
    <td><?= $row['nik']; ?></td>
    <td><?= $row['name']; ?></td>
    <td><?= $row['address']; ?></td>
    <td><?= $row['phone']; ?></td>
    <td><?= $row['status']; ?></td>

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

</div>

</div>

<?php

if(isset($_GET['delete'])) {

    $recipient->delete($_GET['delete']);

    header("Location:index.php");
}

?>

</div>

</body>
</html>