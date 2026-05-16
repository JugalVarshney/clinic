<!--clinic/app/controllers/AdminController.php-->
<?php
require_once APP_ROOT . '/config/config.php';
require_once APP_ROOT . '/models/AdminModel.php';

class AdminController
{
    private $adminModel;

    public function __construct()
    {
        $this->adminModel = new AdminModel();
    }

    public function index()
    {
        $users = $this->adminModel->getAllUsers();
        require_once APP_ROOT . '/views/admin/dashboard.php';
    }

    public function dashboard()
    {
        require_once APP_ROOT . '/views/admin/dashboard.php';
    }


    public function addUser() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Get form data
            $name = $_POST['name'];
            $mobile = $_POST['mobile'];
            $email = $_POST['email'];
            $address = $_POST['address'];
            $role = $_POST['role'];
            $specialization = $_POST['specialization'] ?? null;
            $qualifications = $_POST['qualifications'] ?? null;
            $experience = $_POST['experience'] ?? null;
            $fees = $_POST['fees'] ?? null;
            $image = $_FILES['image']['name'] ?? null;
    
            // Handle image upload if provided
            if ($image) {
                $targetDir = APP_ROOT . '/uploads/';
                $uniqueImageName = time() . '_' . basename($_FILES['image']['name']);
                $targetFile = $targetDir . $uniqueImageName;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                    $image = $uniqueImageName;
                } else {
                    $image = null; // or handle error
                }
            }
    
            // Call the model's addUser method
            $userId = $this->adminModel->addUser($name, $mobile, $email, $address, $role, $specialization, $qualifications, $experience, $fees, $image);
    
            if ($userId && !is_string($userId)) { // Check if $userId is not an error message
                // Redirect to dashboard with success message
                header("Location: " . BASE_URL . "/index.php?controller=Admin&action=dashboard&message=User $userId added successfully");
                exit();
            } else {
                // Handle error
                $error = is_string($userId) ? $userId : "Error adding user";
                require_once APP_ROOT . '/views/admin/add_user.php';
            }
        } else {
            // Display form
            require_once APP_ROOT . '/views/admin/add_user.php';
        }
    }
        

    public function viewUser()
    {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $role = $this->adminModel->getUserRole($id);

            if ($role === 'doctor') {
                $docId = $this->adminModel->getDocId($id);
                if ($docId) {
                    $user = $this->adminModel->getDocById($docId);
                } else {
                    $user = null;
                }
            } else {
                $user = $this->adminModel->getUserById($id);
            }

            if ($user) {
                require_once APP_ROOT . '/views/admin/view_user.php';
            } else {
                header('HTTP/1.0 404 Not Found');
                echo 'User not found';
            }
        } else {
            header('HTTP/1.0 400 Bad Request');
            echo 'Invalid request';
        }
    }

    public function deleteUser()
    {
        $id = $_GET['id'] ?? null;
        if ($id) {
            // Get user data before deletion to delete the image later
            $user = $this->adminModel->getUserById($id);
            $result = $this->adminModel->deleteUser($id);

            if ($result === true) {
                // Delete user image if it exists
                if (!empty($user['image'])) {
                    $imagePath = APP_ROOT . '/uploads/' . $user['image'];
                    if (file_exists($imagePath)) {
                        unlink($imagePath);
                    }
                }
                // Redirect back to the dashboard
                header("Location: " . BASE_URL . "/index.php?controller=Admin&action=dashboard&message=User deleted successfully");
                exit();
            } else {
                // Handle error
                $error = $result;
                $this->index(); // Display dashboard with error message
            }
        } else {
            $error = "User ID not provided";
            $this->index(); // Display dashboard with error message
        }
    }

    
    public function updateUser()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $name = $_POST['name'];
            $mobile = $_POST['mobile'];
            $email = $_POST['email'];
            $address = $_POST['address'];
            $specialization = $_POST['specialization'] ?? null;
            $qualifications = $_POST['qualifications'] ?? null;
            $experience = $_POST['experience'] ?? null;
            $fees = $_POST['fees'] ?? null;
            $image = $_FILES['image']['name'] ?? null;

            if ($image) {
                $targetDir = APP_ROOT . '/uploads/';
                $targetFile = $targetDir . basename($image);
                move_uploaded_file($_FILES['image']['tmp_name'], $targetFile);
            }

            // Get the role of the user
            $role = $this->adminModel->getUserRole($id);

            if ($role === 'doctor') {
                // Update as a doctor
                $docId = $this->adminModel->getDocId($id);
                if ($docId) {
                    $this->adminModel->updateDoctor($docId, $name, $mobile, $email, $address, $specialization, $qualifications, $experience, $fees, $image);
                }
            } else {
                // If role is null, attempt to update as a doctor using docId
                
                $user = $this->adminModel->getDocById($id);
                if ($user) {
                    $this->adminModel->updateDoctor($id, $name, $mobile, $email, $address, $specialization, $qualifications, $experience, $fees, $image);
                } else {
                    // Update as a regular user if not a doctor
                    $this->adminModel->updateUser($id, $name, $mobile, $email, $address);
                }
            }

            header("Location: " . BASE_URL . "/index.php?controller=Admin&action=dashboard&message=User updated successfully");
        } else {
            $id = $_GET['id'] ?? null;
            if ($id) {
                $role = $this->adminModel->getUserRole($id);
                if ($role === 'doctor') {
                    $docId = $this->adminModel->getDocId($id);
                    if ($docId) {
                        $user = $this->adminModel->getDocById($docId);
                    } else {
                        $user = null;
                    }
                } else {
                    $user = $this->adminModel->getDocById($id);
                    if (!$user) {
                        $user = $this->adminModel->getUserById($id);
                    }
                }
                if ($user) {
                    require_once APP_ROOT . '/views/admin/edit_user.php';
                } else {
                    header('HTTP/1.0 404 Not Found');
                    echo 'User not found';
                }
            } else {
                header('HTTP/1.0 400 Bad Request');
                echo 'Invalid request';
            }
        }
    }

    
    
    public function viewClinicInfo() {
        $clinicInfo = $this->adminModel->getClinicInfo();
        require APP_ROOT . '/views/admin/view_clinic_info.php';
    }

    public function updateClinicInfo() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Handle file upload
            $target_dir = APP_ROOT . "/uploads/schedule/";
            $target_file = $target_dir . basename($_FILES["doctors_schedule_photo"]["name"]);
            $uploadOk = 1;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            // Check if image file is a actual image or fake image
            $check = getimagesize($_FILES["doctors_schedule_photo"]["tmp_name"]);
            if ($check !== false) {
                $uploadOk = 1;
            } else {
                $error = "File is not an image.";
                $uploadOk = 0;
            }

            // Check if file already exists
            if (file_exists($target_file)) {
                $error = "Sorry, file already exists.";
                $uploadOk = 0;
            }

            // Check file size
            if ($_FILES["doctors_schedule_photo"]["size"] > 500000) {
                $error = "Sorry, your file is too large.";
                $uploadOk = 0;
            }

            // Allow certain file formats
            if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
                $error = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
                $uploadOk = 0;
            }

            // Check if $uploadOk is set to 0 by an error
            if ($uploadOk == 0) {
                $error = "Sorry, your file was not uploaded.";
            // if everything is ok, try to upload file
            } else {
                if (move_uploaded_file($_FILES["doctors_schedule_photo"]["tmp_name"], $target_file)) {
                    $data = [
                        'name' => trim($_POST['name']),
                        'address' => trim($_POST['address']),
                        'phone' => trim($_POST['phone']),
                        'email' => trim($_POST['email']),
                        'notice' => trim($_POST['notice']),
                        'doctors_schedule_photo_path' => "uploads/schedule/" . basename($_FILES["doctors_schedule_photo"]["name"])
                    ];

                    if ($this->adminModel->updateClinicInfo($data)) {
                        $success = "Clinic info updated successfully.";
                    } else {
                        $error = "Failed to update clinic info.";
                    }
                } else {
                    $error = "Sorry, there was an error uploading your file.";
                }
            }

            $clinicInfo = $this->adminModel->getClinicInfo();
            require APP_ROOT . '/views/admin/view_clinic_info.php';
        }
    }
    public function searchUsers() {
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $searchResults = [];
        $searchPerformed = false;

        if (!empty($search)) {
            try {
                $searchResults = $this->adminModel->searchUsers($search);
                $searchPerformed = true;
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }

        require_once APP_ROOT.'/views/admin/dashboard.php';
    }
}

?>
