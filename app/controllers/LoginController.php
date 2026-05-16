<!--clinic/app/controllers/LoginController.php-->
<?php
session_start();
require_once APP_ROOT . '/models/UserModel.php';

class LoginController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = isset($_POST['id']) ? $_POST['id'] : null;
            $password = isset($_POST['password']) ? $_POST['password'] : null;
            $role = isset($_POST['role']) ? $_POST['role'] : 'patient';

            if ($id !== null && $password !== null) {
                $user = $this->userModel->authenticate($id, $password, $role);

                if ($user) {
                    session_start();
                    $_SESSION['user'] = $user;

                    switch ($role) {
                        case 'admin':
                            header('Location:'.BASE_URL.'/index.php?controller=Admin&action=dashboard');
                            break;
                        case 'doctor':
                            header('Location:'.BASE_URL.'/index.php?controller=Doctor&action=dashboard');
                            break;
                        case 'lab':
                            header('Location: /lab_dashboard');
                            break;
                        case 'receptionist':
                            header('Location: /receptionist_dashboard');
                            break;
                        case 'patient':
                        default:
                            header('Location:'.BASE_URL.'/index.php?controller=Patient&action=dashboard');
                            break;
                    }
                    exit;
                } else {
                    $error = 'Invalid credentials';
                }
            } else {
                $error = 'Please provide ID and password';
            }
        }

        require_once APP_ROOT . '/views/login.php';
    }

    public function staffLogin()
    {
        require_once APP_ROOT . '/views/staff_login.php';
    }

    public function registerPatient()
    {
        require_once APP_ROOT . '/views/patient_registration.php';
    }

    public function logout() {
        session_start();
        session_unset();
        session_destroy();
        header('Location: ' . BASE_URL . '/index.php?controller=Login&action=login');
        exit;
    }
}
