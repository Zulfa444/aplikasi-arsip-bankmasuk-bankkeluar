<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['roleUser'])) {
    echo '<meta content="0; url=index.php?pesan=Tidak boleh mengakses tanpa login" http-equiv="refresh">';
    exit;
}

// Tangkap jenis laporan dari URL (?jenis=masuk atau ?jenis=keluar)
$jenis = $_GET['jenis'] ?? 'masuk';

if ($jenis == 'keluar') {
    $judulLaporan = "Laporan Bank Keluar";
    $labelId      = "ID Bank Keluar";
    $labelNama    = "Nama (BK)";
    $kolomId      = "id_bk";
    $kolomNama    = "nama_bk";
    $tabel        = "bank_keluar";
    $labelTotal   = "Total Data Bank Keluar";
} else {
    $judulLaporan = "Laporan Bank Masuk";
    $labelId      = "ID Bank Masuk";
    $labelNama    = "Nama (BM)";
    $kolomId      = "id_bm";
    $kolomNama    = "nama_bm";
    $tabel        = "bank_masuk";
    $labelTotal   = "Total Data Bank Masuk";
}

$sql = mysqli_query($koneksi, "SELECT 
    $tabel.$kolomId AS id_arsip,
    $tabel.$kolomNama AS nama_arsip,
    $tabel.nama_bank,
    $tabel.bulan,
    $tabel.nomor_urut,
    $tabel.tahun,
    users.nama AS nama_admin
FROM $tabel
LEFT JOIN users ON users.id_user = $tabel.id_admin
ORDER BY $tabel.$kolomId ASC");
?>

<!DOCTYPE html>
<html>

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Laporan Arsip Bank - <?php echo $judulLaporan; ?></title>
</head>

<body onload="window.print()" onafterprint="history.back()" style="font-family: sans-serif; padding: 20px;">
    <h4 class="text-center mb-4"><?php echo $judulLaporan; ?></h4>

    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th style="text-align: center;"><?php echo $labelId; ?></th>
                <th style="text-align: center;"><?php echo $labelNama; ?></th>
                <th style="text-align: center;">Nama Bank</th>
                <th style="text-align: center;">Bulan</th>
                <th style="text-align: center;">Nomor Urut</th>
                <th style="text-align: center;">Tahun</th>
                <th style="text-align: center;">Petugas</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $total_data = 0;
            $row = ($sql) ? mysqli_num_rows($sql) : 0;

            if ($row > 0) {
                while ($data = mysqli_fetch_array($sql, MYSQLI_ASSOC)) {
                    $total_data++;
                    echo '<tr>
                        <td>' . $data['id_arsip'] . '</td>
                        <td>' . $data['nama_arsip'] . '</td>
                        <td>' . $data['nama_bank'] . '</td>
                        <td>' . $data['bulan'] . '</td>
                        <td>' . $data['nomor_urut'] . '</td>
                        <td>' . $data['tahun'] . '</td>
                        <td>' . ($data['nama_admin'] ?? '-') . '</td>
                    </tr>';
                }
            } else {
                echo "<tr><td colspan='7' class='text-center'>Data tidak ada</td></tr>";
            }
            ?>
            <tr>
                <th colspan="7" style="text-align:right; padding-right:1.5cm;">
                    <?php echo $labelTotal; ?>: <?php echo $total_data; ?> Arsip
                </th>
            </tr>
        </tbody>
    </table>
</body>

</html>