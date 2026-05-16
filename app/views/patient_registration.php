<!-- clinic/app/views/patient_registeration.php -->
<?php
if (!defined('APP_ROOT')) {
    require_once '../../config/config.php';
}
require_once APP_ROOT . '/config/config.php';
require_once APP_ROOT . '/views/partials/header.php';
?>

<main class="container mt-5">
    <h1 class="text-center">Patient Registration</h1>
    <?php if (isset($successMessage)) echo "<div class='alert alert-success'>$successMessage</div>"; ?>
    <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form method="post" action="<?php echo BASE_URL; ?>/index.php?controller=Register&action=registerUser" class="mt-4">
        <div class="form-group">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="mobile">Mobile Number:</label>
            <input type="tel" id="mobile" name="mobile" class="form-control" pattern="[0-9]{10}" required>
        </div>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" class="form-control">
        </div>
        <div class="form-group">
            <label for="address">Address:</label>
            <textarea id="address" name="address" class="form-control" required></textarea>
        </div>
        <button type="submit" name="submit" class="btn btn-primary btn-block">Register</button>
    </form>
</main>

<?php require_once APP_ROOT . '/views/partials/footer.php'; ?>
