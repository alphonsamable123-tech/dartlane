<!-- REQUIRED SCRIPTS -->
<!-- jQuery -->
<script src="<?= base_url('assets/panel/plugins/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/panel/plugins/jquery-form/js/jquery.form.min.js') ?>"></script><!-- Bootstrap 4 -->
<script src="<?= base_url('assets/panel/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/panel/plugins/bs-custom-file-input/bs-custom-file-input.min.js') ?>"></script><!-- InputMask -->
<script src="<?= base_url('assets/panel/plugins/moment/moment.min.js') ?>"></script>
<script src="<?= base_url('assets/panel/plugins/inputmask/min/jquery.inputmask.bundle.min.js') ?>"></script><!-- date-range-picker -->
<script src="<?= base_url('assets/panel/plugins/daterangepicker/daterangepicker.js') ?>"></script><!-- DataTables -->
<script src="<?= base_url('assets/panel/plugins/datatables/jquery.dataTables.js') ?>"></script>
<script src="<?= base_url('assets/panel/plugins/datatables-bs4/js/dataTables.bootstrap4.js') ?>"></script><!-- Select2 -->
<script src="<?= base_url('assets/panel/plugins/select2/js/select2.full.min.js') ?>"></script><!-- Bootstrap Switch -->
<script src="<?= base_url('assets/panel/plugins/bootstrap-switch/js/bootstrap-switch.min.js') ?>"></script><!-- Tower File Input -->
<script src="<?= base_url('assets/panel/plugins/tower-file-input/js/tower-file-input.min.js') ?>"></script><!-- Ckeditor 4.13.1 -->
<script src="<?= base_url('assets/panel/plugins/ckeditor/ckeditor.js') ?>"></script><!-- AdminLTE App -->
<script src="<?= base_url('assets/panel/dist/js/adminlte.min.js') ?>"></script><!-- Custom Script -->
<script src="<?= base_url('assets/panel/dist/js/panel.js') ?>"></script>



<script>
function generate_slug_title(e, to_id) {
    var title = e.value.trim();
    var slug  = title
        .toLowerCase()
        .replace(/[^a-z0-9\s-]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-')
        .replace(/^-|-$/g, '');
    document.getElementById(to_id).value = slug; // no jQuery dependency
}

// Auto-generate on page load if slug is empty
document.addEventListener('DOMContentLoaded', function () {
    var titleField = document.getElementById('solutionName');
    var slugField  = document.getElementById('solutionSlugTitle');
    if (titleField && slugField && slugField.value.trim() === '') {
        generate_slug_title(titleField, 'solutionSlugTitle');
    }
});
</script>