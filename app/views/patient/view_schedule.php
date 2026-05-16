<!--clinic/app/views/patient/view_schedule.php-->
<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!defined('APP_ROOT')) {
    require_once '../../config/config.php';
}
require_once APP_ROOT . '/config/config.php';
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
    
    <?php if (!empty($clinicInfo['phone'])): ?>
        <p><strong>Phone:</strong> <?php echo $clinicInfo['phone']; ?></p>
    <?php endif; ?>
    
    <?php if (!empty($clinicInfo['email'])): ?>
        <p><strong>Email:</strong> <?php echo $clinicInfo['email']; ?></p>
    <?php endif; ?>
    
    <?php if (!empty($clinicInfo['notice'])): ?>
        <p><strong>Notice:</strong> <?php echo $clinicInfo['notice']; ?></p>
    <?php endif; ?>
    
    <p><strong>Doctor's Schedule Photo:</strong> <br>
        <?php if (!empty($clinicInfo['doctors_schedule_photo_path']) && file_exists(APP_ROOT . '/' . $clinicInfo['doctors_schedule_photo_path'])): ?>
            <img src="data:image/jpeg;base64,<?php echo base64_encode(file_get_contents(APP_ROOT . '/' . $clinicInfo['doctors_schedule_photo_path'])); ?>" alt="Doctor's Schedule Photo" class="img-thumbnail">
        <?php else: ?>
            <p>No photo available.</p>
        <?php endif; ?>
    </p>
</div>
<?php require_once APP_ROOT . '/views/partials/footer.php'; ?>
