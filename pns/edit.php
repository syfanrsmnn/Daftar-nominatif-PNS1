<?php
include 'koneksi.php';
$data = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM pns WHERE id='$_GET[id]'"));
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Data PNS</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">


<h3>Edit Data PNS</h3>
<form method="post">
<input type="text" name="nip" value="<?= $data['nip']; ?>" class="form-control mb-2">
<input type="text" name="nama" value="<?= $data['nama']; ?>" class="form-control mb-2">
<input type="text" name="pangkat" value="<?= $data['pangkat']; ?>" class="form-control mb-2">
<input type="text" name="golongan" value="<?= $data['golongan']; ?>" class="form-control mb-2">
<input type="text" name="jabatan" value="<?= $data['jabatan']; ?>" class="form-control mb-2">
<input type="text" name="unit_kerja" value="<?= $data['unit_kerja']; ?>" class="form-control mb-2">
<input type="text" name="keterangan" value="<?= $data['keterangan']; ?>" class="form-control mb-2">
<button name="update" class="btn btn-success">Update</button>
<a href="index.php" class="btn btn-secondary">Kembali</a>
</form>


<?php
if (isset($_POST['update'])) {
mysqli_query($conn, "UPDATE pns SET
nip='$_POST[nip]',
nama='$_POST[nama]',
pangkat='$_POST[pangkat]',
golongan='$_POST[golongan]',
jabatan='$_POST[jabatan]',
unit_kerja='$_POST[unit_kerja]',
keterangan='$_POST[keterangan]'
WHERE id='$_GET[id]'"
);
echo "<script>location='index.php';</script>";
}
?>
</body>
</html>