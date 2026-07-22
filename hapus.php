<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    $query = "DELETE FROM tabel_tugas WHERE id_tugas = '$id'";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: index.php");
        exit;
    }
}
header("Location: index.php");
?>