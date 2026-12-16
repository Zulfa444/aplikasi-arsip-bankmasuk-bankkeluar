<?php

include('koneksi.php');
if (!isset($_SESSION['roleUser']) || $_SESSION['roleUser'] != 'admin') {
    echo '<meta content="0; url=dashboard.php?pesan=Akses ditolak, khusus Admin" http-equiv="refresh">';
    exit;
}


$idBm = $_GET['id_bm'];

$sqlDataBankMasuk = "
    SELECT * FROM bank_masuk 
    WHERE id_bm = '$idBm'
";

$runSqlDataBankMasuk = mysqli_query(
    $koneksi,
    $sqlDataBankMasuk
);

$dataBankMasuk = mysqli_fetch_array(
    $runSqlDataBankMasuk,
    MYSQLI_ASSOC
);

?>

<h3>Bank Masuk</h3>

<p class="text-muted">
    Gunakan form dibawah ini untuk merubah data bank masuk baru.
</p>

<form
    id="form"
    action="dashboard.php?menu=update_bank_masuk&id_bm=<?php echo $dataBankMasuk['id_bm']; ?>"
    method="POST"
    enctype="multipart/form-data"
>

    <div class="mb-3">

        <label class="form-label fw-bold">
            Nama (BM)
        </label>

        <input
            type="text"
            class="form-control"
            name="nama_bm"
            value="<?php echo $dataBankMasuk['nama_bm']; ?>"
            required
        >

    </div>

    <div class="mb-3">

        <label class="form-label fw-bold">
            Nama Bank
        </label>

        <input
            type="text"
            class="form-control"
            name="nama_bank"
            value="<?php echo $dataBankMasuk['nama_bank']; ?>"
            required
        >

    </div>

    <div class="mb-3">

        <label class="form-label fw-bold">
            Bulan
        </label>

        <input
            type="text"
            class="form-control"
            name="bulan"
            value="<?php echo $dataBankMasuk['bulan']; ?>"
            required
        >

    </div>

        <div class="col-md-6 mb-3">

            <label class="form-label fw-bold">
                Nomor Urut
            </label>

            <input
                type="text"
                class="form-control"
                name="nomor_urut"
                value="<?php echo $dataBankMasuk['nomor_urut']; ?>"
                required
            >

        </div>


    <div class="mb-3">

        <label class="form-label fw-bold">
            Tahun
        </label>

        <input
            type="text"
            class="form-control"
            name="tahun"
            value="<?php echo $dataBankMasuk['tahun']; ?>"
            required
        >

    </div>

        

    <hr>

    <div class="d-flex justify-content-end gap-2">

        <a
            href="javascript:history.back()"
            class="btn btn-light border"
        >
            Batal
        </a>

        <button
            type="submit"
            class="btn btn-primary px-4 text-white"
        >
            Update Bank Masuk
        </button>

    </div>

</form>

<?php

include('progress.php');

?>