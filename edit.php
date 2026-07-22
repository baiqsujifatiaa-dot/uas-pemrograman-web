<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

$id = mysqli_real_escape_string($koneksi, $_GET['id']);
$query = "SELECT * FROM tabel_tugas WHERE id_tugas = '$id'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $nama_tugas    = mysqli_real_escape_string($koneksi, $_POST['nama_tugas']);
    $semester      = mysqli_real_escape_string($koneksi, $_POST['semester']);
    $mata_kuliah   = mysqli_real_escape_string($koneksi, $_POST['mata_kuliah']);
    $tanggal_mulai = $_POST['tanggal_mulai'];
    $deadline      = $_POST['deadline'];
    $status        = mysqli_real_escape_string($koneksi, $_POST['status']);
    $keterangan    = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

    $query_update = "UPDATE tabel_tugas SET 
                    nama_tugas='$nama_tugas', semester='$semester', mata_kuliah='$mata_kuliah', 
                    tanggal_mulai='$tanggal_mulai', deadline='$deadline', status='$status', keterangan='$keterangan' 
                    WHERE id_tugas='$id'";
    
    if (mysqli_query($koneksi, $query_update)) {
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Tugas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow">
        <div class="card-header text-white" style="background-color: #1d3557;">
            <h5 class="mb-0">Form Edit Tugas</h5>
        </div>
        <div class="card-body">
            <form action="" method="POST">
                <div class="mb-3"><label class="form-label">Nama Tugas</label><input type="text" name="nama_tugas" class="form-control" value="<?= htmlspecialchars($data['nama_tugas']); ?>" required></div>
                <div class="mb-3"><label class="form-label">Semester</label><input type="number" name="semester" class="form-control" value="<?= htmlspecialchars($data['semester']); ?>" required></div>
                <div class="mb-3"><label class="form-label">Mata Kuliah</label><input type="text" name="mata_kuliah" class="form-control" value="<?= htmlspecialchars($data['mata_kuliah']); ?>" required></div>
                <div class="mb-3"><label class="form-label">Tanggal Mulai</label><input type="date" name="tanggal_mulai" class="form-control" value="<?= $data['tanggal_mulai']; ?>" required></div>
                <div class="mb-3"><label class="form-label">Deadline</label><input type="date" name="deadline" class="form-control" value="<?= $data['deadline']; ?>" required></div>
                <div class="mb-3"><label class="form-label">Status Tugas</label><input type="text" name="status" class="form-control" value="<?= htmlspecialchars($data['status']); ?>" required></div>
                <div class="mb-3"><label class="form-label">Keterangan</label><input type="text" name="keterangan" class="form-control" value="<?= htmlspecialchars($data['keterangan']); ?>" required></div>
                <button type="submit" name="update" class="btn text-white" style="background-color: #1d3557;">Perbarui</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>