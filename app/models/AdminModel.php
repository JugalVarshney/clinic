<!--clinic/app/models/AdminModel.php-->
<?php
require_once APP_ROOT . '/config/Database.php';

class AdminModel
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    private function getIdColumnByRole($role)
    {
        switch ($role) {
            case 'doctor':
                return 'docID';
            case 'patient':
                return 'patientID';
            case 'lab':
            case 'receptionist':
            case 'admin':
                return 'staffID';
            default:
                throw new Exception('Invalid role');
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

    public function addUser($name, $mobile, $email, $address, $role, $specialization = null, $qualifications = null, $experience = null, $fees = null, $image = null)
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
    
        try {
            $this->db->beginTransaction();
    
            $stmt = $this->db->prepare("INSERT INTO users ($idColumn, name, password, email, role, mobile, address) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$uniqueID, $name, $password, $email, $role, $mobile, $address]);
    
            // If the role is doctor, insert into doctors table
            if ($role == 'doctor') {
                $stmt = $this->db->prepare("INSERT INTO doctors (docID, name, email, specialization, qualifications, experience, fees, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$uniqueID, $name, $email, $specialization, $qualifications, $experience, $fees, $image]);
            }
    
            $this->db->commit();
            return $uniqueID;
        } catch (PDOException $e) {
            $this->db->rollBack();
            if ($e->getCode() == 23000) { // Duplicate entry error code
                return 'Error: Duplicate entry for ' . ($e->errorInfo[2]);
            }
            return 'Error: ' . $e->getMessage();
        }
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
    

    public function deleteUser($id)
    {
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("SELECT role, docID FROM users WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user['role'] == 'doctor') {
                $stmt = $this->db->prepare("DELETE FROM doctors WHERE docID = :docID");
                $stmt->execute([':docID' => $user['docID']]);
            }

            $stmt = $this->db->prepare("DELETE FROM users WHERE id = :id");
            $stmt->execute([':id' => $id]);

            $stmt=$this->db->prepare("DELETE FROM chat_messages WHERE id=:id");
            $stmt->execute([':id' => $id]);
            $this->db->commit();
            return true;
        } catch (PDOException $e) {
            $this->db->rollBack();
            return 'Error: ' . $e->getMessage();
        }
    }

    public function getAllUsers()
    {
        $stmt = $this->db->query("SELECT * FROM users ORDER BY role, name");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function updateUser($id, $name, $mobile, $email, $address)
    {
        $stmt = $this->db->prepare("UPDATE users SET name = ?, mobile = ?, email = ?, address = ? WHERE id = ?");
        return $stmt->execute([$name, $mobile, $email, $address, $id]);
    }

    public function updateDoctor($docId, $name, $mobile, $email, $address, $specialization, $qualifications, $experience, $fees, $image)
    {
        // Update users table
        $stmt = $this->db->prepare("UPDATE users SET name = ?, mobile = ?, email = ?, address = ? WHERE docID = ?");
        $stmt->execute([$name, $mobile, $email, $address, $docId]);
    
        // Update doctors table
        $sql = "UPDATE doctors SET name = ?, email = ?, specialization = ?, qualifications = ?, experience = ?, fees = ?";
        $params = [$name, $email, $specialization, $qualifications, $experience, $fees];
    
        if ($image) {
            $sql .= ", image = ?";
            $params[] = $image;
        }
    
        $sql .= " WHERE docID = ?";
        $params[] = $docId;
    
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
    

    public function getClinicInfo() {
        $sql = "SELECT * FROM clinic_info WHERE id = 1 LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateClinicInfo($data) {
        $sql = "UPDATE clinic_info SET name = :name, address = :address, phone = :phone, email = :email, notice = :notice, doctors_schedule_photo_path = :doctors_schedule_photo_path WHERE id = 1";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':name' => $data['name'],
            ':address' => $data['address'],
            ':phone' => $data['phone'],
            ':email' => $data['email'],
            ':notice' => $data['notice'],
            ':doctors_schedule_photo_path' => $data['doctors_schedule_photo_path']
        ]);
    }

    public function setClinicInfo($data) {
        $sql = "INSERT INTO clinic_info (name, address, phone, email, notice, doctors_schedule_photo_path) VALUES (:name, :address, :phone, :email, :notice, :doctors_schedule_photo_path)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':name' => $data['name'],
            ':address' => $data['address'],
            ':phone' => $data['phone'],
            ':email' => $data['email'],
            ':notice' => $data['notice'],
            ':doctors_schedule_photo_path' => $data['doctors_schedule_photo_path']
        ]);
    }
    public function searchUsers($search) {
        try {
            // Sanitize and prepare the search term
            $searchTerm = '%' . strtolower($search) . '%';
            $query = "
                SELECT * FROM users 
                WHERE LOWER(docID) LIKE '$searchTerm' 
                OR LOWER(adminID) LIKE '$searchTerm' 
                OR LOWER(patientID) LIKE '$searchTerm' 
                OR LOWER(mobile) LIKE '$searchTerm' 
                OR LOWER(name) LIKE '$searchTerm' 
                ORDER BY role, name
            ";
    
            // Execute the query
            $stmt = $this->db->query($query);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception("Database Query Error: " . $e->getMessage());
        }
    }
    
}

?>
