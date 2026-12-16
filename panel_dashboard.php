<?php
if (!isset($_SESSION['roleUser'])) {
    echo '<meta content="0; url=index.php?pesan=Tidak boleh mengakses tanpa login" http-equiv="refresh">';
    exit;
}

// Hitung total data Bank Masuk
$qCountBM = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM bank_masuk");
$totalBM  = ($qCountBM) ? mysqli_fetch_assoc($qCountBM)['total'] : 0;

// Hitung total data Bank Keluar
$qCountBK = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM bank_keluar");
$totalBK  = ($qCountBK) ? mysqli_fetch_assoc($qCountBK)['total'] : 0;
?>


<div class="row g-3 mb-4">
    <!-- Kartu Ringkasan Bank Masuk -->
    <div class="col-md-6">
        <div class="card border-primary h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted text-uppercase mb-1">Total Arsip Bank Masuk</h6>
                    <h2 class="fw-bold mb-0 text-primary"><?php echo $totalBM; ?></h2>
                </div>
                <i class="bi bi-cash-coin fs-1 text-primary opacity-50"></i>
            </div>
            <div class="card-footer bg-transparent border-top-0">
                <?php if ($_SESSION['roleUser'] == 'admin'): ?>
                    <a href="dashboard.php?menu=tampil_bank_masuk" class="small text-decoration-none">Kelola Bank Masuk &rarr;</a>
                <?php else: ?>
                    <a href="dashboard.php?menu=laporan_bank_masuk" class="small text-decoration-none">Lihat Laporan Bank Masuk &rarr;</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Kartu Ringkasan Bank Keluar -->
    <div class="col-md-6">
        <div class="card border-danger h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted text-uppercase mb-1">Total Arsip Bank Keluar</h6>
                    <h2 class="fw-bold mb-0 text-danger"><?php echo $totalBK; ?></h2>
                </div>
                <i class="bi bi-receipt-cutoff fs-1 text-danger opacity-50"></i>
            </div>
            <div class="card-footer bg-transparent border-top-0">
                <?php if ($_SESSION['roleUser'] == 'admin'): ?>
                    <a href="dashboard.php?menu=tampil_bank_keluar" class="small text-decoration-none text-danger">Kelola Bank Keluar &rarr;</a>
                <?php else: ?>
                    <a href="dashboard.php?menu=laporan_bank_keluar" class="small text-decoration-none text-danger">Lihat Laporan Bank Keluar &rarr;</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>