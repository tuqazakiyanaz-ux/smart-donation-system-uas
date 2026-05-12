<?php

require_once '../../config/Database.php';
require_once '../../models/Recipient.php';

$db = (new Database())->getConnection();

$recipient = new Recipient($db);

$id = $_GET['id'];

$data = $recipient->getById($id);

$row = $data->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Penerima</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

<h2>Edit Data Penerima</h2>

<hr>

<form method="POST">

<div class="mb-3">

<label>NIK</label>

<input type="text"
       name="nik"
       class="form-control"
       value="<?= $row['nik']; ?>">

</div>

<div class="mb-3">

<label>Nama</label>

<input type="text"
       name="name"
       class="form-control"
       value="<?= $row['name']; ?>">

</div>

<div class="mb-3">

<label>Alamat</label>

<input type="text"
       name="address"
       class="form-control"
       value="<?= $row['address']; ?>">

</div>

<div class="mb-3">

<label>Telepon</label>

<input type="text"
       name="phone"
       class="form-control"
       value="<?= $row['phone']; ?>">

</div>

<div class="mb-3">

<label>Status</label>

<select name="status"
        class="form-control">

<option <?= ($row['status']=='Layak') ? 'selected' : ''; ?>>

Layak

</option>

<option <?= ($row['status']=='Tidak Layak') ? 'selected' : ''; ?>>

Tidak Layak

</option>

</select>

</div>

<button class="btn btn-primary"
        name="update">

Update

</button>

<a href="index.php"
   class="btn btn-secondary">

Kembali

</a>

</form>

<?php

if(isset($_POST['update'])) {

    $recipient->update(
        $id,
        $_POST['nik'],
        $_POST['name'],
        $_POST['address'],
        $_POST['phone'],
        $_POST['status']
    );

    header("Location:index.php");
}

?>

</div>

</body>
</html>