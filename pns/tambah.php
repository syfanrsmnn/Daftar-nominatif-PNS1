<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Tambah Data PNS</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">


<h3>Tambah Data PNS</h3>
<form method="post">
<input type="text" name="nip" class="form-control mb-2" placeholder="NIP" required>
<input type="text" name="nama" class="form-control mb-2" placeholder="Nama" required>
<input type="text" name="pangkat" class="form-control mb-2" placeholder="Pangkat">
<input type="text" name="golongan" class="form-control mb-2" placeholder="Golongan">
<input type="text" name="jabatan" class="form-control mb-2" placeholder="Jabatan">
<input type="text" name="unit_kerja" class="form-control mb-2" placeholder="Unit Kerja">
<input type="text" name="keterangan" class="form-control mb-2" placeholder="Keterangan">

<button name="simpan" class="btn btn-success">Simpan</button>
<a href="index.php" class="btn btn-secondary">Kembali</a>
</form>


<?php
if (isset($_POST['simpan'])) {
mysqli_query($conn, "INSERT INTO pns VALUES('', '$_POST[nip]', '$_POST[nama]', '$_POST[pangkat]', '$_POST[golongan]', '$_POST[jabatan]', '$_POST[unit_kerja]', '$_POST[keterangan]')");
echo "<script>location='index.php';</script>";
}
?>


</body>
</html>