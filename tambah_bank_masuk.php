<?php

/* 1. Jika $_SESSION['roleUser'] kosong maka */
if (!isset($_SESSION['roleUser']) || $_SESSION['roleUser'] != 'admin') {
    echo '<meta content="0; url=dashboard.php?pesan=Akses ditolak, khusus Admin" http-equiv="refresh">';
    exit;
}

?>
<h3>Bank Masuk</h3>
<p class="text-muted">Gunakan form dibawah ini untuk menambah data bank masuk baru.</p>

<form id="form" action="dashboard.php?menu=simpan_bank_masuk" method="POST" enctype="multipart/form-data">

                        <div class="mb-3">
                           <label class="form-label fw-bold">Nama (BM)</label>
                           <input type="text" class="form-control" name="nama_bm" required>
                         </div>

                         <div class="mb-3">
                            <label class="form-label fw-bold">Nama Bank</label>
                            <input type="text" class="form-control" name="nama_bank" required>
                         </div>
                         <div class="mb-3">
                            <label class="form-label fw-bold">Bulan</label>
                            <input type="text" class="form-control" name="bulan" required>
                         </div>
                         <div class="mb-3">
                            <label class="form-label fw-bold">Nomor Urut</label>
                            <input type="text" class="form-control" name="nomor_urut" required>
                         </div>
                         <div class="mb-3">
                            <label class="form-label fw-bold">Tahun</label>
                            <input type="text" class="form-control" name="tahun" required>
                         </div>
                         
                         

                         <hr>

                        <div class="d-flex justify-content-end gap-2">
                          <a href="javascript:history.back()" class="btn btn-light border"> Batal</a>
                          <button type="submit" class="btn btn-primary px-4 text-white"> Simpan Bank Masuk </button>
                        </div>

                         
                     </form>
<?php
// memanggil file progress.php
include('progress.php');
?>