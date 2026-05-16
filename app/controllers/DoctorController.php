<?php
require_once APP_ROOT . '/models/UserModel.php';
require_once APP_ROOT . '/models/DoctorModel.php';
require_once APP_ROOT . '/models/PatientModel.php';
require_once APP_ROOT . '/models/PrescriptionModel.php';
require_once APP_ROOT . '/models/ChatModel.php';
require_once APP_ROOT . '/models/DocumentModel.php';

class DoctorController
{
    public function __construct(){
        session_start();
    }

    private function ensureDoctorSession()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'doctor') {
            echo "Access denied.";
            exit;
        }
    }

    public function dashboard()
    {
        $this->ensureDoctorSession();
        require_once APP_ROOT . '/views/doctor/dashboard.php';
    }

    public function registerPatient()
    {
        $this->ensureDoctorSession();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'];
            $mobile = $_POST['mobile'];
            $email = $_POST['email'];
            $address = $_POST['address'];

            $userModel = new UserModel();
            $patientID = $userModel->registerUser($name, $mobile, $email, $address, 'patient');

            if ($patientID) {
                header('Location: ' . BASE_URL . '/index.php?controller=Doctor&action=viewPatient&patientID=' . $patientID);
            } else {
                $error = 'Error registering patient';
                require_once APP_ROOT . '/views/doctor/register_patient.php';
            }
        } else {
            require_once APP_ROOT . '/views/doctor/register_patient.php';
        }
    }

    public function viewPatient() {
    $this->ensureDoctorSession();
    $patient_id = isset($_GET['patientID']) ? $_GET['patientID'] : null;

    if (!$patient_id) {
        header('Location: ' . BASE_URL . '/index.php?controller=Doctor&action=dashboard');
        exit;
    }

    $userModel = new UserModel();
    $prescriptionModel = new PrescriptionModel();

    $patient = $userModel->getPatientByID($patient_id);
    if (!$patient) {
        echo "Patient not found.";
        exit;
    }

    $prescriptions = $prescriptionModel->getPrescriptionsWithDrugsByPatientID($patient_id);

    require_once APP_ROOT . '/views/doctor/view_patient.php';
}

    

    private function validatePrescriptionForm($data)
    {
        if (!isset($data['date']) || empty($data['date'])) {
            return false;
        }
        if (!isset($data['drugs']) || !is_array($data['drugs'])) {
            return false;
        }
        return true;
    }

    public function createPrescription() {
        $this->ensureDoctorSession();
        $doctor_id = $_SESSION['user']['docID'];
        $patient_id = isset($_GET['patientID']) ? $_GET['patientID'] : null;
    
        $prescriptionModel = new PrescriptionModel();
        $userModel = new UserModel();
    
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $formData = $_POST;
            if ($this->validatePrescriptionForm($formData)) {
                // Collect drug data
                $drugs = isset($formData['drugs']) ? $formData['drugs'] : [];
    
                // Validate and filter drugs array
                $filteredDrugs = array_filter($drugs, function($drug) {
                    return !empty($drug['drug_name']); // Ensure drug_name is not empty
                });
    
                $prescriptionID = $prescriptionModel->createPrescription(
                    $doctor_id,
                    $patient_id,
                    $formData['date'],
                    'RX',
                    $formData['patient_name'],
                    $formData['patient_age'],
                    $formData['patient_address'],
                    $formData['diagnosis'],
                    $formData['treatment'],
                    $formData['tests'],    
                    $formData['additional_fields'],
                    $formData['signature']
                );
    
                foreach ($filteredDrugs as $drug) {
                    $drug_name = $drug['drug_name'];
                    $dosage = $drug['dosage'] ?? null;
                    $frequency = $drug['frequency'] ?? null;
                    $duration = $drug['duration'] ?? null;
                    $instructions = $drug['instructions'] ?? null;
    
                    $drugID = $prescriptionModel->getOrCreateDrug($drug_name);
                    if ($drugID === null) {
                        error_log('Error: Drug ID is null for drug name: ' . $drug_name);
                        throw new Exception('Drug ID is null for drug name: ' . $drug_name);
                    }
    
                    $prescriptionModel->addDrugToPrescription($prescriptionID, $drugID, $dosage, $frequency, $duration, $instructions);
                }
    
                header('Location: ' . BASE_URL . '/index.php?controller=Doctor&action=viewPatient&patientID=' . $patient_id);
                exit;
            } else {
                echo "Invalid form data.";
                exit;
            }
        } else {
            $patient = $userModel->getPatientByID($patient_id);
            $doctor = $userModel->getDoctorByID($doctor_id);
            require_once APP_ROOT . '/views/doctor/create_prescription.php';
        }
    }
    public function updatePatient() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $patientID = $_POST['patientID'];
            $name = $_POST['name'];
            $mobile = $_POST['mobile'];
            $email = $_POST['email'];
            $address = $_POST['address'];

            $userModel = new UserModel();
            $userModel->updatePatient($patientID, $name, $mobile, $email, $address);

            header('Location: ' . BASE_URL . '/index.php?controller=Doctor&action=viewPatient&patientID=' . $patientID);
            exit;
        }
    }

    // Method to update prescription
    public function updatePrescription() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $prescriptionID = $_POST['prescription_id'];
            $date = $_POST['date'];
            $type = $_POST['type'];
            $diagnosis = $_POST['diagnosis'];
            $treatment = $_POST['treatment'];
            $tests = $_POST['tests'];
            $additional_fields = $_POST['additional_fields'];
            $signature = $_POST['signature'];
            $drugs = isset($_POST['drugs']) ? $_POST['drugs'] : [];

            // Ensure that drugs array is filtered to prevent empty drug entries
            $filteredDrugs = array_filter($drugs, function($drug) {
                return !empty($drug['drugID']);
            });

            $prescriptionModel = new PrescriptionModel();
            $prescriptionModel->updatePrescription($prescriptionID, $date, $type, $diagnosis, $treatment, $tests, $additional_fields, $signature, $drugs);

            // Redirect back to the patient view page
            $patientID = $_GET['patientID']; // Ensure this is passed correctly from your view
            header('Location: ' . BASE_URL . '/index.php?controller=Doctor&action=viewPatient&patientID=' . $patientID);
            exit;
        }
    }
    
    public function viewDocuments() {
        $documentModel = new DocumentModel();

        if (!isset($_GET['patientID'])) {
            // Handle error - no patient ID provided
            echo "Error: No patient ID provided";
            return;
        }

        $patientID = $_GET['patientID'];

        // Handle file upload
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['document'])) {
            $targetDir = APP_ROOT . '/uploads/documents/';
            $uniqueFileName = time() . '_' . basename($_FILES['document']['name']);
            $targetFile = $targetDir . $uniqueFileName;
            if (move_uploaded_file($_FILES['document']['tmp_name'], $targetFile)) {
                $documentName = $_FILES['document']['name'];
                $documentPath = $uniqueFileName;
                $uploadedBy = $_SESSION['user']['id']; // Assuming user_id is stored in session
                $documentModel->uploadDocument($documentName, $documentPath, $uploadedBy, $patientID);
            }
        }

        // Handle file deletion
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_document_id'])) {
            $documentID = $_POST['delete_document_id'];
            // You'll need to add a method to get a single document and delete it
            $documentModel = new DocumentModel();
            $document = $documentModel->getDocumentById($documentID);
            
            if ($document) {
                $filePath = APP_ROOT . '/uploads/documents/' . $document['document_path'];
                // Delete the file
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
                // Delete the document record from the database
                $documentModel->deleteDocument($documentID);
            }
        }

        // Retrieve documents for the patient
        $documents = $documentModel->getDocumentsByPatient($patientID);

        $data = [
            'documents' => $documents,
            'patientID' => $patientID
        ];
        require_once APP_ROOT . '/views/doctor/view_documents.php';
    }

    public function getDrugSuggestions() {
        ob_clean(); // Clear any previous output
        header('Content-Type: application/json'); // Set the correct content type

        if (!isset($_GET['term'])) {
            echo json_encode([]);
            exit;
        }

        $term = $_GET['term'];
        $prescriptionModel = new PrescriptionModel();
        $suggestions = $prescriptionModel->getDrugSuggestions($term);
        
        echo json_encode($suggestions);
        exit;
    }

    public function searchUsers() {
        $doctorModel= new DoctorModel();
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $searchResults = [];
        $searchPerformed = false;

        if (!empty($search)) {
            try {
                $searchResults = $doctorModel->searchUsers($search);
                $searchPerformed = true;
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }

        require_once APP_ROOT.'/views/doctor/dashboard.php';
    }

    public function deletePrescription() {
        // Check if the prescription ID is set
        if (isset($_POST['prescription_id'])) {
            $prescriptionID = $_POST['prescription_id'];

            try {
                // Prepare SQL statements to delete the prescription and associated drugs
                $db = new Database();

                // Delete from prescription_drugs first due to foreign key constraint
                $stmtDrugs = $db->prepare("DELETE FROM prescription_drugs WHERE prescriptionID = :prescriptionID");
                $stmtDrugs->bindParam(':prescriptionID', $prescriptionID);
                $stmtDrugs->execute();

                // Then delete from prescriptions
                $stmtPrescriptions = $db->prepare("DELETE FROM prescriptions WHERE prescription_id = :prescriptionID");
                $stmtPrescriptions->bindParam(':prescriptionID', $prescriptionID);
                $stmtPrescriptions->execute();

                // Redirect to the view_patient page
                header('Location: ' . BASE_URL . '/index.php?controller=Doctor&action=viewPatient&id=' . $_POST['patientID']);
                exit;
            } catch (PDOException $e) {
                echo "Error: " . $e->getMessage();
            }
        } else {
            echo "Error: Prescription ID not provided.";
        }
    }
    public function printPrescription() {
        if (!isset($_POST['prescription_id'])) {
            // Handle error - redirect or show message
            return;
        }
        $doctorModel=new DoctorModel();
        $prescriptionId = $_POST['prescription_id'];
        $prescription = $doctorModel->getPrescriptionById($prescriptionId);
        
        if (!$prescription) {
            // Handle error - prescription not found
            ob_end_clean();
            return;
        }
        
        $clinicInfo = $doctorModel->getClinicInfo();
        ob_end_clean();
        // Load TCPDF library
        require_once(APP_ROOT . '/tcpdf/tcpdf.php');
        
        // Create new PDF document
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        
        // Set document information
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor('Your Clinic Name');
        $pdf->SetTitle('Prescription');
        $pdf->SetSubject('Patient Prescription');
        
        // Remove default header/footer
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        
        // Add a page
        $pdf->AddPage();
        
        // HTML for the prescription
        $html = $this->generatePrescriptionHTML($prescription, $clinicInfo);
        
        // Output the HTML content
        $pdf->writeHTML($html, true, false, true, false, '');
        
        // Close and output PDF document
        $pdf->Output('prescription.pdf', 'I');
    }
    
    private function generatePrescriptionHTML($prescription, $clinicInfo) {
        // Generate HTML for the prescription
        $html = '<style>
            .header { border-bottom: 1px solid #000; padding-bottom: 10px; margin-bottom: 20px; text-align: center; }
            .header h1 { margin-bottom: 5px; }
            .contact-info { margin-top: 5px; }
            .patient-info { margin-top: 40px; }
            table { width: 100%; border-collapse: collapse; }
            th, td { border: 1px solid #000; padding: 5px; }
        </style>';
    
        // Header with clinic info
        $html .= '<div class="header">';
        $html .= '<h1>' . htmlspecialchars($clinicInfo['name']) . '</h1>';
        if (!empty($clinicInfo['address'])) {
            $html .= '<p>' . htmlspecialchars($clinicInfo['address']) . '</p>';
        }
        $html .= '<p class="contact-info">';
        $contactInfo = [];
        if (!empty($clinicInfo['phone'])) $contactInfo[] = 'Phone: ' . htmlspecialchars($clinicInfo['phone']);
        if (!empty($clinicInfo['email'])) $contactInfo[] = 'Email: ' . htmlspecialchars($clinicInfo['email']);
        $html .= implode(' | ', $contactInfo);
        $html .= '</p></div>';
    
        // Patient info with additional margin
        $html .= '<div class="patient-info">';
        $html .= '<p><strong>Patient Name:</strong> ' . htmlspecialchars($prescription['patient_name']) . '</p>';
        $html .= '<p><strong>Patient Age:</strong> ' . htmlspecialchars($prescription['patient_age']) . '</p>';
        $html .= '<p><strong>Patient Address:</strong> ' . htmlspecialchars($prescription['patient_address']) . '</p>';
        $html .= '<p><strong>Date:</strong> ' . htmlspecialchars($prescription['date']) . '</p>';
        $html .= '</div>';
    
        // RX
        if (!empty($prescription['type'])) {
            $html .= '<p><strong>' . htmlspecialchars($prescription['type']) . '</strong></p>';
        }
    
        // Prescription details
        $fields = [
            'Diagnosis' => 'diagnosis',
            'Treatment' => 'treatment',
            'Tests' => 'tests'
        ];
    
        foreach ($fields as $label => $field) {
            if (!empty($prescription[$field])) {
                $html .= '<p><strong>' . $label . ':</strong> ' . htmlspecialchars($prescription[$field]) . '</p>';
            }
        }
    
        // Prescribed Drugs
        if (!empty($prescription['drugs'])) {
            $html .= '<h3>Prescribed Drugs</h3>';
            $html .= '<table>
                <tr>
                    <th>Drug Name</th>
                    <th>Dosage</th>
                    <th>Frequency</th>
                    <th>Duration</th>
                    <th>Instructions</th>
                </tr>';
    
            foreach ($prescription['drugs'] as $drug) {
                $html .= '<tr>';
                foreach (['drug_name', 'dosage', 'frequency', 'duration', 'instructions'] as $field) {
                    $html .= '<td>' . (!empty($drug[$field]) ? htmlspecialchars($drug[$field]) : '') . '</td>';
                }
                $html .= '</tr>';
            }
    
            $html .= '</table>';
        }
    
        // Additional Instructions and Signature
        if (!empty($prescription['additional_fields'])) {
            $html .= '<p><strong>Additional Instructions:</strong> ' . htmlspecialchars($prescription['additional_fields']) . '</p>';
        }
        if (!empty($prescription['signature'])) {
            $html .= '<p><strong>Doctor\'s Signature:</strong> ' . htmlspecialchars($prescription['signature']) . '</p>';
        }
    
        return $html;
    }
    
    
    public function notifications()
    {
        $this->ensureDoctorSession();
        require_once APP_ROOT . '/views/doctor/notifications.php';
    }
}
?>
