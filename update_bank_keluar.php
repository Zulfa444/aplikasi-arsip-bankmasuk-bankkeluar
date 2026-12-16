<?php

include('koneksi.php');
if (!isset($_SESSION['roleUser']) || $_SESSION['roleUser'] != 'admin') {
    echo '<meta content="0; url=dashboard.php?pesan=Akses ditolak, khusus Admin" http-equiv="refresh">';
    exit;
}


$id_bk = $_GET['id_bk'];

$namaBk    = $_POST['nama_bk'];
$namaBank  = $_POST['nama_bank'];
$bulan     = $_POST['bulan'];
$nomorUrut = $_POST['nomor_urut'];
$tahun     = $_POST['tahun'];
$idAdmin   = $_SESSION['idUser']; 

$queryUpdateBankKeluar = "UPDATE bank_keluar SET 
    nama_bk='$namaBk',
    nama_bank='$namaBank',
    bulan='$bulan',
    nomor_urut='$nomorUrut',
    tahun='$tahun',
    id_admin='$idAdmin'
    WHERE id_bk='$id_bk'";

mysqli_query($koneksi, $queryUpdateBankKeluar);

echo '<meta content="0; url=dashboard.php?menu=tampil_bank_keluar" http-equiv="refresh">';

?>