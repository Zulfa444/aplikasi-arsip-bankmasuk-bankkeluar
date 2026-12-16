<?php

include('koneksi.php');
if(!isset($_SESSION['roleUser'])) {
    echo  '<meta content="0; url=index.php?pesan=Tidak boleh mengakses tanpa login" http-equiv="refresh">';
exit;
}

    $idBm=$_GET['id_bm'];
    $sqlHapusBankMasuk="DELETE FROM bank_masuk WHERE id_bm='$idBm'";
    mysqli_query($koneksi,$sqlHapusBankMasuk);

    echo   '<meta content="0; url=dashboard.php?menu=tampil_bank_masuk" http-equiv="refresh">';
    ?>