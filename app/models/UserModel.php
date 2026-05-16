<!--clinic/app/models/UserModel-->
<?php
class UserModel
{
    public $db;

    public function __construct()
    {
        $this->db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASS);
    }

    public function authenticate($id, $password, $role)
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE role = :role AND (LOWER(id) = LOWER(:id) OR LOWER(docID) = LOWER(:id) OR LOWER(staffID) = LOWER(:id) OR LOWER(adminID) = LOWER(:id) OR LOWER(patientID) = LOWER(:id))');
        $stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_STR);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $passwordHash = $user['password'];
            $isPasswordCorrect = false;

            if (password_verify(strtoupper($password), $passwordHash)) {
                $isPasswordCorrect = true;
            } else {
                $plainTextPassword = strtolower($password) === strtolower($passwordHash);
                if ($plainTextPassword) {
                    $isPasswordCorrect = true;
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $this->db->prepare('UPDATE users SET password = :password WHERE id = :id');
                    $stmt->bindParam(':password', $hashedPassword);
                    $stmt->bindParam(':id', $user['id']);
                    $stmt->execute();
                }
            }

            if ($isPasswordCorrect) {
                return $user;
            }
        }

        return false;
    }

    public function updatePassword($id, $newPassword)
    {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare('UPDATE users SET password = :password WHERE id = :id');
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function registerUser($name, $mobile, $email, $address, $role)
    {
        $namePart = substr($name, 0, 3);
        $idColumn = $this->getIdColumnByRole($role);

        if ($mobile) {
            $mobilePart = substr($mobile, -3);
            $uniqueID = strtoupper($namePart . $mobilePart);

            $sql = "SELECT COUNT(*) FROM users WHERE name = ? AND mobile = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$name, $mobile]);
            $count = $stmt->fetchColumn();
            if ($count > 0) {
                return "User already exists";
            }
        } else {
            $uniqueID = strtoupper($namePart . '000');
        }

        $sql = "SELECT COUNT(*) FROM users WHERE $idColumn = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$uniqueID]);
        $count = $stmt->fetchColumn();
        if ($count > 0) {
            $uniqueNumber = $this->getNextUniqueNumber($namePart, $mobile ? $mobilePart : '000', $idColumn);
            $uniqueID = strtoupper($namePart . $uniqueNumber);
        }

        $password = password_hash($uniqueID, PASSWORD_DEFAULT);

        $stmt = $this->db->prepare("INSERT INTO users ($idColumn, name, password, email, role, mobile, address) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$uniqueID, $name, $password, $email, $role, $mobile, $address])) {
            return $uniqueID;
        } else {
            return "Error: " . $stmt->errorInfo()[2];
        }
    }

    private function getNextUniqueNumber($prefix, $suffix, $idColumn)
    {
        $sql = "SELECT CAST(SUBSTRING($idColumn, 4) AS UNSIGNED) AS suffix FROM users WHERE SUBSTRING($idColumn, 1, 3) = ? ORDER BY CAST(SUBSTRING($idColumn, 4) AS UNSIGNED) ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$prefix]);
        $existingSuffixes = $stmt->fetchAll(PDO::FETCH_COLUMN);

        $nextUnique = 0;
        $found = false;
        while (!$found) {
            if (!in_array($nextUnique, $existingSuffixes)) {
                $found = true;
                break;
            }
            $nextUnique++;
        }

        if ($nextUnique == $suffix) {
            $nextUnique++;
        }

        return str_pad($nextUnique, 3, '0', STR_PAD_LEFT);
    }

    public function getPatientByID($patient_id)
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE patientID = :patientID');
        $stmt->bindParam(':patientID', $patient_id, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getDoctorByID($doctor_id)
    {
        $stmt = $this->db->prepare('SELECT * FROM doctors WHERE docID = :doctorID');
        $stmt->bindParam(':doctorID', $doctor_id, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    private function getIdColumnByRole($role)
    {
        switch ($role) {
            case 'doctor':
                return 'docID';
            case 'patient':
                return 'patientID';
            case 'admin':
                return 'adminID';
            case 'receptionist':
            case 'lab':
                return 'staffID';
            default:
                return 'id';
        }
    }
    public function updatePatient($patientID, $name, $mobile, $email, $address) {
        $sql = "UPDATE users SET name = :name, mobile = :mobile, email = :email, address = :address WHERE patientID = :patientID";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':mobile', $mobile);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':patientID', $patientID);
        $stmt->execute();
    }

}
