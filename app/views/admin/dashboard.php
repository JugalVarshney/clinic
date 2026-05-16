<!-- clinic/views/admin/dashboard.php -->
<?php
// Include the config file to ensure APP_ROOT is defined
if (!defined('APP_ROOT')) {
    require_once '../../config/config.php';  // This ensures APP_ROOT is defined
}
require_once APP_ROOT . '/config/config.php';
require_once APP_ROOT . '/config/Database.php';
require_once APP_ROOT . '/views/partials/header.php';

$db = new Database();

// Retrieve user data directly from the database
try {
    $stmt = $db->query("SELECT * FROM users ORDER BY role, name");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    return;
}

$groupedUsers = [];
foreach ($users as $user) {
    $groupedUsers[$user['role']][] = $user;
}

// Check if there are search results
$searchResults = isset($searchResults) ? $searchResults : [];
$searchPerformed = isset($searchPerformed) ? $searchPerformed : false;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .search-form {
            margin-bottom: 20px;
        }
        .search-results {
            margin-top: 20px;
        }
        .container {
            margin-top: 20px;
        }
        .card {
            margin-top: 20px;
        }
        .btn-custom {
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="text-center my-4">Admin Dashboard</h1>

        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <h2 class="card-title">Users</h2>
                
                <!-- Search Form -->
                <form action="<?php echo BASE_URL; ?>/index.php" method="GET" class="search-form">
                    <input type="hidden" name="controller" value="Admin">
                    <input type="hidden" name="action" value="searchUsers">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Search by name, ID, or phone number" required>
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-primary">Search</button>
                        </div>
                    </div>
                </form>
                
                <div class="my-4">
                    <a href="<?php echo BASE_URL; ?>/index.php?controller=Admin&action=addUser" class="btn btn-success btn-custom">Add User</a>
                    <a href="<?php echo BASE_URL; ?>/index.php?controller=Admin&action=viewClinicInfo" class="btn btn-info btn-custom">View Clinic Info</a>
                </div>

                <!-- Display Search Results -->
                <?php if ($searchPerformed): ?>
                    <div class="search-results">
                        <h3>Searched Users:</h3>
                        <?php if (count($searchResults) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm">
                                    <thead class="thead-dark">
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Mobile</th>
                                            <th>Email</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($searchResults as $result): ?>
                                            <tr>
                                                <td>
                                                    <?php
                                                    $role = strtolower($result['role']);
                                                    echo htmlspecialchars($result[$role == 'doctor' ? 'docID' : ($role == 'admin' ? 'adminID' : ($role == 'patient' ? 'patientID' : 'id'))], ENT_QUOTES, 'UTF-8');
                                                    ?>
                                                </td>
                                                <td><?php echo htmlspecialchars($result['name']); ?></td>
                                                <td><?php echo htmlspecialchars($result['mobile']); ?></td>
                                                <td><?php echo htmlspecialchars($result['email']); ?></td>
                                                <td>
                                                    <a href="<?php echo BASE_URL; ?>/index.php?controller=Admin&action=viewUser&id=<?php echo htmlspecialchars($result['id']); ?>" class="btn btn-info btn-sm">View</a>
                                                    <a href="<?php echo BASE_URL; ?>/index.php?controller=Admin&action=updateUser&id=<?php echo htmlspecialchars($result['id']); ?>" class="btn btn-warning btn-sm">Edit</a>
                                                    <?php if (strtolower($result['role']) !== 'admin'): ?>
                                                        <a href="<?php echo BASE_URL; ?>/index.php?controller=Admin&action=deleteUser&id=<?php echo htmlspecialchars($result['id']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
                                                    <?php endif; ?>                                                
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="alert alert-warning">User not found.</p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php foreach ($groupedUsers as $role => $users): ?>
                    <h4 class="my-4"><?php echo ucfirst($role); ?>s</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="thead-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Mobile</th>
                                    <th>Email</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td>
                                            <?php
                                            if ($role == 'doctor') {
                                                echo htmlspecialchars($user['docID'], ENT_QUOTES, 'UTF-8');
                                            } elseif ($role == 'admin') {
                                                echo htmlspecialchars($user['adminID'], ENT_QUOTES, 'UTF-8');
                                            } elseif ($role == 'patient') {
                                                echo htmlspecialchars($user['patientID'], ENT_QUOTES, 'UTF-8');
                                            } else {
                                                echo htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8');
                                            }
                                            ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($user['name']); ?></td>
                                        <td><?php echo htmlspecialchars($user['mobile']); ?></td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td>
                                            <a href="<?php echo BASE_URL; ?>/index.php?controller=Admin&action=viewUser&id=<?php echo htmlspecialchars($user['id']); ?>" class="btn btn-info btn-sm">View</a>
                                            <a href="<?php echo BASE_URL; ?>/index.php?controller=Admin&action=updateUser&id=<?php echo htmlspecialchars($user['id']); ?>" class="btn btn-warning btn-sm">Edit</a>
                                            <?php if ($role !== 'admin'): ?>
                                                <a href="<?php echo BASE_URL; ?>/index.php?controller=Admin&action=deleteUser&id=<?php echo htmlspecialchars($user['id']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
<?php require_once APP_ROOT . '/views/partials/footer.php'; ?>
