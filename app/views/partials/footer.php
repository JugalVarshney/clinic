<!--clinic/app/views/partials/footer.php-->
<?php
if (!defined('APP_ROOT')) {
    define('APP_ROOT', dirname(dirname(dirname(__FILE__))));
}
require_once APP_ROOT . '/config/config.php';
require_once APP_ROOT . '/config/database.php';

$db = new Database();

$clinicInfoQuery = "SELECT * FROM clinic_info";
$result = $db->query($clinicInfoQuery);

if (!$result) {
    echo "Error executing query: " . $db->errorInfo()[2];
} else {
    $clinicInfo = $result->fetch(PDO::FETCH_ASSOC);
    if (!$clinicInfo) {
        echo "";
    }
}
?>

<footer class="footer mt-auto py-3 bg-light">
    <div class="container text-center">
        <span class="text-muted">&copy; <?php echo date('Y'); ?> <?php echo isset($clinicInfo['name']) ? $clinicInfo['name'] : 'Clinic Name'; ?></span>
    </div>
</footer>
<script src="<?php echo BASE_URL; ?>/bootstrap.bundle.min.js"></script>
</body>
</html>
