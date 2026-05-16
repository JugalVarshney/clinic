<!--clinic/app/controllers/PatientController.php-->
<?php
require_once APP_ROOT . '/config/config.php';
require_once APP_ROOT . '/models/UserModel.php';
require_once APP_ROOT . '/models/DoctorModel.php';
require_once APP_ROOT . '/models/PatientModel.php';
require_once APP_ROOT . '/models/PrescriptionModel.php';
require_once APP_ROOT . '/models/ChatModel.php';
require_once APP_ROOT . '/models/DocumentModel.php';
class PatientController {
    private $patientModel;

    public function __construct() {
        $this->patientModel = new PatientModel();
    }

    public function dashboard() {
        // This method simply renders the dashboard view
        require_once APP_ROOT . '/views/patient/dashboard.php';
    }

    public function getClinicInfo() {
        $schedule = $this->patientModel->getClinicInfo();
        require_once APP_ROOT . '/views/patient/view_schedule.php';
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
        require_once APP_ROOT . '/views/patient/view_documents.php';
    }


    public function viewPrescriptions() {
        if (!isset($_GET['patientID'])) {
            // Handle error - redirect or show message
            // header('Location: ' . BASE_URL . '/index.php?controller=Auth&action=login');
            exit;
        }

        $patientID = $_GET['patientID'];
        $prescriptions = $this->patientModel->getPatientPrescriptions($patientID);
        
        // Load the view
        require_once APP_ROOT . '/views/patient/view_prescriptions.php';
    }

    public function viewPrescription() {
        if (!isset($_GET['prescriptionID'])) {
            return;
        }
        
        $prescriptionId = $_GET['prescriptionID'];
        $prescription = $this->patientModel->getPrescriptionById($prescriptionId);
        
        if (!$prescription) {
            ob_end_clean();
            return;
        }
        
        $clinicInfo = $this->patientModel->getClinicInfo();
        ob_end_clean();
        // Load TCPDF library
        require_once(APP_ROOT . '/tcpdf/tcpdf.php');
        
        // Create new PDF document
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        
        // Set document information
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor($clinicInfo['name']);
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
        
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="prescription.pdf"');
        // Close and output PDF document
        $pdf->Output('prescription.pdf', 'I');
    }

    public function downloadPrescription() {
        if (!isset($_GET['prescriptionID'])) {
            return;
        }
        
        $prescriptionId = $_GET['prescriptionID'];
        $prescription = $this->patientModel->getPrescriptionById($prescriptionId);
        
        if (!$prescription) {
            ob_end_clean();
            return;
        }
        
        $clinicInfo = $this->patientModel->getClinicInfo();
        ob_end_clean();
        // Load TCPDF library
        require_once(APP_ROOT . '/tcpdf/tcpdf.php');
        
        // Create new PDF document
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        
        // Set document information
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor($clinicInfo['name']);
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
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="prescription.pdf"');
        // Close and output PDF document
        $pdf->Output('prescription.pdf', 'D');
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
    
        // Patient info
        $html .= '<div class="patient-info">';
        $html .= '<p><strong>Patient Name:</strong> ' . htmlspecialchars($prescription['patient_name']) . '</p>';
        $html .= '<p><strong>Patient Age:</strong> ' . htmlspecialchars($prescription['patient_age']) . '</p>';
        $html .= '<p><strong>Patient Address:</strong> ' . htmlspecialchars($prescription['patient_address']) . '</p>';
        $html .= '<p><strong>Date:</strong> ' . htmlspecialchars($prescription['date']) . '</p>';
        $html .= '</div>';
    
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

    public function viewDoctor()
    {
        $patientModel = new PatientModel();
        $docId = $_GET['docID'] ?? null;
        if ($docId) {
                $user =$patientModel->getDocById($docId);
        } else {
            $user = null;
        }
        if ($user) {
            require_once APP_ROOT . '/views/patient/view_profile.php';
        } else {
            header('HTTP/1.0 404 Not Found');
            echo 'User not found';
        }
    }


    public function viewDoctors() {
        $patientModel = new PatientModel();
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $searchResults = [];
        $searchPerformed = false;
        $doctors = [];
        $error = null;
    
        if (!empty($search)) {
            try {
                $searchResults = $patientModel->searchDoctors($search);
                $searchPerformed = true;
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }
    
        
        try {
            $doctors = $patientModel->getAllDoctors();
        } catch (Exception $e) {
            $error = $e->getMessage();
        }
        
    
        require_once APP_ROOT . '/views/patient/view_doctors.php';
    }
    
}
?>