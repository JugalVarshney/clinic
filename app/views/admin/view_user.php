<!--clinic/app/views/admin/view_user.php-->
<?php
if (!defined('APP_ROOT')) {
    require_once '../../config/config.php';
}
require_once APP_ROOT . '/views/partials/header.php';
?>

<div class="container mt-5">
    <h1 class="text-center">View User</h1>
    <p><strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
    <p><strong>Mobile:</strong> <?php echo htmlspecialchars($user['mobile']); ?></p>
    <p><strong>Address:</strong> <?php echo htmlspecialchars($user['address']); ?></p>
    <p><strong>Role:</strong> <?php echo htmlspecialchars($user['role']); ?></p>

    <?php if ($user['role'] == 'doctor'): ?>
        <h3>Doctor Information</h3>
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
    <?php endif; ?>

    <a href="<?php echo BASE_URL; ?>/index.php?controller=Admin&action=updateUser&id=<?php echo htmlspecialchars($user['role'] == 'doctor' ? $user['docID'] : $user['id']); ?>" class="btn btn-secondary">Edit</a>
    <a href="<?php echo BASE_URL; ?>/index.php?controller=Admin&action=deleteUser&id=<?php echo htmlspecialchars($user['role'] == 'doctor' ? $user['docID'] : $user['id']); ?>" class="btn btn-danger">Delete</a>
</div>

<?php require_once APP_ROOT . '/views/partials/footer.php'; ?>
