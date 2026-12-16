<?php

include('koneksi.php');
if (!isset($_SESSION['roleUser']) || $_SESSION['roleUser'] != 'admin') {
    echo '<meta content="0; url=dashboard.php?pesan=Akses ditolak, khusus Admin" http-equiv="refresh">';
    exit;
}


$idBk = $_GET['id_bk'];

$sqlDataBankKeluar = "
    SELECT * FROM bank_keluar 
    WHERE id_bk = '$idBk'
";

$runSqlDataBankKeluar = mysqli_query(
    $koneksi,
    $sqlDataBankKeluar
);

$dataBankKeluar = mysqli_fetch_array(
    $runSqlDataBankKeluar,
    MYSQLI_ASSOC
);

?>

<h3>Bank Keluar</h3>

<p class="text-muted">
    Gunakan form dibawah ini untuk merubah data bank keluar baru.
</p>

<form
    id="form"
    action="dashboard.php?menu=update_bank_keluar&id_bk=<?php echo $dataBankKeluar['id_bk']; ?>"
    method="POST"
    enctype="multipart/form-data"
>

    <div class="mb-3">

        <label class="form-label fw-bold">
            Nama (BK)
        </label>

        <input
            type="text"
            class="form-control"
            name="nama_bk"
            value="<?php echo $dataBankKeluar['nama_bk']; ?>"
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
            value="<?php echo $dataBankKeluar['nama_bank']; ?>"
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
            value="<?php echo $dataBankKeluar['bulan']; ?>"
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
                value="<?php echo $dataBankKeluar['nomor_urut']; ?>"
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
            value="<?php echo $dataBankKeluar['tahun']; ?>"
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
            Update Bank Keluar
        </button>

    </div>

</form>

<?php

include('progress.php');

?>