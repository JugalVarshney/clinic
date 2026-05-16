<!--clinic/app/views/admin/update_clinic_info.php-->
<?php
if (!defined('APP_ROOT')) {
    require_once '../../config/config.php';
}
require_once APP_ROOT . '/config/config.php';
require_once APP_ROOT . '/views/partials/header.php';
?>

<div class="container mt-5">
    <h1>Update Clinic Info</h1>

    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form action="<?php echo BASE_URL; ?>/index.php?controller=Admin&action=updateClinicInfo" method="post" class="needs-validation" novalidate>
        <div class="form-group">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" value="<?php echo isset($clinicInfo['name']) ? $clinicInfo['name'] : ''; ?>" class="form-control" required>
            <div class="invalid-feedback">Please enter the clinic name.</div>
        </div>

        <div class="form-group">
            <label for="address">Address:</label>
            <textarea id="address" name="address" class="form-control" required><?php echo isset($clinicInfo['address']) ? $clinicInfo['address'] : ''; ?></textarea>
            <div class="invalid-feedback">Please enter the clinic address.</div>
        </div>

        <div class="form-group">
            <label for="phone">Phone:</label>
            <input type="text" id="phone" name="phone" value="<?php echo isset($clinicInfo['phone']) ? $clinicInfo['phone'] : ''; ?>" class="form-control">
        </div>

        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo isset($clinicInfo['email']) ? $clinicInfo['email'] : ''; ?>" class="form-control">
        </div>

        <div class="form-group">
            <label for="notice">Notice:</label>
            <textarea id="notice" name="notice" class="form-control"><?php echo isset($clinicInfo['notice']) ? $clinicInfo['notice'] : ''; ?></textarea>
        </div>

        <div class="form-group">
            <label for="doctors_schedule_photo_path">Doctor's Schedule Photo Path:</label>
            <input type="text" id="doctors_schedule_photo_path" name="doctors_schedule_photo_path" value="<?php echo isset($clinicInfo['doctors_schedule_photo_path']) ? $clinicInfo['doctors_schedule_photo_path'] : ''; ?>" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
    </div>

<?php require_once APP_ROOT . '/views/partials/footer.php'; ?>
