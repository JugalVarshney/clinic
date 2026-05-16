<!--clinic/app/views/admin/edit_user.php-->
<?php
if (!defined('APP_ROOT')) {
    require_once '../../config/config.php';
}
require_once APP_ROOT . '/views/partials/header.php';
?>

<div class="container mt-5">
    <h1 class="text-center">Edit User</h1>
    <form method="POST" action="index.php?controller=Admin&action=updateUser" enctype="multipart/form-data" class="needs-validation" novalidate>
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($user['role'] == 'doctor' ? $user['docID'] : $user['id']); ?>">

        <div class="form-group">
            <label for="name">Name:</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" class="form-control" required>
            <div class="invalid-feedback">Please enter a name.</div>
        </div>

        <div class="form-group">
            <label for="mobile">Mobile:</label>
            <input type="text" name="mobile" value="<?php echo htmlspecialchars($user['mobile']); ?>" class="form-control" required>
            <div class="invalid-feedback">Please enter a mobile number.</div>
        </div>

        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" class="form-control">
        </div>

        <div class="form-group">
            <label for="address">Address:</label>
            <textarea name="address" class="form-control"><?php echo htmlspecialchars($user['address']); ?></textarea>
        </div>

        <?php if ($user['role'] == 'doctor'): ?>
            <div id="doctor-fields">
                <h3 class="text-center">Doctor Information</h3>
                <div class="form-group">
                    <label for="specialization">Specialization:</label>
                    <input type="text" name="specialization" value="<?php echo htmlspecialchars($user['specialization'] ?? ''); ?>" class="form-control">
                </div>

                <div class="form-group">
                    <label for="qualifications">Qualifications:</label>
                    <textarea name="qualifications" class="form-control"><?php echo htmlspecialchars($user['qualifications'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="experience">Experience (years):</label>
                    <input type="number" name="experience" value="<?php echo htmlspecialchars($user['experience'] ?? ''); ?>" class="form-control">
                </div>

                <div class="form-group">
                    <label for="fees">Fees:</label>
                    <input type="number" step="0.01" name="fees" value="<?php echo htmlspecialchars($user['fees'] ?? ''); ?>" class="form-control">
                </div>

                <div class="form-group">
                    <label for="image">Image:</label>
                    <input type="file" name="image" class="form-control-file">
                </div>
                <?php if (!empty($user['image']) && file_exists(APP_ROOT . '/uploads/' . $user['image'])): ?>
                    <img src="data:image/jpeg;base64,<?php echo base64_encode(file_get_contents(APP_ROOT . '/uploads/' . $user['image'])); ?>" alt="Doctor's Photo" class="img-thumbnail" width="150" height="auto">
                <?php else: ?>
                    <p>No photo available.</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <button type="submit" class="btn btn-primary">Update User</button>
    </form>
</div>

<?php require_once APP_ROOT . '/views/partials/footer.php'; ?>
