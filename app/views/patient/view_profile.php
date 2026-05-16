<!--clinic/app/views/patient/view_profile.php-->
<?php
if (!defined('APP_ROOT')) {
    require_once '../../config/config.php';
}
require_once APP_ROOT . '/config/config.php';
require_once APP_ROOT . '/views/partials/header.php';
?>

<div class="container mt-5">
    <h1 class="text-center">Doctor Information</h1>
    <p><strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
    <p><strong>Mobile:</strong> <?php echo htmlspecialchars($user['mobile']); ?></p>
    <p><strong>Address:</strong> <?php echo htmlspecialchars($user['address']); ?></p>
    <p><strong>Specialization:</strong> <?php echo htmlspecialchars($user['specialization'] ?? ''); ?></p>
    <p><strong>Qualifications:</strong> <?php echo htmlspecialchars($user['qualifications'] ?? ''); ?></p>
    <p><strong>Experience:</strong> <?php echo htmlspecialchars($user['experience'] ?? ''); ?> years</p>
    <p><strong>Fees:</strong> <?php echo htmlspecialchars($user['fees'] ?? ''); ?></p>
    <p><strong>Image:</strong> 
        <?php if (!empty($user['image']) && file_exists(APP_ROOT . '/uploads/' . $user['image'])): ?>
            <img src="data:image/jpeg;base64,<?php echo base64_encode(file_get_contents(APP_ROOT . '/uploads/' . $user['image'])); ?>" alt="Doctor Image" class="img-thumbnail" width="150" height="auto">
        <?php else: ?>
            <p>No image available.</p>
        <?php endif; ?>
    </p>
</div>

<?php require_once APP_ROOT . '/views/partials/footer.php'; ?>
