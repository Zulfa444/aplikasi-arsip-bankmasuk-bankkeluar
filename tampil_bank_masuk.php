<?php

/* 1. Jika $_SESSION['roleUser'] kosong maka, */
if (!isset($_SESSION['roleUser']) || $_SESSION['roleUser'] != 'admin') {
    echo '<meta content="0; url=dashboard.php?pesan=Akses ditolak, khusus Admin" http-equiv="refresh">';
    exit;
}


?>


<div id="areaPDF">
    <h3>Bank Masuk</h3>
    <p class="text-muted">Berikut daftar bank masuk yang sudah terdaftar dalam database.</p>

    <div data-html2canvas-ignore>
      <a href="dashboard.php?menu=tambah_bank_masuk" class="btn btn-primary mt-1">Tambah Bank Masuk</a>
    </div>

<div id="tabelData">
    <div class="table-responsive mt-3">
      <table class="table">
        <thead>
          <tr>
            <th>ID Bank Masuk</th>
            <th>Nama (BM)</th>
            <th>Nama Bank</th>
            <th>Bulan</th>
            <th>Nomor Urut</th>
            <th>Tahun</th>
            <th>ID Admin</th>
            <th data-html2canvas-ignore>Aksi</th>
          </tr>
        </thead>
        <tbody>

        <?php
         $sqlBankMasuk="SELECT * FROM bank_masuk";
        

        $dataBankMasuk=mysqli_query($koneksi,$sqlBankMasuk);
        
        while($barisBankMasuk=mysqli_fetch_array($dataBankMasuk,MYSQLI_ASSOC))
        {
          $idBm = (int) $barisBankMasuk['id_bm'];
      ?>
        <tr>
          <td><?php echo $barisBankMasuk['id_bm'];?></td>
          <td><?php echo $barisBankMasuk['nama_bm'];?></td>
          <td><?php echo $barisBankMasuk['nama_bank'];?></td>
          <td><?php echo $barisBankMasuk['bulan'];?></td>
          <td><?php echo $barisBankMasuk['nomor_urut'] ?? '';?></td>
          <td><?php echo $barisBankMasuk['tahun'];?></td>
          <td><?php echo $barisBankMasuk['id_admin'];?></td>
          
          <td data-html2canvas-ignore>
  <a href="dashboard.php?menu=hapus_bank_masuk&id_bm=<?php echo $barisBankMasuk['id_bm']; ?>" 
     class="text-danger" 
     onclick="return confirm('Apakah Anda yakin ingin menghapus bank ini?')">
     <i class="bi bi-trash3"></i>
  </a>

              <a href="dashboard.php?menu=edit_bank_masuk&id_bm=<?php echo $barisBankMasuk['id_bm'];
              ?>"><i class="bi bi-pencil-square"></i></a>
            </td>
          </tr>
          <?php
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
</div>