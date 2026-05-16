<!--clinic/app/views/partials/header.php-->
<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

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

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinic Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.1/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.1/jquery-ui.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .navbar {
            position: relative;
            z-index: 1030;
        }
        .navbar-collapse {
            z-index: 1020;
        }
        @media (max-width: 991.98px) {
            .navbar-collapse {
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background-color: #f8f9fa;
                padding: 1rem;
                box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            }
        }
    </style>
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">
                    <?php echo isset($clinicInfo['name']) ? htmlspecialchars($clinicInfo['name']) : 'Clinic Name'; ?>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <?php if (isset($_SESSION['user'])): ?>
                            <li class="nav-item"><span class="nav-link">Welcome, <?php echo htmlspecialchars($_SESSION['user']['name']); ?></span></li>
                            <?php if (isset($_SESSION['user'])): ?>
                                <li class="nav-item">
                                    <a class="nav-link" href="<?php echo BASE_URL; ?>/index.php?controller=Settings&action=edit&id=<?php echo htmlspecialchars($_SESSION['user']['id']); ?>">Settings</a>
                                </li>
                            <?php endif; ?>
                            <?php if ($_SESSION['user']['role'] == 'admin'): ?>
                                <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/index.php?controller=Admin&action=dashboard">Admin Dashboard</a></li>
                            <?php elseif ($_SESSION['user']['role'] == 'doctor'): ?>
                                <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/index.php?controller=Doctor&action=dashboard">Doctor Dashboard</a></li>
                            <?php elseif ($_SESSION['user']['role'] == 'patient'): ?>
                                <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/index.php?controller=Patient&action=dashboard">Patient Dashboard</a></li>
                            <?php endif; ?>
                            <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/index.php?controller=Login&action=logout">Logout</a></li>
                        <?php else: ?>
                            <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/index.php?controller=Login&action=login">Login</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/index.php?controller=Register&action=registerUser">Register</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    <div class="container flex-grow-1">
