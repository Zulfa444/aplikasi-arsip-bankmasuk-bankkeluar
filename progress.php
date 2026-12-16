<!-- Overlay Loading Simpan Data -->
<div id="simpanOverlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(255, 255, 255, 0.9); z-index: 9999; justify-content: center; align-items: center;">
    <div style="width: 300px; text-align: center;">
        <h5 class="mb-3 fw-bold text-success"><i class="bi bi-cloud-upload"></i> Menyimpan Data...</h5>
        <div class="progress" style="height: 20px;">
            <div id="pbSimpan" class="progress-bar progress-bar-striped progress-bar-animated bg-success" 
                 role="progressbar" style="width: 0%;">0%</div>
        </div>
        <p id="pesanSimpan" class="mt-2 small text-muted">Memvalidasi data...</p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            var overlay = document.getElementById('simpanOverlay');
            var pb = document.getElementById('pbSimpan');
            var pesan = document.getElementById('pesanSimpan');
            var tombolSubmit = form.querySelector('[type="submit"]');

            overlay.style.display = 'flex';

            var persen = 0;
            var interval = setInterval(function() {
                persen += 20;
                pb.style.width = persen + '%';
                pb.innerText = persen + '%';

                if (persen === 40) {
                    pesan.innerText = 'Menghubungkan ke database...';
                } else if (persen === 80) {
                    pesan.innerText = 'Menyimpan arsip...';
                } else if (persen >= 100) {
                    pesan.innerText = 'Selesai!';
                    clearInterval(interval);

                    if (tombolSubmit && tombolSubmit.name) {
                        var hiddenInput = document.createElement('input');
                        hiddenInput.type = 'hidden';
                        hiddenInput.name = tombolSubmit.name;
                        hiddenInput.value = tombolSubmit.value || '1';
                        form.appendChild(hiddenInput);
                    }

                    form.submit();
                }
            }, 150);
        });
    }
});
</script>