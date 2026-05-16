<!--clinic/app/models/PrescriptionModel.php
<?php
class PrescriptionModel
{
    private $db;

    public function __construct()
    {
        $this->db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASS);
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function createPrescription(
        $docID = null,
        $patientID = null,
        $date = null,
        $type = null,
        $patient_name = null,
        $patient_age = null,
        $patient_address = null,
        $diagnosis = null,
        $treatment = null,
        $tests = null,
        $additional_fields = null,
        $signature = null
    ) {
        try {
            // Start transaction
            $this->db->beginTransaction();

            // Insert prescription
            $sql = "INSERT INTO prescriptions (docID, patientID, date, type,  patient_name, patient_age, patient_address, diagnosis, treatment, tests, additional_fields, signature) 
                    VALUES (:docID, :patientID, :date, :type, :patient_name, :patient_age, :patient_address, :diagnosis, :treatment, :tests, :additional_fields, :signature)";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':docID', $docID);
            $stmt->bindParam(':patientID', $patientID);
            $stmt->bindParam(':date', $date);
            $stmt->bindParam(':type', $type);
            $stmt->bindParam(':patient_name', $patient_name);
            $stmt->bindParam(':patient_age', $patient_age);
            $stmt->bindParam(':patient_address', $patient_address);
            $stmt->bindParam(':diagnosis', $diagnosis);
            $stmt->bindParam(':treatment', $treatment);
            $stmt->bindParam(':tests', $tests);
            $stmt->bindParam(':additional_fields', $additional_fields);
            $stmt->bindParam(':signature', $signature);
            $stmt->execute();

            // Get last inserted prescription ID
            $prescriptionID = $this->db->lastInsertId();

            // Commit transaction
            $this->db->commit();

            return $prescriptionID;

        } catch (PDOException $e) {
            // Rollback transaction in case of error
            $this->db->rollback();
            throw $e;
        } catch (Exception $e) {
            // Catch other exceptions and rollback
            $this->db->rollback();
            throw $e;
        }
    }
    public function getDrugSuggestions($term) {
        $term = '%' . $term . '%';
        $stmt = $this->db->prepare("SELECT drug_name FROM drugs WHERE drug_name LIKE :term LIMIT 10");
        $stmt->bindParam(':term', $term);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    // Method to add a single drug to a prescription
    public function addDrugToPrescription($prescriptionID, $drugID, $dosage, $frequency, $duration, $instructions) {
        try {
            if (is_null($drugID)) {
                throw new Exception('Drug ID is null');
            }

            $sql = "INSERT INTO prescription_drugs (prescriptionID, drugID, dosage, frequency, duration, instructions) 
                    VALUES (:prescriptionID, :drugID, :dosage, :frequency, :duration, :instructions)";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':prescriptionID', $prescriptionID);
            $stmt->bindParam(':drugID', $drugID);
            $stmt->bindParam(':dosage', $dosage);
            $stmt->bindParam(':frequency', $frequency);
            $stmt->bindParam(':duration', $duration);
            $stmt->bindParam(':instructions', $instructions);
            $stmt->execute();
        } catch (PDOException $e) {
            throw $e;
        }
    }

    public function getOrCreateDrug($drug_name) {
        $stmt = $this->db->prepare('SELECT drugID FROM drugs WHERE drug_name = :name');
        $stmt->bindParam(':name', $drug_name);
        $stmt->execute();
        $drug = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($drug) {
            return $drug['drugID'];
        } else {
            $stmt = $this->db->prepare('INSERT INTO drugs (drug_name) VALUES (:name)');
            $stmt->bindParam(':name', $drug_name);
            $stmt->execute();
            return $this->db->lastInsertId();
        }
    }

    public function getPrescriptionsWithDrugsByPatientID($patientID) {
        $sql = "SELECT p.prescription_id, p.date, p.type, p.diagnosis, p.treatment, p.tests, p.additional_fields, p.signature, 
                       d.drug_name, pd.dosage, pd.frequency, pd.duration, pd.instructions
                FROM prescriptions p
                LEFT JOIN prescription_drugs pd ON p.prescription_id = pd.prescriptionID
                LEFT JOIN drugs d ON pd.drugID = d.drugID
                WHERE p.patientID = :patientID";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':patientID', $patientID);
        $stmt->execute();
        
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
        $prescriptions = [];
        foreach ($results as $row) {
            $prescriptionID = $row['prescription_id'];
    
            if (!isset($prescriptions[$prescriptionID])) {
                $prescriptions[$prescriptionID] = [
                    'date' => $row['date'],
                    'type' => $row['type'],
                    'diagnosis' => $row['diagnosis'],
                    'treatment' => $row['treatment'],
                    'tests' => $row['tests'],
                    'additional_fields' => $row['additional_fields'],
                    'signature' => $row['signature'],
                    'drugs' => []
                ];
            }
    
            if (!empty($row['drug_name'])) {
                $prescriptions[$prescriptionID]['drugs'][] = [
                    'drug_name' => $row['drug_name'] ?? 'Unknown',
                    'dosage' => $row['dosage'] ?? 'Not specified',
                    'frequency' => $row['frequency'] ?? 'Not specified',
                    'duration' => $row['duration'] ?? 'Not specified',
                    'instructions' => $row['instructions'] ?? 'None'
                ];
            }
        }
    
        return array_values($prescriptions);
    }
    public function updatePrescription($prescriptionID, $date, $type, $diagnosis, $treatment, $tests, $additional_fields, $signature, $drugs)
{
    try {
        // Start transaction
        $this->db->beginTransaction();

        $sql = "UPDATE prescriptions 
                SET date = :date, type = :type, diagnosis = :diagnosis, treatment = :treatment, tests = :tests, 
                    additional_fields = :additional_fields, signature = :signature 
                WHERE prescription_id = :prescriptionID";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':date', $date);
        $stmt->bindParam(':type', $type);
        $stmt->bindParam(':diagnosis', $diagnosis);
        $stmt->bindParam(':treatment', $treatment);
        $stmt->bindParam(':tests', $tests);
        $stmt->bindParam(':additional_fields', $additional_fields);
        $stmt->bindParam(':signature', $signature);
        $stmt->bindParam(':prescriptionID', $prescriptionID);
        $stmt->execute();

        // First, delete all existing prescription drugs for this prescription
        $deleteSql = "DELETE FROM prescription_drugs WHERE prescriptionID = :prescriptionID";
        $deleteStmt = $this->db->prepare($deleteSql);
        $deleteStmt->bindParam(':prescriptionID', $prescriptionID);
        $deleteStmt->execute();

        // Update or insert drugs
        foreach ($drugs as $drug) {
            // Check if the drug exists in the drugs table
            $checkDrugSql = "SELECT drugID FROM drugs WHERE drug_name = :drug_name";
            $checkDrugStmt = $this->db->prepare($checkDrugSql);
            $checkDrugStmt->bindParam(':drug_name', $drug['drug_name']);
            $checkDrugStmt->execute();
            $existingDrug = $checkDrugStmt->fetch(PDO::FETCH_ASSOC);

            if (!$existingDrug) {
                // If the drug doesn't exist, insert it
                $insertDrugSql = "INSERT INTO drugs (drug_name) VALUES (:drug_name)";
                $insertDrugStmt = $this->db->prepare($insertDrugSql);
                $insertDrugStmt->bindParam(':drug_name', $drug['drug_name']);
                $insertDrugStmt->execute();
                $drugID = $this->db->lastInsertId();
            } else {
                $drugID = $existingDrug['drugID'];
            }

            // Now insert the prescription drug
            $sql = "INSERT INTO prescription_drugs (prescriptionID, drugID, dosage, frequency, duration, instructions) 
                    VALUES (:prescriptionID, :drugID, :dosage, :frequency, :duration, :instructions)";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':prescriptionID', $prescriptionID);
            $stmt->bindParam(':drugID', $drugID);
            $stmt->bindParam(':dosage', $drug['dosage']);
            $stmt->bindParam(':frequency', $drug['frequency']);
            $stmt->bindParam(':duration', $drug['duration']);
            $stmt->bindParam(':instructions', $drug['instructions']);
            $stmt->execute();
        }

        // Commit transaction
        $this->db->commit();
    } catch (PDOException $e) {
        // Rollback transaction in case of error
        $this->db->rollback();
        throw $e;
    } catch (Exception $e) {
        // Catch other exceptions and rollback
        $this->db->rollback();
        throw $e;
    }
}

    public function getPrescriptionsByPatientId($patient_id)
    {
        $stmt = $this->db->prepare('SELECT * FROM prescriptions WHERE patientID = :patient_id');
        $stmt->bindParam(':patient_id', $patient_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
