<!--clinic/app/views/patient/view_doctors.php-->
<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!defined('APP_ROOT')) {
    require_once '../../config/config.php';
}
require_once APP_ROOT . '/config/config.php';
require_once APP_ROOT . '/views/partials/header.php';

$searchResults = isset($searchResults) ? $searchResults : [];
$searchPerformed = isset($searchPerformed) ? $searchPerformed : false;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Doctors</title>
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
        <h1 class="text-center my-4">Doctors</h1>
        <div class="row">
            <div class="col-12">
                <form action="<?php echo BASE_URL; ?>/index.php" method="GET" class="search-form">
                    <input type="hidden" name="controller" value="Patient">
                    <input type="hidden" name="action" value="viewDoctors">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Search by name, ID, phone, or specialization" value="<?php echo htmlspecialchars($search ?? ''); ?>">
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-primary">Search</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if ($searchPerformed): ?>
            <div class="search-results">
                <h3>Search Results:</h3>
                <?php if (count($searchResults) > 0): ?>
                    <?php echo getDoctorTable($searchResults); ?>
                <?php else: ?>
                    <p class="alert alert-warning">No doctors found.</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <h2 class="mt-4">All Doctors</h2>
        <?php if (!empty($doctors)): ?>
            <?php echo getDoctorTable($doctors); ?>
        <?php else: ?>
            <p class="alert alert-warning">No doctors found.</p>
        <?php endif; ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.min.js"></script>
</body>
</html>

<?php
function getDoctorTable($doctors) {
    $output = '<div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Specialty</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>';
    
    foreach ($doctors as $doctor) {
        $output .= '<tr>
            <td>' . htmlspecialchars($doctor['name']) . '</td>
            <td>' . htmlspecialchars($doctor['specialization']) . '</td>
            <td>' . getActionButtons($doctor) . '</td>
        </tr>';
    }
    
    $output .= '</tbody></table></div>';
    return $output;
}

function getActionButtons($doctor) {
    $patientID = isset($_SESSION['user']['patientID']) ? $_SESSION['user']['patientID'] : '';
    
    $buttons = '
    <div class="dropdown">
        <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton_' . htmlspecialchars($doctor['docID']) . '" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            Actions
        </button>
        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton_' . htmlspecialchars($doctor['docID']) . '">
            <a class="dropdown-item" href="' . BASE_URL . '/index.php?controller=Patient&action=viewDoctor&docID=' . htmlspecialchars($doctor['docID']) . '">View Profile</a>
            <a class="dropdown-item" href="' . BASE_URL . '/index.php?controller=Chat&action=chatWithUser&recipientID=' . htmlspecialchars($doctor['docID']) . '">Chat</a>
           <!-- <a class="dropdown-item" href="' . BASE_URL . '/index.php?controller=Patient&action=viewDocuments&docID=' . htmlspecialchars($doctor['docID']) . '&patientID=' . htmlspecialchars($patientID) . '">View Documents</a>-->
        </div>
    </div>
    <div class="actions">
        <a href="' . BASE_URL . '/index.php?controller=Patient&action=viewDoctor&docID=' . htmlspecialchars($doctor['docID']) . '" class="btn btn-sm btn-primary">View Profile</a>
        <a href="' . BASE_URL . '/index.php?controller=Chat&action=chatWithUser&recipientID=' . htmlspecialchars($doctor['docID']) . '" class="btn btn-sm btn-secondary">Chat</a>
        <!--<a href="' . BASE_URL . '/index.php?controller=Patient&action=viewDocuments&docID=' . htmlspecialchars($doctor['docID']) . '&patientID=' . htmlspecialchars($patientID) . '" class="btn btn-sm btn-success">View Documents</a>-->
    </div>';
    return $buttons;
}

require_once APP_ROOT . '/views/partials/footer.php';
?>