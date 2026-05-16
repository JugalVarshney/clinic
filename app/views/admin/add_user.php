<!-- clinic/app/views/admin/add_user.php -->
<?php
if (!defined('APP_ROOT')) {
    require_once '../../config/config.php';
}
require_once APP_ROOT . '/views/partials/header.php';
?>

<div class="container mt-5">
    <h1 class="text-center">Add User</h1>

    <form action="index.php?controller=Admin&action=addUser" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="form-group">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" class="form-control" required>
            <div class="invalid-feedback">Please enter a name.</div>
        </div>

        <div class="form-group">
            <label for="mobile">Mobile:</label>
            <input type="text" id="mobile" name="mobile" class="form-control" required>
            <div class="invalid-feedback">Please enter a mobile number.</div>
        </div>

        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" class="form-control" required>
            <div class="invalid-feedback">Please enter an email address.</div>
        </div>

        <div class="form-group">
            <label for="address">Address:</label>
            <textarea id="address" name="address" class="form-control" required></textarea>
            <div class="invalid-feedback">Please enter an address.</div>
        </div>

        <div class="form-group">
            <label for="role">Role:</label>
            <select id="role" name="role" class="form-control" required>
                <option value="patient">Patient</option>
                <option value="doctor">Doctor</option>
                <option value="admin">Admin</option>
            </select>
            <div class="invalid-feedback">Please select a role.</div>
        </div>

        <div id="doctorFields" style="display:none;">
            <div class="form-group">
                <label for="specialization">Specialization:</label>
                <input type="text" id="specialization" name="specialization" class="form-control">
            </div>

            <div class="form-group">
                <label for="qualifications">Qualifications:</label>
                <input type="text" id="qualifications" name="qualifications" class="form-control">
            </div>

            <div class="form-group">
                <label for="experience">Experience:</label>
                <input type="text" id="experience" name="experience" class="form-control">
            </div>

            <div class="form-group">
                <label for="fees">Fees:</label>
                <input type="text" id="fees" name="fees" class="form-control">
            </div>

            <div class="form-group">
                <label for="image">Image:</label>
                <input type="file" id="image" name="image" class="form-control-file">
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Add User</button>
    </form>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger mt-3"><?php echo $error; ?></div>
    <?php endif; ?>
</div>

<script>
    document.getElementById('role').addEventListener('change', function() {
        if (this.value === 'doctor') {
            document.getElementById('doctorFields').style.display = 'block';
        } else {
            document.getElementById('doctorFields').style.display = 'none';
        }
    });
</script>

<?php require_once APP_ROOT . '/views/partials/footer.php'; ?>
