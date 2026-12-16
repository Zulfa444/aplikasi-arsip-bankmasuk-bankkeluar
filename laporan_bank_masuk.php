<?php
if (!isset($_SESSION['roleUser'])) {
    echo '<meta content="0; url=index.php?pesan=Tidak boleh mengakses tanpa login" http-equiv="refresh">';
    exit;
}
?>

<section class="content-header">
    <h1 style="text-align:center;">
        Laporan Bank Masuk
    </h1>
    
</section>

<!-- Main content -->
<section class="content">
    <div class="box-header with-border mb-3">
    <a href="print_laporan.php?jenis=masuk" title="Print" class="btn btn-success">
        <i class="bi bi-printer"></i> Print
    </a>
</div>
    
        <!-- /.box-header -->

        <div class="box-body">
            <div class="table-responsive">
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID Bank Masuk</th>
                            <th>Nama (BM)</th>
                            <th>Nama Bank</th>
                            <th>Bulan</th>
                            <th>Nomor Urut</th>
                            <th>Tahun</th>
                            <th>Petugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = mysqli_query($koneksi, "SELECT 
                            bank_masuk.id_bm,
                            bank_masuk.nama_bm,
                            bank_masuk.nama_bank,
                            bank_masuk.bulan,
                            bank_masuk.nomor_urut,
                            bank_masuk.tahun,
                            users.nama AS nama_admin
                        FROM bank_masuk
                        LEFT JOIN users ON users.id_user = bank_masuk.id_admin
                        ORDER BY bank_masuk.id_bm ASC");

                        $total_data = 0;
                        while ($data = mysqli_fetch_array($sql, MYSQLI_ASSOC)) {
                            $total_data++;
                            echo '<tr>
                                <td>' . $data['id_bm'] . '</td>
                                <td>' . $data['nama_bm'] . '</td>
                                <td>' . $data['nama_bank'] . '</td>
                                <td>' . $data['bulan'] . '</td>
                                <td>' . $data['nomor_urut'] . '</td>
                                <td>' . $data['tahun'] . '</td>
                                <td>' . ($data['nama_admin'] ?? '-') . '</td>
                            </tr>';
                        }
                        ?>
                        <tr>
                            <th colspan="7" style="text-align:right; padding-right:0.90cm;">
                                Total Data Bank Masuk: <?php echo $total_data; ?> Arsip
                            </th>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>