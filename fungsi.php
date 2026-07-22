<?php
include 'koneksi.php';

// 1. Fungsi Menampilkan Data (Read)
function query($query) {
    global $koneksi;
    $result = mysqli_query($koneksi, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

// 2. Fungsi Tambah Data (Create)
function tambah($data) {
    global $koneksi;
    $nama_tugas    = mysqli_real_escape_string($koneksi, $data['nama_tugas']);
    $semester      = mysqli_real_escape_string($koneksi, $data['semester']);
    $mata_kuliah   = mysqli_real_escape_string($koneksi, $data['mata_kuliah']);
    $tanggal_mulai = $data['tanggal_mulai'];
    $deadline      = $data['deadline'];
    $status        = $data['status'];
    $keterangan    = mysqli_real_escape_string($koneksi, $data['keterangan']);

    $query = "INSERT INTO tabel_tugas (nama_tugas, semester, mata_kuliah, tanggal_mulai, deadline, status, keterangan) 
              VALUES ('$nama_tugas', '$semester', '$mata_kuliah', '$tanggal_mulai', '$deadline', '$status', '$keterangan')";
              
    mysqli_query($koneksi, $query);
    return mysqli_affected_rows($koneksi);
}

// 3. Fungsi Ubah Data (Update)
function ubah($data, $id) {
    global $koneksi;
    $nama_tugas    = mysqli_real_escape_string($koneksi, $data['nama_tugas']);
    $semester      = mysqli_real_escape_string($koneksi, $data['semester']);
    $mata_kuliah   = mysqli_real_escape_string($koneksi, $data['mata_kuliah']);
    $tanggal_mulai = $data['tanggal_mulai'];
    $deadline      = $data['deadline'];
    $status        = $data['status'];
    $keterangan    = mysqli_real_escape_string($koneksi, $data['keterangan']);

    $query = "UPDATE tabel_tugas SET 
               nama_tugas = '$nama_tugas', 
               semester = '$semester', 
               mata_kuliah = '$mata_kuliah', 
               tanggal_mulai = '$tanggal_mulai', 
               deadline = '$deadline', 
               status = '$status', 
               keterangan = '$keterangan' 
               WHERE id_tugas = '$id'";

    mysqli_query($koneksi, $query);
    return mysqli_affected_rows($koneksi);
}

// 4. Fungsi Hapus Data (Delete)
function hapus($id) {
    global $koneksi;
    mysqli_query($koneksi, "DELETE FROM tabel_tugas WHERE id_tugas = '$id'");
    return mysqli_affected_rows($koneksi);
}
?>