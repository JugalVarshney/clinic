<!--clinic/app/views/patient/dashboard.php-->
<?php
// Include the config file to ensure APP_ROOT is defined
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!defined('APP_ROOT')) {
    require_once '../../config/config.php';
}
require_once APP_ROOT . '/config/config.php';
require_once APP_ROOT . '/views/partials/header.php';

$db = new Database();

$patientID = $_SESSION['user']['patientID'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient Dashboard</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card-deck .card {
            min-width: 15rem;
            margin-bottom: 20px;
        }
        .card-title {
            font-size: 1.25rem;
            font-weight: bold;
        }
        .card-text {
            font-size: 1rem;
            margin-bottom: 15px;
        }
        
        .card-header {
            background-color: #007bff;
            color: white;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }
    </style>
</head>
<body>
    <div >
        <h1 class="text-center mb-4">Patient Dashboard</h1>
        <div class="card-deck">
            <div class="card">
                <div class="card-header text-center">See Schedule</div>
                <div class="card-body">
                    <h5 class="card-title">Clinic Info / Schedule</h5>
                    <p class="card-text text-justify">View the complete schedule of the clinic, slots and doctor availability.</p>
                    <a href="<?php echo BASE_URL; ?>/index.php?controller=Patient&action=getClinicInfo" class="btn btn-primary btn-block">View Schedule</a>
                </div>
            </div>
            <div class="card">
                <div class="card-header text-center">Prescriptions</div>
                <div class="card-body">
                    <h5 class="card-title">Your Prescriptions</h5>
                    <p class="card-text text-justify">Access and manage your prescriptions. You can view or download them as PDFs.</p>
                    <a href="<?php echo BASE_URL; ?>/index.php?controller=Patient&action=viewPrescriptions&patientID=<?php echo htmlspecialchars($patientID); ?>" class="btn btn-primary btn-block">View Prescriptions</a>
                </div>
            </div>
            <div class="card">
                <div class="card-header text-center">Doctors</div>
                <div class="card-body">
                    <h5 class="card-title">View Doctors</h5>
                    <p class="card-text text-justify">Search for doctors by name or specialty. Chat with them, and view their profiles.</p>
                    <a href="<?php echo BASE_URL; ?>/index.php?controller=Patient&action=viewDoctors" class="btn btn-primary btn-block">View Doctors</a>
                </div>
            </div>
            <div class="card">
                <div class="card-header text-center">Documents</div>
                <div class="card-body">
                    <h5 class="card-title">Manage Documents</h5>
                    <p class="card-text text-justify">View and manage medical documents. Upload new or delete existing ones.</p>
                    <a href="<?php echo BASE_URL; ?>/index.php?controller=Patient&action=viewDocuments&patientID=<?php echo htmlspecialchars($patientID); ?>" class="btn btn-primary btn-block">View Documents</a>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
<?php require_once APP_ROOT . '/views/partials/footer.php'; ?>
