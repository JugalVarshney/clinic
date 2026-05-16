<!--clinic/app/models/DoctorModel.php-->
<?php

require_once APP_ROOT . '/config/Database.php';

class DoctorModel
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getAllPatientsByDoctorId($doctor_id)
    {
        $stmt = $this->db->prepare("SELECT * FROM patients WHERE doctor_id = :doctor_id");
        $stmt->execute([':doctor_id' => $doctor_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPrescriptionsByDoctorId($doctor_id)
    {
        $stmt = $this->db->prepare("SELECT * FROM prescriptions WHERE doctor_id = :doctor_id ORDER BY created_at DESC");
        $stmt->execute([':doctor_id' => $doctor_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTestRequestsByDoctorId($doctor_id)
    {
        $stmt = $this->db->prepare("SELECT * FROM test_requests WHERE doctor_id = :doctor_id ORDER BY created_at DESC");
        $stmt->execute([':doctor_id' => $doctor_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getChatsByUserId($doctor_id)
    {
        $stmt = $this->db->prepare("SELECT * FROM chats WHERE doctor_id = :doctor_id ORDER BY created_at DESC");
        $stmt->execute([':doctor_id' => $doctor_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDocumentsByUserId($doctor_id)
    {
        $stmt = $this->db->prepare("SELECT * FROM documents WHERE doctor_id = :doctor_id ORDER BY created_at DESC");
        $stmt->execute([':doctor_id' => $doctor_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function searchUsers($search) {
        try {
            // Sanitize and prepare the search term
            $searchTerm = '%' . strtolower($search) . '%';
            $query = "
                SELECT * FROM users 
                WHERE role = 'patient' AND (
                    LOWER(patientID) LIKE  '$searchTerm'
                    OR LOWER(mobile) LIKE '$searchTerm' 
                    OR LOWER(name) LIKE '$searchTerm'
                )
                ORDER BY name
            ";
    
            // Execute the query
            $stmt = $this->db->query($query);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception("Database Query Error: " . $e->getMessage());
        }
    }
    
    public function getPrescriptionById($prescriptionId) {
        $sql = "SELECT p.prescription_id, p.date, p.type, p.patient_name, p.patient_age, p.patient_address, p.diagnosis, p.treatment, p.tests, p.additional_fields, p.signature, 
                       d.drug_name, pd.dosage, pd.frequency, pd.duration, pd.instructions
                FROM prescriptions p
                LEFT JOIN prescription_drugs pd ON p.prescription_id = pd.prescriptionID
                LEFT JOIN drugs d ON pd.drugID = d.drugID
                WHERE p.prescription_id = :prescriptionId";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':prescriptionId', $prescriptionId);
        $stmt->execute();
        
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (empty($results)) {
            return null;
        }
        
        $prescription = [
            'prescription_id' => $results[0]['prescription_id'],
            'date' => $results[0]['date'],
            'type' => $results[0]['type'],
            'patient_name' => $results[0]['patient_name'],
            'patient_age' => $results[0]['patient_age'],
            'patient_address' => $results[0]['patient_address'],
            'diagnosis' => $results[0]['diagnosis'],
            'treatment' => $results[0]['treatment'],
            'tests' => $results[0]['tests'],
            'additional_fields' => $results[0]['additional_fields'],
            'signature' => $results[0]['signature'],
            'drugs' => []
        ];
        
        foreach ($results as $row) {
            if (!empty($row['drug_name'])) {
                $prescription['drugs'][] = [
                    'drug_name' => $row['drug_name'] ?? 'Unknown',
                    'dosage' => $row['dosage'] ?? 'Not specified',
                    'frequency' => $row['frequency'] ?? 'Not specified',
                    'duration' => $row['duration'] ?? 'Not specified',
                    'instructions' => $row['instructions'] ?? 'None'
                ];
            }
        }
        
        return $prescription;
    }
    
    public function getClinicInfo() {
        $sql = "SELECT * FROM clinic_info WHERE id = 1 LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

?>
