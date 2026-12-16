<?php

include('koneksi.php');
if(!isset($_SESSION['roleUser'])) {
    echo  '<meta content="0; url=index.php?pesan=Tidak boleh mengakses tanpa login" http-equiv="refresh">';
exit;
}

    $idBk=$_GET['id_bk'];
    $sqlHapusBankKeluar="DELETE FROM bank_keluar WHERE id_bk='$idBk'";
    mysqli_query($koneksi,$sqlHapusBankKeluar);

    echo   '<meta content="0; url=dashboard.php?menu=tampil_bank_keluar" http-equiv="refresh">';
    ?>