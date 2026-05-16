<!-- clinic/app/views/admin/view_clinic_info.php -->
<?php
if (!defined('APP_ROOT')) {
    require_once '../../config/config.php';
}
require_once APP_ROOT . '/views/partials/header.php';
?>

<div class="container mt-5">
    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <h2 class="text-center">Clinic Info</h2>
    <p><strong>Name:</strong> <?php echo $clinicInfo['name']; ?></p>
    <p><strong>Address:</strong> <?php echo $clinicInfo['address']; ?></p>
    <p><strong>Phone:</strong> <?php echo $clinicInfo['phone']; ?></p>
    <p><strong>Email:</strong> <?php echo $clinicInfo['email']; ?></p>
    <p><strong>Notice:</strong> <?php echo $clinicInfo['notice']; ?></p>
    <p><strong>Doctor's Schedule Photo:</strong> <br>
        <?php if (!empty($clinicInfo['doctors_schedule_photo_path']) && file_exists(APP_ROOT . '/' . $clinicInfo['doctors_schedule_photo_path'])): ?>
            <img src="data:image/jpeg;base64,<?php echo base64_encode(file_get_contents(APP_ROOT . '/' . $clinicInfo['doctors_schedule_photo_path'])); ?>" alt="Doctor's Schedule Photo" class="img-thumbnail">
        <?php else: ?>
            <p>No photo available.</p>
        <?php endif; ?>
    </p>
    <br>
    <!-- Update button with unique ID for JS function binding -->
    <button id="update-button" class="btn btn-primary" onclick="showUpdateForm()">Update</button>

    <!-- Hidden form initially -->
    <div id="update-form" class="mt-3" style="display: none;">
        <h2 class="text-center">Update Clinic Info</h2>
        <form action="<?php echo BASE_URL; ?>/index.php?controller=Admin&action=updateClinicInfo" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" value="<?php echo $clinicInfo['name']; ?>" class="form-control" required>
                <div class="invalid-feedback">Please enter the clinic name.</div>
            </div>

            <div class="form-group">
                <label for="address">Address:</label>
                <textarea id="address" name="address" class="form-control" required><?php echo $clinicInfo['address']; ?></textarea>
                <div class="invalid-feedback">Please enter the clinic address.</div>
            </div>

            <div class="form-group">
                <label for="phone">Phone:</label>
                <input type="text" id="phone" name="phone" value="<?php echo $clinicInfo['phone']; ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?php echo $clinicInfo['email']; ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="notice">Notice:</label>
                <textarea id="notice" name="notice" class="form-control"><?php echo $clinicInfo['notice']; ?></textarea>
            </div>

            <div class="form-group">
                <label for="doctors_schedule_photo">Doctor's Schedule Photo:</label>
                <input type="file" id="doctors_schedule_photo" name="doctors_schedule_photo" class="form-control-file">
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</div>

<script>
    // Function to show the update form
    function showUpdateForm() {
        document.getElementById('update-form').style.display = 'block';
    }
</script>

<?php require_once APP_ROOT . '/views/partials/footer.php'; ?>
