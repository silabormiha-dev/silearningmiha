<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>

<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Siap untuk Keluar?</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">Pilih "Logout" di bawah ini jika Anda siap untuk mengakhiri sesi Anda saat ini.</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                <a class="btn btn-primary" href="<?= site_url('logout') ?>">Logout</a>
            </div>
        </div>
    </div>
</div>

<script src="<?= base_url('assets/vendor/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/vendor/jquery-easing/jquery.easing.min.js') ?>"></script>
<script src="<?= base_url('assets/js/sb-admin-2.min.js') ?>"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.tiny.cloud/1/iq9pkgydsazplu7zd5nu1u0t7q33fhvtik8xjxze9tzlxe0b/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

<script>
    $(document).ready(function() {
        
        // Inisialisasi DataTables
        if ($('#dataTable').length > 0) {
            $('#dataTable').DataTable({
                "language": { "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json" }
            });
        }
        
        // Inisialisasi TinyMCE Lengkap
        if ($('.tinymce-lengkap').length > 0) {
            tinymce.init({
                selector: 'textarea.tinymce-lengkap',
                height: 400,
                plugins: 'autolink lists link image table charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table help wordcount',
                toolbar: 'undo redo | blocks | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | image table | help',
                images_upload_url: '<?= site_url('image/upload') ?>',
                automatic_uploads: true,
            });
        }

        // Inisialisasi TinyMCE Ramping
        if ($('.tinymce-ramping').length > 0) {
            tinymce.init({
                selector: 'textarea.tinymce-ramping',
                height: 200,
                menubar: false,
                plugins: 'autolink lists link image table',
                toolbar: 'undo redo | bold italic | image table',
                images_upload_url: '<?= site_url('image/upload') ?>',
                automatic_uploads: true,
            });
        }

        // Notifikasi Sukses SweetAlert2
        <?php if (session()->getFlashdata('success')) : ?>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "<?= session()->getFlashdata('success') ?>",
                showConfirmButton: false,
                timer: 1500
            });
        <?php endif; ?>

        // Konfirmasi Hapus SweetAlert2 (menggunakan event delegation)
        $('#dataTable tbody').on('submit', '.form-delete', function(e) {
            e.preventDefault();
            var form = this;
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });

                // ### PERBAIKAN UNTUK SIDEBAR MOBILE DI SINI ###
        // Saat item submenu (seperti 'Siswa', 'Materi') atau link nav non-dropdown diklik
        $('#accordionSidebar .collapse-item, #accordionSidebar .nav-item:not(:has(.collapse)) .nav-link').on('click', function(e) {
            if ($(window).width() < 768) {
                // Hanya jalankan jika sidebar sedang terbuka
                if ($('body').hasClass('sidebar-toggled')) {
                    // Simulasikan klik pada tombol hamburger di topbar untuk menutupnya
                    $('#sidebarToggleTop').trigger('click');
                }
            }
        });

        var table = $('#dataTable').DataTable();

        $('#filter-mapel').on('change', function() {
            // Kolom 'Mata Pelajaran' adalah kolom ke-4, jadi indeksnya 3
            table.column(3).search(this.value).draw();
        });

        $('#filter-guru').on('change', function() {
            // Kolom 'Guru Pengunggah' adalah kolom ke-5, jadi indeksnya 4
            table.column(4).search(this.value).draw();
        });
    });
</script>

<?= $this->renderSection('pageScripts') ?>
</body>
</html>