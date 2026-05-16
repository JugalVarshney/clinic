<!--clinic/app/controllers/RegisterController.php-->
<?php
require_once APP_ROOT . '/models/UserModel.php';

class RegisterController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function registerUser()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = isset($_POST['name']) ? $_POST['name'] : '';
            $mobile = isset($_POST['mobile']) ? $_POST['mobile'] : '';
            $email = isset($_POST['email']) ? $_POST['email'] : '';
            $address = isset($_POST['address']) ? $_POST['address'] : '';
            $role = isset($_POST['role']) ? $_POST['role'] : 'patient';

            if (!empty($name) && !empty($role)) {
                $userID = $this->userModel->registerUser($name, $mobile, $email, $address, $role);

                if (is_string($userID) && strpos($userID, 'already exists') !== false) {
                    $error = $userID;
                } elseif ($userID !== false) {
                    header("Location: ../public/index.php?controller=Login&action=login&success=Registration successful! Your ID is: $userID");
                    exit;
                } else {
                    $error = $userID;
                }
            } else {
                $error = "Please enter all required details";
            }
        }

        require_once APP_ROOT . '/views/patient_registration.php';
    }
    
}
