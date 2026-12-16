<?php

/* 1. mulai SESSION */
      session_start();

/* 2. Sertakan file koneksi.php dengan fungsi include() */
      include('koneksi.php');


      $username    = $_POST['username'];
      $password = $_POST['password'];

      $sqlCariUser="SELECT * FROM users WHERE username='$username' AND password='$password'";

/* 5. Jalankan perintah query */

      $hasilSqlCariUser=mysqli_query($koneksi,$sqlCariUser);


if(mysqli_num_rows($hasilSqlCariUser)==1) {

    /* a. Ambil data user simpan dalam variabel  $dataUser */

    $dataUser = mysqli_fetch_array($hasilSqlCariUser,MYSQLI_ASSOC);

    /* b. Simpan ke data user ke variabel $_SESSION */

    $_SESSION['idUser']      = $dataUser['id_user'];
    $_SESSION['roleUser']    = $dataUser['role'];
    $_SESSION['petugasLogin']= $dataUser['nama'];


    echo '<meta content="0; url=dashboard.php" http-equiv="refresh">';

} else {


        echo '<meta content="0; url=index.php?pesan=Gagal Login, Periksa Username dan 
        Password" http-equiv="refresh">';

    }
?>