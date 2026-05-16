<!--clinic/app/views/doctor/dashboard.php-->
<?php
// Include the config file to ensure APP_ROOT is defined
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!defined('APP_ROOT')) {
    require_once '../../config/config.php';
}
require_once APP_ROOT . '/config/config.php';
require_once APP_ROOT . '/config/Database.php';
require_once APP_ROOT . '/views/partials/header.php';

$db = new Database();

// Initialize variables
$patients = [];
$searchResults = isset($searchResults) ? $searchResults : [];
$searchPerformed = isset($searchPerformed) ? $searchPerformed : false;

    try {
        $stmt = $db->prepare("SELECT * FROM users WHERE role = 'patient' ORDER BY name");
        $stmt->execute();
        $patients = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Doctor Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .search-form { margin-bottom: 20px; }
        .search-results { margin-top: 20px; }
        .actions { display: flex; gap: 10px; }
        .input-group { width: 100%; }
        .dropdown-menu {
            margin-top: 0;
        }
        @media (max-width: 767px) {
            .actions { display: none; }
            .dropdown { display: block; }
        }
        @media (min-width: 768px) {
            .actions { display: flex; }
            .dropdown { display: none; }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <h1 class="text-center my-4">Welcome, Doctor</h1>
        <div class="dashboard-container">
            <div class="section">
                <div class="row">
                    <div class="col-12">
                    <form action="<?php echo BASE_URL; ?>/index.php" method="GET" class="search-form">
                        <input type="hidden" name="controller" value="Doctor">
                        <input type="hidden" name="action" value="searchUsers">
                        <div class="input-group">
                                <input type="text" name="search" class="form-control" placeholder="Search by name, ID, or phone number" required>
                                <div class="input-group-append">
                                    <button type="submit" class="btn btn-primary">Search</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                
                <?php if ($searchPerformed): ?>
                    <div class="search-results">
                        <h3>Search Results:</h3>
                        <?php if (count($searchResults) > 0): ?>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">Patient ID</th>
                                            <th scope="col">Name</th>
                                            <th scope="col">Mobile</th>
                                            <th scope="col">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($searchResults as $patient): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($patient['patientID']); ?></td>
                                                <td><?php echo htmlspecialchars($patient['name']); ?></td>
                                                <td><?php echo htmlspecialchars($patient['mobile']); ?></td>
                                                <td>
                                                    <?php echo getActionButtons($patient); ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="alert alert-warning">No patients found.</p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <h2 class="mt-4">Patients</h2>
                <?php if (!empty($patients)): ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">Patient ID</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Mobile</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($patients as $patient): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($patient['patientID']); ?></td>
                                        <td><?php echo htmlspecialchars($patient['name']); ?></td>
                                        <td><?php echo htmlspecialchars($patient['mobile']); ?></td>
                                        <td>
                                            <?php echo getActionButtons($patient); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="alert alert-warning">No patients found.</p>
                <?php endif; ?>
                
                <a href="<?php echo BASE_URL; ?>/index.php?controller=Doctor&action=registerPatient" class="btn btn-success mt-3">Register New Patient</a>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.min.js"></script>
    <!-- <script>
        // JavaScript to handle the dropdown toggle on click
        document.addEventListener('DOMContentLoaded', function() {
            var dropdowns = document.querySelectorAll('.dropdown');
            dropdowns.forEach(function(dropdown) {
                var button = dropdown.querySelector('.dropdown-toggle');
                var menu = dropdown.querySelector('.dropdown-menu');
                button.addEventListener('click', function(event) {
                    event.preventDefault();
                    event.stopPropagation();
                    menu.classList.toggle('show');
                });
            });

            // Close the dropdown if clicking outside
            document.addEventListener('click', function(event) {
                dropdowns.forEach(function(dropdown) {
                    var menu = dropdown.querySelector('.dropdown-menu');
                    if (!dropdown.contains(event.target)) {
                        menu.classList.remove('show');
                    }
                });
            });
        });
    </script> -->
</body>
</html>
<?php require_once APP_ROOT . '/views/partials/footer.php'; ?>

<?php
function getActionButtons($patient) {
    $buttons = '
    <div class="dropdown">
        <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton_' . htmlspecialchars($patient['patientID']) . '" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            Actions
        </button>
        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton_' . htmlspecialchars($patient['patientID']) . '">
            <a class="dropdown-item" href="' . BASE_URL . '/index.php?controller=Chat&action=chatWithUser&recipientID=' . htmlspecialchars($patient['patientID']) . '">Chat</a>
            <a class="dropdown-item" href="' . BASE_URL . '/index.php?controller=Doctor&action=viewPatient&patientID=' . htmlspecialchars($patient['patientID']) . '">View</a>
            <a class="dropdown-item" href="' . BASE_URL . '/index.php?controller=Doctor&action=createPrescription&patientID=' . htmlspecialchars($patient['patientID']) . '">Prescribe</a>
            <a class="dropdown-item" href="' . BASE_URL . '/index.php?controller=Doctor&action=viewDocuments&patientID=' . htmlspecialchars($patient['patientID']) . '">Documents</a>
        </div>
    </div>
    <div class="actions">
        <a href="' . BASE_URL . '/index.php?controller=Chat&action=chatWithUser&recipientID=' . htmlspecialchars($patient['patientID']) . '" class="btn btn-sm btn-primary">Chat</a>
        <a href="' . BASE_URL . '/index.php?controller=Doctor&action=viewPatient&patientID=' . htmlspecialchars($patient['patientID']) . '" class="btn btn-sm btn-secondary">View</a>
        <a href="' . BASE_URL . '/index.php?controller=Doctor&action=createPrescription&patientID=' . htmlspecialchars($patient['patientID']) . '" class="btn btn-sm btn-warning">Prescribe</a>
        <a href="' . BASE_URL . '/index.php?controller=Doctor&action=viewDocuments&patientID=' . htmlspecialchars($patient['patientID']) . '" class="btn btn-sm btn-info">Documents</a>
    </div>';
    return $buttons;
}
?>