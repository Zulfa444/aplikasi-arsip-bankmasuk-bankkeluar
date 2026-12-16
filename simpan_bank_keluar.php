<?php
if (!isset($_SESSION['roleUser']) || $_SESSION['roleUser'] != 'admin') {
    echo '<meta content="0; url=dashboard.php?pesan=Akses ditolak, khusus Admin" http-equiv="refresh">';
    exit;
}

$namaBk    = $_POST['nama_bk'];
$namaBank  = $_POST['nama_bank'];
$bulan     = $_POST['bulan'];
$nomorUrut = $_POST['nomor_urut'];
$tahun     = $_POST['tahun'];
$idAdmin   = $_SESSION['idUser'];

$sqlInsertBankKeluar = "
    INSERT INTO bank_keluar (
        nama_bk,
        nama_bank,
        bulan,
        nomor_urut,
        tahun,
        id_admin
    ) VALUES (
        '$namaBk',
        '$namaBank',
        '$bulan',
        '$nomorUrut',
        '$tahun',
        '$idAdmin'
    )
";

if (mysqli_query($koneksi, $sqlInsertBankKeluar)) {
    echo '
        <meta 
            content="0; url=dashboard.php?menu=tampil_bank_keluar&pesan=Berhasil menyimpan data" 
            http-equiv="refresh"
        >
    ';
} else {
    // Jika gagal, tampilkan pesan error asli dari MySQL untuk memudahkan pengecekan
    echo '<div class="alert alert-danger">Gagal menyimpan bank keluar: ' . mysqli_error($koneksi) . '</div>';
}
?>