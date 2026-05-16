<!-- clinic/app/views/login.php -->
<?php
if (!defined('APP_ROOT')) {
    require_once '../../config/config.php';
}
require_once APP_ROOT . '/config/config.php';
require_once APP_ROOT . '/views/partials/header.php';
?>

<main class="container mt-5">
    <h1 class="text-center">Patient Login</h1>
    <?php if (isset($_GET['success'])) echo "<div class='alert alert-success'>{$_GET['success']}</div>"; ?>
    <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" class="mt-4">
        <div class="form-group">
            <label for="id">Patient ID</label>
            <input type="text" id="id" name="id" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Login</button>
    </form>
    <p class="text-center mt-3">New Patient? <a href="?controller=Register&action=registerUser">Register here</a></p>
    <p class="text-center">Staff? <a href="?controller=Login&action=staffLogin">Click here</a></p>
</main>

<?php require_once APP_ROOT . '/views/partials/footer.php'; ?>
