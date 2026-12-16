<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'arsip_bank';

   $koneksi=mysqli_connect($host,$user,$password,$database);

   if(!$koneksi) {
    die('Gagal konek:'.
  mysqli_connect_error());
   }
?>