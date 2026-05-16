<!--clinic/app/views/register_patient.php-->
<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!defined('APP_ROOT')) {
    require_once '../../config/config.php';
}
require_once APP_ROOT . '/config/config.php';
require_once APP_ROOT . '/config/Database.php';
require_once APP_ROOT . '/views/partials/header.php';
?>
<div class="container mt-5">
    <h1 class = 'text-center'>Register New Patient</h1>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="post" action="<?php echo BASE_URL; ?>/index.php?controller=Doctor&action=registerPatient" class="needs-validation" novalidate>
        <div class="form-group">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" class="form-control" required>
            <div class="invalid-feedback">Please enter the patient's name.</div>
        </div>

        <div class="form-group">
            <label for="mobile">Mobile:</label>
            <input type="text" id="mobile" name="mobile" class="form-control" required>
            <div class="invalid-feedback">Please enter the patient's mobile number.</div>
        </div>

        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" class="form-control">
            <div class="invalid-feedback">Please enter a valid email address.</div>
        </div>

        <div class="form-group">
            <label for="address">Address:</label>
            <textarea id="address" name="address" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Register</button>
    </form>
</div>

<script>
    (function () {
        'use strict';
        window.addEventListener('load', function () {
            var forms = document.getElementsByClassName('needs-validation');
            Array.prototype.filter.call(forms, function (form) {
                form.addEventListener('submit', function (event) {
                    if (form.checkValidity() === false) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        }, false);
    })();
</script>

<?php require_once APP_ROOT . '/views/partials/footer.php'; ?>
