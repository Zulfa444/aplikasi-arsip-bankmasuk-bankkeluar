<?php

/* 1. Jalankan session */
session_start();

/* 2. Hapus semua $_SESSION */
session_destroy();

/* 3. Arahkan ke halaman index.php */
echo '<meta content="0; url=index.php?pesan=Terima kasih" http-equiv="refresh">';

?>