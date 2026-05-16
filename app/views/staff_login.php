<!-- clinic/app/views/staff_login.php -->
<?php
if (!defined('APP_ROOT')) {
    require_once '../config/config.php';
}
require_once APP_ROOT . '/config/config.php';
require_once APP_ROOT . '/views/partials/header.php';
?>

<main class="container mt-5">
    <h1 class="text-center">Staff Login</h1>
    <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form method="post" action="?controller=Login&action=login" class="mt-4">
        <div class="form-group">
            <label for="id">Staff ID</label>
            <input type="text" id="id" name="id" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="role">Role</label>
            <select id="role" name="role" class="form-control" required>
                <option value="">Select role</option>
                <option value="admin">Admin</option>
                <option value="doctor">Doctor</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Login</button>
    </form>
</main>

<?php require_once APP_ROOT . '/views/partials/footer.php'; ?>