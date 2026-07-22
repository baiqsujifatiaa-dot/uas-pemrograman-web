<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

$query = "SELECT * FROM tabel_tugas ORDER BY id_tugas DESC";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Tugas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .table-custom-header { background-color: #1d3557 !important; color: white !important; text-align: center; }
        .status-pink { background-color: #ffccd5 !important; color: #c9184a !important; font-weight: bold; padding: 5px 10px; border-radius: 5px; display: inline-block; }
        .ket-selesai { background-color: #0077b6 !important; color: white !important; font-weight: bold; padding: 5px 10px; border-radius: 5px; display: inline-block; }
        .ket-belum { background-color: #e9ecef; color: #495057; padding: 5px 10px; border-radius: 5px; display: inline-block; }
        .btn-baby-blue { background-color: #a8dadc !important; color: #1d3557 !important; border: none; font-weight: 500; }
        .btn-baby-blue:hover { background-color: #90c2c4 !important; }
        .btn-navy { background-color: #1d3557 !important; color: white !important; border: none; }
        .btn-navy:hover { background-color: #112237 !important; }
    </style>
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Halo, 👋 <strong><?= htmlspecialchars($_SESSION['username']); ?></strong></h4>
        <a href="logout.php" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin keluar?')">Logout</a>
    </div>
    <div class="card shadow">
        <div class="card-header text-white" style="background-color: #1d3557;">
            <h3 class="card-title mb-0">Daftar Tugas Mandiri</h3>
        </div>
        <div class="card-body">
            <a href="tambah.php" class="btn btn-baby-blue mb-3">+ Tambah Tugas Baru</a>
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr class="table-custom-header">
                            <th width="5%">No</th>
                            <th>Nama Tugas</th>
                            <th>Semester</th>
                            <th>Mata Kuliah</th>
                            <th>Tanggal Mulai</th>
                            <th>Deadline</th>
                            <th>Status Tugas</th>
                            <th>Keterangan</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) { 
                                $isSelesai = (strcasecmp(trim($row['keterangan']), 'selesai') == 0);
                        ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td><?= htmlspecialchars($row['nama_tugas']); ?></td>
                                <td class="text-center"><?= htmlspecialchars($row['semester']); ?></td>
                                <td><?= htmlspecialchars($row['mata_kuliah']); ?></td>
                                <td class="text-center"><?= date('d-m-Y', strtotime($row['tanggal_mulai'])); ?></td>
                                <td class="text-center"><?= date('d-m-Y', strtotime($row['deadline'])); ?></td>
                                <td class="text-center"><span class="status-pink"><?= htmlspecialchars($row['status']); ?></span></td>
                                <td class="text-center">
                                    <span class="<?= $isSelesai ? 'ket-selesai' : 'ket-belum'; ?>">
                                        <?= htmlspecialchars($row['keterangan']); ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="edit.php?id=<?= $row['id_tugas']; ?>" class="btn btn-sm btn-baby-blue">Edit</a>
                                    <a href="hapus.php?id=<?= $row['id_tugas']; ?>" class="btn btn-sm btn-navy" onclick="return confirm('Yakin menghapus data?')">Hapus</a>
                                </td>
                            </tr>
                        <?php 
                            } 
                        } else { 
                            echo '<tr><td colspan="9" class="text-center text-muted">Belum ada data tugas.</td></tr>';
                        } 
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>