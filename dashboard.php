<?php
session_start();
include('koneksi.php');

if (!isset($_SESSION['roleUser'])) {
    echo '<meta http-equiv="refresh" content="0; url=index.php?pesan=Tidak boleh mengakses tanpa login">';
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Arsip</title>

    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet"/>
    <link href="bootstrap/icon/bootstrap-icons.min.css" rel="stylesheet">
    
</head>

<body>
<div class="sidebar-overlay" id="overlay"></div>

<div class="d-flex">
    <nav id="sidebar" class="d-flex flex-column min-vh-100" style="background-color: #fafbf5;">
        <div class="p-3 text-center font-weight-bold" style="color: #1d1c1c">
            <img src="img/logo.png" alt="Logo" style="width: 120px; height:auto;" class="me-2"></img>
            <br/>
            <br/>
            <h4 class="mb-0">My App</h4>
        </div>

        <ul class="nav flex-column mb-auto mt-2">
            <li class="nav-item">
                <a href="dashboard.php" class="nav-link">
                    <i class="bi bi-house-door"></i> Dashboard
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link d-flex justify-content-between" data-bs-toggle="collapse" href="#bank">
                    <span><i class="bi bi-safe"></i> Bank</span>
                    <i class="bi bi-chevron-down"></i>
                </a>
                <div class="collapse submenu shadow-inner" id="bank">
                    <a href="dashboard.php?menu=tampil_bank_masuk" class="nav-link small">
                        <i class="bi bi-cash-coin"></i> Bank Masuk
                    </a>
                    <a href="dashboard.php?menu=tampil_bank_keluar" class="nav-link small">
                        <i class="bi bi-receipt-cutoff"></i> Bank Keluar
                    </a>
                    
                </div>
            </li>

            

            <li class="nav-item">
                <a class="nav-link d-flex justify-content-between" data-bs-toggle="collapse" href="#laporan">
                    <span><i class="bi bi-file-earmark-bar-graph me-2"></i>Laporan</span>
                    <i class="bi bi-chevron-down"></i>
                </a>
                <div class="collapse submenu shadow-inner" id="laporan">
                    <a href="dashboard.php?menu=laporan_bank_masuk" class="nav-link small">
                        <i class="bi bi-file-arrow-down-fill"></i> Bank Masuk
                    </a>
                    <a href="dashboard.php?menu=laporan_bank_keluar" class="nav-link small">
                        <i class="bi bi-file-arrow-up me-2"></i>Bank Keluar
                    </a>
                    
                </div>
            </li>
        </ul>
    </nav>

    <div class="flex-grow-1">
        <nav class="navbar navbar-expand-lg">
            <div class="container-fluid">
                <button class="btn btn-dark d-md-none" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>

                <div class="ms-auto">
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle fs-5 me-2"></i>
                            <span class="d-none d-sm-inline">
                                <?php echo 'Hai, ' . $_SESSION['petugasLogin']; ?>
                            </span>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            <li>
                                <a class="dropdown-item" href="dashboard.php?menu=edit_profile">
                                    <i class="bi bi-person me-2"></i> Profile
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a href="./logout.php" class="dropdown-item btn-konfirmasi"
                                   data-confirm="Apakah anda akan logout ?" data-url="logout.php">
                                    <i class="bi bi-door-closed"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <div class="p-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <?php
                    if (isset($_GET['menu'])) {
                        $file = $_GET['menu'] . '.php';

                        if (file_exists($file)) {
                            include($file);
                        } else {
                            echo '<div class="alert alert-danger">
                                    Error 404: File <b>' . $file . '</b> tidak ditemukan.
                                  </div>';
                        }
                    } else {
                        echo '<h3>Selamat Datang</h3>
                              <p class="text-muted">
                                  Kelola data bank Anda di sini.
                              </p>';

                        if (file_exists('panel_dashboard.php')) {
                            include('panel_dashboard.php');
                        } else {
                            echo '<p class="alert alert-warning">
                                    <span class="fw-bold">panel_dashboard.php</span> tidak ditemukan!
                                  </p>';
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalUtama" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body" id="modalBodyContent"></div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Tidak</button>
                <a href="#" id="btnKonfirmasi" class="btn btn-danger">Ya</a>
            </div>
        </div>
    </div>
</div>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="html2pdf/dist/html2pdf.bundle.min.js"></script>
<script src="table2excel/dist/tableToExcel.js"></script>


</body>
</html>