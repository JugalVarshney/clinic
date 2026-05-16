<!--clinic/app/models/PatientModel.php-->

<?php
require_once APP_ROOT . '/config/Database.php';

class PatientModel
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getPatientById($patientID)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE patientID = :patientID");
        $stmt->execute([':patientID' => $patientID]);
        return $stmt->fetch();
    }
    public function getAllPatientsByDoctorId($doctor_id)
    {
        $stmt = $this->db->prepare("SELECT * FROM patients WHERE doctor_id = :doctor_id");
        $stmt->execute([':doctor_id' => $doctor_id]);
        return $stmt->fetchAll();
    }

    public function getClinicInfo() {
        $sql = "SELECT * FROM clinic_info WHERE id = 1 LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function getPrescriptions($patientID) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM prescriptions WHERE patientID = :patientID ORDER BY date DESC");
            $stmt->bindParam(':patientID', $patientID, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception("Error fetching prescriptions: " . $e->getMessage());
        }
    }

    // PatientModel.php
    public function getPatientPrescriptions($patientID) {
        $sql = "SELECT p.prescription_id, p.date, u.name AS doctor_name, p.diagnosis
                FROM prescriptions p
                JOIN users u ON p.docID = u.docID
                WHERE p.patientID = :patientID
                ORDER BY p.date DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':patientID', $patientID);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // PatientModel.php

    public function getPrescriptionById($prescriptionId) {
        $sql = "SELECT p.prescription_id, p.date, p.type, p.patient_name, p.patient_age, p.patient_address, p.diagnosis, p.treatment, p.tests, p.additional_fields, p.signature, 
                    d.drug_name, pd.dosage, pd.frequency, pd.duration, pd.instructions, u.name AS doctor_name
                FROM prescriptions p
                LEFT JOIN prescription_drugs pd ON p.prescription_id = pd.prescriptionID
                LEFT JOIN drugs d ON pd.drugID = d.drugID
                LEFT JOIN users u ON p.docID = u.docID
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


    public function getDoctors() {
        try {
            $stmt = $this->db->prepare("SELECT * FROM doctors ORDER BY name");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception("Error fetching doctors: " . $e->getMessage());
        }
    }

    public function getDocuments($patientID) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM documents WHERE patientID = :patientID ORDER BY date DESC");
            $stmt->bindParam(':patientID', $patientID, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception("Error fetching documents: " . $e->getMessage());
        }
    }
    public function searchDoctors($search) {
        try {
            $searchTerm = '%' . strtolower($search) . '%';
            $query = "
                SELECT u.*, d.specialization
                FROM users u
                JOIN doctors d ON u.docID = d.docID
                WHERE u.role = 'doctor' AND (
                    LOWER(u.docID) LIKE '$searchTerm'
                    OR LOWER(u.mobile) LIKE '$searchTerm'
                    OR LOWER(u.name) LIKE '$searchTerm'
                    OR LOWER(d.specialization) LIKE '$searchTerm'
                )
                ORDER BY u.name
            ";

            $stmt = $this->db->query($query);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            throw new Exception("Database Query Error: " . $e->getMessage());
        }
    }

    public function getDocById($docId)
    {
        $stmt = $this->db->prepare("SELECT users.*, doctors.* FROM users 
                                    JOIN doctors ON users.docID = doctors.docID 
                                    WHERE users.docID = :docID");
        $stmt->execute([':docID' => $docId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAllDoctors() {
        try {
            $query = "
                SELECT u.*, d.specialization
                FROM users u
                JOIN doctors d ON u.docID = d.docID
                WHERE u.role = 'doctor'
                ORDER BY u.name
            ";

            $stmt = $this->db->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception("Database Query Error: " . $e->getMessage());
        }
    }

    // Additional methods as needed
}
?>
