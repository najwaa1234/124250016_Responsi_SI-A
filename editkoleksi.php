<?php
include 'koneksi.php';
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM buku WHERE kode_buku = 'id'");
$data = mysqli_fetch_assoc($query);
if