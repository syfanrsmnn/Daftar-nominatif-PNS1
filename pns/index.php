<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Daftar Nominatif PNS</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">


<h3>Daftar Nominatif Pegawai Negeri Sipil</h3>
<h3>CABANG DINAS KEHUTANAN WILAYAH IX</h3>
<h3>TAHUN 2025</h3>
<a href="tambah.php" class="btn btn-primary mb-3">Tambah Data</a>


<table class="table table-bordered">
<tr>
<th>No</th>
<th>NIP</th>
<th>Nama</th>
<th>Pangkat</th>
<th>Golongan</th>
<th>Jabatan</th>
<th>Unit Kerja</th>
<th>Keterangan</th>
<th>Aksi</th>
</tr>


<?php
$no = 1;
$data = mysqli_query($conn, "SELECT * FROM pns");
while ($d = mysqli_fetch_array($data)) {
?>
<tr>
<td><?= $no++; ?></td>
<td><?= $d['nip']; ?></td>
<td><?= $d['nama']; ?></td>
<td><?= $d['pangkat']; ?></td>
<td><?= $d['golongan']; ?></td>
<td><?= $d['jabatan']; ?></td>
<td><?= $d['unit_kerja']; ?></td>
<td><?= $d['keterangan']; ?></td>
<td>
<a href="edit.php?id=<?= $d['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="hapus.php?id=<?= $d['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data?')">Hapus</a>
</td>
</tr>
<?php } ?>
</table>


</body>
</html>