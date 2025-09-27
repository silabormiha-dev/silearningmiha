<?= $this->extend('layout/template_ujian') ?>

<?= $this->section('content') ?>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary"><?= esc($jadwal['nama_ujian']) ?></h6>
        <div class="d-flex align-items-center">
            <span id="save-indicator" class="text-muted mr-3" style="display: none;"><i class="fas fa-check"></i> Disimpan</span>
            <i class="fas fa-clock mr-2"></i>
            <h6 class="m-0 font-weight-bold text-danger" id="timer">00:00:00</h6>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-8">
                <h5 id="nomor-soal">Soal #1</h5>
                <div id="area-soal">
                    </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <button id="prev-btn" class="btn btn-secondary"> <i class="fas fa-arrow-left"></i> Sebelumnya</button>
                    <button id="next-btn" class="btn btn-primary">Selanjutnya <i class="fas fa-arrow-right"></i></button>
                    <button id="selesai-btn" class="btn btn-success" style="display: none;">Selesaikan Ujian</button>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">Navigasi Soal</div>
                    <div class="card-body" id="navigasi-soal" style="max-height: 400px; overflow-y: auto;">
                        </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>


<?= $this->section('pageScripts') ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    
    // Ambil data dari PHP
    const soalUjian = <?= json_encode($soal_ujian) ?>;
    const jawabanTersimpan = <?= json_encode($jawaban_tersimpan) ?>;
    const durasiMenit = <?= $jadwal['durasi_menit'] ?>;
    let soalSekarang = 0;
    let jawabanSiswa = jawabanTersimpan;

    const nomorSoalEl = document.getElementById('nomor-soal');
    const areaSoalEl = document.getElementById('area-soal');
    const navigasiSoalEl = document.getElementById('navigasi-soal');
    const saveIndicatorEl = document.getElementById('save-indicator');
    const prevBtn = document.getElementById('prev-btn');
    const nextBtn = document.getElementById('next-btn');
    const selesaiBtn = document.getElementById('selesai-btn');
    const csrfToken = "<?= csrf_hash() ?>";

    // Fungsi untuk menyimpan jawaban via AJAX
    async function simpanJawaban(id_soal, jawaban) {
        jawabanSiswa[id_soal] = jawaban;
        updateNavigasi();
        saveIndicatorEl.style.display = 'inline';

        try {
            const response = await fetch('<?= site_url('ujian/simpanjawaban') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    id_bank_soal: id_soal,
                    jawaban: jawaban
                })
            });
            const result = await response.json();
            if (result.status === 'success') {
                setTimeout(() => { saveIndicatorEl.style.display = 'none'; }, 1000);
            }
        } catch (error) {
            console.error('Gagal menyimpan jawaban:', error);
            saveIndicatorEl.innerText = 'Gagal';
        }
    }

    // Fungsi untuk menampilkan soal
    function tampilkanSoal(index) {
        soalSekarang = index;
        const soal = soalUjian[index];
        nomorSoalEl.innerText = `Soal #${index + 1}`;
        
        let htmlSoal = `<div class="soal-konten">${soal.soal}</div><hr>`;
        if (soal.jenis_soal === 'pilihan_ganda') {
            htmlSoal += '<div class="opsi-jawaban">';
            const opsi = ['A', 'B', 'C', 'D', 'E'];
            opsi.forEach(o => {
                const opsiKey = `opsi_${o.toLowerCase()}`;
                if (soal[opsiKey]) {
                    const isChecked = (jawabanSiswa[soal.id] === o) ? 'checked' : '';
                    htmlSoal += `
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="jawaban_${soal.id}" id="opsi${o}" value="${o}" ${isChecked}>
                            <label class="form-check-label" for="opsi${o}"><strong>${o}.</strong> ${soal[opsiKey]}</label>
                        </div>`;
                }
            });
            htmlSoal += '</div>';
        } else {
            const jawabanEsai = jawabanSiswa[soal.id] || '';
            htmlSoal += `<textarea class="form-control" rows="5" placeholder="Tulis jawaban Anda di sini...">${jawabanEsai}</textarea>`;
        }
        areaSoalEl.innerHTML = htmlSoal;

        // Tambah event listener ke input jawaban
        areaSoalEl.querySelectorAll('input[type="radio"], textarea').forEach(input => {
            input.addEventListener('change', () => simpanJawaban(soal.id, input.value));
        });

        // Update status tombol navigasi
        updateNavigasi();
        prevBtn.disabled = index === 0;
        nextBtn.disabled = index === soalUjian.length - 1;
        selesaiBtn.style.display = (index === soalUjian.length - 1) ? 'inline-block' : 'none';
    }

    // Fungsi untuk memperbarui tampilan navigasi soal (sudah dijawab atau belum)
    function updateNavigasi() {
        document.querySelectorAll('#navigasi-soal button').forEach((btn, idx) => {
            btn.classList.remove('btn-primary', 'btn-outline-primary', 'active');
            if (jawabanSiswa[soalUjian[idx].id]) {
                btn.classList.add('btn-primary'); // Sudah dijawab
            } else {
                btn.classList.add('btn-outline-primary'); // Belum dijawab
            }
            if (idx === soalSekarang) {
                btn.classList.add('active'); // Soal yang sedang aktif
            }
        });
    }

    // Fungsi untuk membuat tombol navigasi soal
    function buatNavigasi() {
        soalUjian.forEach((soal, index) => {
            const btn = document.createElement('button');
            btn.className = 'btn m-1';
            btn.innerText = index + 1;
            btn.onclick = () => tampilkanSoal(index);
            navigasiSoalEl.appendChild(btn);
        });
        updateNavigasi();
    }

    // Event Listener untuk tombol
    prevBtn.addEventListener('click', () => {
        if (soalSekarang > 0) tampilkanSoal(soalSekarang - 1);
    });
    nextBtn.addEventListener('click', () => {
        if (soalSekarang < soalUjian.length - 1) tampilkanSoal(soalSekarang + 1);
    });
    selesaiBtn.addEventListener('click', () => {
        Swal.fire({
            title: 'Selesaikan Ujian?',
            text: "Anda yakin ingin menyelesaikan dan mengirim semua jawaban Anda?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Selesaikan!',
            cancelButtonText: 'Batal'
        }).then(async (result) => {
            if (result.isConfirmed) {
                // Tampilkan loading
                Swal.fire({
                    title: 'Mengirim jawaban...',
                    didOpen: () => {
                        Swal.showLoading()
                    }
                });

                // Kirim request ke server
                try {
                    const response = await fetch('<?= site_url('ujian/selesai') ?>', {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken
                        }
                    });
                    const result = await response.json();
                    if (result.status === 'success') {
                        window.location.href = result.redirect_url;
                    }
                } catch (error) {
                    Swal.fire('Error!', 'Gagal menyelesaikan ujian.', 'error');
                }
            }
        });
    });

    // Timer
    const timerEl = document.getElementById('timer');
    let waktuSelesai = new Date().getTime() + durasiMenit * 60 * 1000;
    
    const x = setInterval(function() {
        let now = new Date().getTime();
        let distance = waktuSelesai - now;
        
        let hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        let seconds = Math.floor((distance % (1000 * 60)) / 1000);
        
        timerEl.innerHTML = ('0' + hours).slice(-2) + ":" + ('0' + minutes).slice(-2) + ":" + ('0' + seconds).slice(-2);
        
        if (distance < 0) {
            clearInterval(x);
            timerEl.innerHTML = "WAKTU HABIS";
            alert('Waktu Habis! Ujian akan diselesaikan secara otomatis.');
            window.location.href = '<?= site_url('/ujian') ?>';
        }
    }, 1000);

    // Inisialisasi
    tampilkanSoal(0);
    buatNavigasi();
});
</script>
<?= $this->endSection() ?>