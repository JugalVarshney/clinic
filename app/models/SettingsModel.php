<!-- clinic/app/models/SettingsModel.php -->
<?php
require_once APP_ROOT . '/config/Database.php';
class SettingsModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getUserById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && $user['role'] == 'doctor') {
            $stmt = $this->db->prepare("SELECT * FROM doctors WHERE docID = :docID");
            $stmt->execute([':docID' => $user['docID']]);
            $doctor = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($doctor) {
                $user = array_merge($user, $doctor);
            }
        }

        return $user ?: [];
    }

    public function getDocId($id)
    {
        $stmt = $this->db->prepare("SELECT docID FROM users WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetchColumn();
    }

    public function getDocById($docId)
    {
        $stmt = $this->db->prepare("SELECT users.*, doctors.* FROM users 
                                    JOIN doctors ON users.docID = doctors.docID 
                                    WHERE users.docID = :docID");
        $stmt->execute([':docID' => $docId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getUserRole($id)
    {
        $stmt = $this->db->prepare("SELECT role FROM users WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $role = $stmt->fetchColumn();    
        return $role;
    }

    public function updateUser($id, $name, $mobile, $email, $address, $password = null) {
        $sql = "UPDATE users SET name = :name, mobile = :mobile, email = :email, address = :address";
        $params = [':name' => $name, ':mobile' => $mobile, ':email' => $email, ':address' => $address, ':id' => $id];

        if ($password) {
            $sql .= ", password = :password";
            $params[':password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $sql .= " WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function updateDoctor($userId, $docId, $name, $mobile, $email, $address, $specialization, $qualifications, $experience, $fees, $image, $password = null) {
        // Start transaction
        $this->db->beginTransaction();

        try {
            // Update users table
            $result1 = $this->updateUser($userId, $name, $mobile, $email, $address, $password);

            // Update doctors table
            $sql = "UPDATE doctors SET name = :name, email = :email, specialization = :specialization, 
                    qualifications = :qualifications, experience = :experience, fees = :fees";
            $params = [
                ':name' => $name, 
                ':email' => $email, 
                ':specialization' => $specialization, 
                ':qualifications' => $qualifications, 
                ':experience' => $experience, 
                ':fees' => $fees,
                ':docID' => $docId
            ];

            if ($image) {
                $sql .= ", image = :image";
                $params[':image'] = $image;
            }

            $sql .= " WHERE docID = :docID";

            $stmt = $this->db->prepare($sql);
            $result2 = $stmt->execute($params);

            if ($result1 && $result2) {
                $this->db->commit();
                return true;
            } else {
                $this->db->rollBack();
                return false;
            }
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }
    private function getUserIdFromDocId($docId)
    {
        $stmt = $this->db->prepare("SELECT id FROM users WHERE docID = :docID");
        $stmt->execute([':docID' => $docId]);
        return $stmt->fetchColumn();
    }
}