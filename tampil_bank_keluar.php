<?php

/* 1. Jika $_SESSION['roleUser'] kosong maka, */
if (!isset($_SESSION['roleUser']) || $_SESSION['roleUser'] != 'admin') {
    echo '<meta content="0; url=dashboard.php?pesan=Akses ditolak, khusus Admin" http-equiv="refresh">';
    exit;
}


?>
<div id="areaPDF">
    <h3>Bank Keluar</h3>
    <p class="text-muted">Berikut daftar bank keluar yang sudah terdaftar dalam database.</P>

    <div data-html2canvas-ignore>
      <a href="dashboard.php?menu=tambah_bank_keluar" class="btn btn-primary mt-1">Tambah Bank Keluar</a>
    </div>

<div id="tabelData">
    <div class="table-responsive mt-3">
      <table class="table">
        <thead>
          <tr>
            <th>ID Bank Keluar</th>
            <th>Nama (BK)</th>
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
         $sqlBankKeluar="SELECT * FROM bank_keluar";
        

        $dataBankKeluar=mysqli_query($koneksi,$sqlBankKeluar);
        
        while($barisBankKeluar=mysqli_fetch_array($dataBankKeluar,MYSQLI_ASSOC))
        {
          $idBk = (int) $barisBankKeluar['id_bk'];
      ?>
        <tr>
          <td><?php echo $barisBankKeluar['id_bk'];?></td>
          <td><?php echo $barisBankKeluar['nama_bk'];?></td>
          <td><?php echo $barisBankKeluar['nama_bank'];?></td>
          <td><?php echo $barisBankKeluar['bulan'];?></td>
          <td><?php echo $barisBankKeluar['nomor_urut'] ?? '';?></td>
          <td><?php echo $barisBankKeluar['tahun'];?></td>
          <td><?php echo $barisBankKeluar['id_admin'];?></td>
          
          <td data-html2canvas-ignore>
  <a href="dashboard.php?menu=hapus_bank_keluar&id_bk=<?php echo $barisBankKeluar['id_bk']; ?>" 
     class="text-danger" 
     onclick="return confirm('Apakah Anda yakin ingin menghapus bank ini?')">
     <i class="bi bi-trash3"></i>
  </a>


              <a href="dashboard.php?menu=edit_bank_keluar&id_bk=<?php echo $barisBankKeluar['id_bk'];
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