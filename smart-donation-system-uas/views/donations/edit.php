<?php

require_once '../../config/Database.php';
require_once '../../models/Donation.php';

$db = (new Database())->getConnection();

$donation = new Donation($db);

$id = $_GET['id'];

$data = $donation->getById($id);

$row = $data->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Donasi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

<h2>Edit Donasi</h2>

<hr>

<form method="POST">

<div class="mb-3">

<label>Nama Donatur</label>

<input type="text"
       name="donor_name"
       class="form-control"
       value="<?= $row['donor_name']; ?>">

</div>

<div class="mb-3">

<label>Jenis Donasi</label>

<input type="text"
       name="donation_type"
       class="form-control"
       value="<?= $row['donation_type']; ?>">

</div>

<div class="mb-3">

<label>Nominal</label>

<input type="number"
       name="amount"
       class="form-control"
       value="<?= $row['amount']; ?>">

</div>

<div class="mb-3">

<label>Tanggal Donasi</label>

<input type="date"
       name="donation_date"
       class="form-control"
       value="<?= $row['donation_date']; ?>">

</div>

<button class="btn btn-success"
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

    $donation->update(
        $id,
        $_POST['donor_name'],
        $_POST['donation_type'],
        $_POST['amount'],
        $_POST['donation_date']
    );

    header("Location:index.php");
}

?>

</div>

</body>
</html>