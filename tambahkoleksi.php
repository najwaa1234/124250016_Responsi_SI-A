<?php
include 'koneksi.php';

if(isset($_POST['tambah'])) {
    header("Location:login.php");
        exit();
}

if(isset($_POST['tambah'])) {
    $kode_buku = $_POST['kode_buku'];
    $judul_buku = $_POST['judul_buku'];
    $penulis = $_POST['penulis'];
    $kategori = $_POST['kategori'];
}

mysqli_query($koneksi, "INSERT INTO buku (kode_buku, judul_buku, penulis, kategori) VALUES ('$kode_buku', '$judul_buku', '$penulis', '$kategori')");

