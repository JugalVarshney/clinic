<!-- clinic/app/controllers/SettingsController.php -->
<?php
require_once APP_ROOT . '/models/SettingsModel.php';

class SettingsController {
    private $settingsModel;

    public function __construct() {
        $this->settingsModel = new SettingsModel();
    }

    public function edit() {
        $userId = $_GET['id'] ?? null;
        if (!$userId) {
            return;
        }

        $userRole = $this->settingsModel->getUserRole($userId);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'];
            $mobile = $_POST['mobile'];
            $email = $_POST['email'];
            $address = $_POST['address'];
            $password = !empty($_POST['password']) ? $_POST['password'] : null;

            if ($userRole === 'doctor') {
                $docId = $this->settingsModel->getDocId($userId);
                $specialization = $_POST['specialization'] ?? null;
                $qualifications = $_POST['qualifications'] ?? null;
                $experience = $_POST['experience'] ?? null;
                $fees = $_POST['fees'] ?? null;
                $image = null;

                if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                    $image = $_FILES['image']['name'];
                    $targetDir = APP_ROOT . '/uploads/';
                    $targetFile = $targetDir . basename($image);
                    move_uploaded_file($_FILES['image']['tmp_name'], $targetFile);
                }

                $result = $this->settingsModel->updateDoctor($userId, $docId, $name, $mobile, $email, $address, $specialization, $qualifications, $experience, $fees, $image, $password);
            } else {
                $result = $this->settingsModel->updateUser($userId, $name, $mobile, $email, $address, $password);
            }

            if ($result) {
                header("Location: " . BASE_URL . "/index.php?controller=Settings&action=edit&id=$userId&message=Settings updated successfully");
            } else {
                header("Location: " . BASE_URL . "/index.php?controller=Settings&action=edit&id=$userId&error=Failed to update settings");
            }
            exit;
        }

        $user = $this->settingsModel->getUserById($userId);
        require_once APP_ROOT . '/views/settings/edit.php';
    }
}