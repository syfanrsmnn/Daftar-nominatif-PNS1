<?php
include 'koneksi.php';
mysqli_query($conn, "DELETE FROM pns WHERE id='$_GET[id]'");
header("location:index.php");
?>