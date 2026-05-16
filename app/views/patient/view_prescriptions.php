<!--clinic/app/views/patient/view_prescriptions.php-->
<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!defined('APP_ROOT')) {
    require_once '../../config/config.php';
}
require_once APP_ROOT . '/config/config.php';
require_once APP_ROOT . '/views/partials/header.php';

$patientModel = new PatientModel();
$prescriptions = $patientModel->getPatientPrescriptions($_SESSION['user']['patientID']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Prescriptions</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h1 class="text-center">Your Prescriptions</h1>
        <table class="table table-striped mt-4">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Doctor</th>
                    <th>Diagnosis</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($prescriptions as $prescription): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($prescription['date']); ?></td>
                        <td><?php echo htmlspecialchars($prescription['doctor_name']); ?></td>
                        <td><?php echo htmlspecialchars($prescription['diagnosis']); ?></td>
                        <td>
                        <a href="<?php echo BASE_URL; ?>/index.php?controller=Patient&action=viewPrescription&prescriptionID=<?php echo htmlspecialchars($prescription['prescription_id']); ?>" class="btn btn-sm btn-primary">View</a>
                        <a href="<?php echo BASE_URL; ?>/index.php?controller=Patient&action=downloadPrescription&prescriptionID=<?php echo htmlspecialchars($prescription['prescription_id']); ?>" class="btn btn-sm btn-secondary">Download PDF</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
<?php require_once APP_ROOT . '/views/partials/footer.php'; ?>