<?php

include('koneksi.php');
if (!isset($_SESSION['roleUser']) || $_SESSION['roleUser'] != 'admin') {
    echo '<meta content="0; url=dashboard.php?pesan=Akses ditolak, khusus Admin" http-equiv="refresh">';
    exit;
}


$id_bm = $_GET['id_bm'];

$namaBm    = $_POST['nama_bm'];
$namaBank  = $_POST['nama_bank'];
$bulan     = $_POST['bulan'];
$nomorUrut = $_POST['nomor_urut'];
$tahun     = $_POST['tahun'];
$idAdmin   = $_SESSION['idUser']; 

$queryUpdateBankMasuk = "UPDATE bank_masuk SET 
    nama_bm='$namaBm',
    nama_bank='$namaBank',
    bulan='$bulan',
    nomor_urut='$nomorUrut',
    tahun='$tahun',
    id_admin='$idAdmin'
    WHERE id_bm='$id_bm'";

mysqli_query($koneksi, $queryUpdateBankMasuk);

echo '<meta content="0; url=dashboard.php?menu=tampil_bank_masuk" http-equiv="refresh">';

?>