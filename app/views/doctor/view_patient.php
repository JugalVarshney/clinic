<!--clinic/app/views/view_patient.php-->
<?php
if (!defined('APP_ROOT')) {
    require_once '../../config/config.php'; 
}
require_once APP_ROOT . '/config/config.php';
require_once APP_ROOT . '/config/Database.php';
require_once APP_ROOT . '/views/partials/header.php';

// Create database connection
$db = new Database();
$prescriptions = [];
if (isset($patient['patientID'])) {
    $patientID = $patient['patientID'];
    
    try {
        $sql = "SELECT p.prescription_id, p.date, p.type, p.diagnosis, p.treatment, p.tests, p.additional_fields, p.signature, 
                       d.drug_name, pd.dosage, pd.frequency, pd.duration, pd.instructions
                FROM prescriptions p
                LEFT JOIN prescription_drugs pd ON p.prescription_id = pd.prescriptionID
                LEFT JOIN drugs d ON pd.drugID = d.drugID
                WHERE p.patientID = :patientID";
        
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':patientID', $patientID);
        $stmt->execute();
        
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
        foreach ($results as $row) {
            $prescriptionID = $row['prescription_id'];
    
            if (!isset($prescriptions[$prescriptionID])) {
                $prescriptions[$prescriptionID] = [
                    'prescription_id' => $prescriptionID,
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
        
        $prescriptions = array_values($prescriptions);
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        return;
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Patient</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- jQuery UI CSS -->
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- jQuery UI -->
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .hidden {
            display: none;
        }
        .toggle-button {
            cursor: pointer;
            color: blue;
            text-decoration: underline;
        }
        .prescription {
            margin-bottom: 20px;
        }
        .divider {
            border-bottom: 1px solid #ccc;
            margin: 20px 0;
        }
        .drug-entry {
            margin-bottom: 10px;
        }
    </style>
    <script>
        function toggleVisibility(id) {
            var element = document.getElementById(id);
            element.classList.toggle('hidden');
        }

        function printPrescription(prescriptionID) {
            const elementToPrint = document.getElementById('prescription_' + prescriptionID);
            const newWindow = window.open('', '', 'height=600,width=800');
            newWindow.document.write('<html><head><title>Print Prescription</title>');
            newWindow.document.write('</head><body>');
            newWindow.document.write(elementToPrint.innerHTML);
            newWindow.document.write('</body></html>');
            newWindow.document.close();
            newWindow.print();
        }

        // function deleteDrug(button) {
        //     button.closest('.drug-entry').remove();
        // }
    </script>
</head>
<body>
<div class="container mt-5">
    <h1 class= 'text-center'>Patient Details</h1>
    <div class="mb-3">
        <p><strong>ID:</strong> <?php echo htmlspecialchars($patient['patientID'], ENT_QUOTES, 'UTF-8'); ?></p>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($patient['name'], ENT_QUOTES, 'UTF-8'); ?></p>
        <p><strong>Mobile:</strong> <?php echo htmlspecialchars($patient['mobile'], ENT_QUOTES, 'UTF-8'); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($patient['email'], ENT_QUOTES, 'UTF-8'); ?></p>
        <p><strong>Address:</strong> <?php echo htmlspecialchars($patient['address'], ENT_QUOTES, 'UTF-8'); ?></p>
        <button class="btn btn-primary" onclick="toggleVisibility('editPatientForm')">Edit Details</button>
    </div>

    <!-- Edit Patient Form -->
    <div id="editPatientForm" class="hidden mb-5">
        <h2>Edit Patient Details</h2>
        <form action="<?php echo htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8'); ?>/index.php?controller=Doctor&action=updatePatient" method="POST">
            <input type="hidden" name="patientID" value="<?php echo htmlspecialchars($patient['patientID'], ENT_QUOTES, 'UTF-8'); ?>">
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($patient['name'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="form-group">
                <label for="mobile">Mobile:</label>
                <input type="text" class="form-control" id="mobile" name="mobile" value="<?php echo htmlspecialchars($patient['mobile'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($patient['email'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="form-group">
                <label for="address">Address:</label>
                <input type="text" class="form-control" id="address" name="address" value="<?php echo htmlspecialchars($patient['address'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <button type="submit" class="btn btn-success">Update Details</button>
        </form>
    </div>

    <h2 class='text-center'>Prescriptions</h2>
    <?php
    // Check if $prescriptions is set and is an array
    if (isset($prescriptions) && is_array($prescriptions)): 
        usort($prescriptions, function($a, $b) {
            return strtotime($b['date']) - strtotime($a['date']);
        });
        foreach ($prescriptions as $index => $prescription): 
            // Check if $prescription is an array
            if (is_array($prescription)):
    ?>
            <div class="prescription">
                <p><strong>Date:</strong> <?php echo htmlspecialchars($prescription['date'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Type:</strong> <?php echo htmlspecialchars($prescription['type'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Diagnosis:</strong> <?php echo htmlspecialchars($prescription['diagnosis'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Treatment:</strong> <?php echo htmlspecialchars($prescription['treatment'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Tests:</strong> <?php echo htmlspecialchars($prescription['tests'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Additional Fields:</strong> <?php echo htmlspecialchars($prescription['additional_fields'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Signature:</strong> <?php echo htmlspecialchars($prescription['signature'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>

                <h5>Drugs</h5>
                <?php if (!empty($prescription['drugs'])): ?>
                    <ul>
                        <?php foreach ($prescription['drugs'] as $drug): ?>
                            <li>
                                <p><strong>Drug Name:</strong> <?php echo htmlspecialchars($drug['drug_name'] ?? 'Unknown', ENT_QUOTES, 'UTF-8'); ?></p>
                                <p><strong>Dosage:</strong> <?php echo htmlspecialchars($drug['dosage'] ?? 'Not specified', ENT_QUOTES, 'UTF-8'); ?></p>
                                <p><strong>Frequency:</strong> <?php echo htmlspecialchars($drug['frequency'] ?? 'Not specified', ENT_QUOTES, 'UTF-8'); ?></p>
                                <p><strong>Duration:</strong> <?php echo htmlspecialchars($drug['duration'] ?? 'Not specified', ENT_QUOTES, 'UTF-8'); ?></p>
                                <p><strong>Instructions:</strong> <?php echo htmlspecialchars($drug['instructions'] ?? 'None', ENT_QUOTES, 'UTF-8'); ?></p>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p>No drugs prescribed.</p>
                <?php endif; ?>

                <button class="btn btn-primary" onclick="toggleVisibility('editPrescriptionForm_<?php echo $index; ?>')">Edit Prescription</button>
                <form action="<?php echo htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8'); ?>/index.php?controller=Doctor&action=printPrescription" method="POST" target="_blank">
                    <input type="hidden" name="prescription_id" value="<?php echo htmlspecialchars($prescription['prescription_id'], ENT_QUOTES, 'UTF-8'); ?>">
                    <button type="submit" class="btn btn-info mt-2">Print Prescription</button>
                </form>
                <form action="<?php echo htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8'); ?>/index.php?controller=Doctor&action=deletePrescription" method="POST" onsubmit="return confirm('Are you sure you want to delete this prescription?');" class="mt-2">
                    <input type="hidden" name="prescription_id" value="<?php echo htmlspecialchars($prescription['prescription_id'], ENT_QUOTES, 'UTF-8'); ?>">
                    <input type="hidden" name="patientID" value="<?php echo htmlspecialchars($patient['patientID'], ENT_QUOTES, 'UTF-8'); ?>">
                    <button type="submit" class="btn btn-danger">Delete Prescription</button>
                </form>

                <!-- Edit Prescription Form -->
                <div id="editPrescriptionForm_<?php echo $index; ?>" class='hidden mt-4'>
                    <h3>Edit Prescription</h3>
                    <form action="<?php echo htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8'); ?>/index.php?controller=Doctor&action=updatePrescription" method="POST">
                        <input type="hidden" name="prescription_id" value="<?php echo htmlspecialchars($prescription['prescription_id'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        <div class="form-group">
                            <label for="date">Date:</label>
                            <input type="text" class="form-control" id="date" name="date" value="<?php echo htmlspecialchars($prescription['date'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="type">Type:</label>
                            <input type="text" class="form-control" id="type" name="type" value="<?php echo htmlspecialchars($prescription['type'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="diagnosis">Diagnosis:</label>
                            <textarea class="form-control" id="diagnosis" name="diagnosis"><?php echo htmlspecialchars($prescription['diagnosis'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="treatment">Treatment:</label>
                            <textarea class="form-control" id="treatment" name="treatment"><?php echo htmlspecialchars($prescription['treatment'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="tests">Tests:</label>
                            <textarea class="form-control" id="tests" name="tests"><?php echo htmlspecialchars($prescription['tests'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="additional_fields">Additional Fields:</label>
                            <textarea class="form-control" id="additional_fields" name="additional_fields"><?php echo htmlspecialchars($prescription['additional_fields'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="signature">Signature:</label>
                            <input type="text" class="form-control" id="signature" name="signature" value="<?php echo htmlspecialchars($prescription['signature'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>

                        <h5>Drugs</h5>
                        <div id="drugsContainer_<?php echo $index; ?>">
                            <?php foreach ($prescription['drugs'] as $drugIndex => $drug): ?>
                                <div class="drug-entry">
                                    <h4>Drug <?php echo $drugIndex + 1; ?></h4>
                                    <div class="form-group">
                                        <label for="drugs[<?php echo $drugIndex; ?>][drug_name]">Drug Name:</label>
                                        <input type="text" class="form-control drug-autocomplete" id="drugs[<?php echo $drugIndex; ?>][drug_name]" name="drugs[<?php echo $drugIndex; ?>][drug_name]" value="<?php echo htmlspecialchars($drug['drug_name'] ?? 'Unknown', ENT_QUOTES, 'UTF-8'); ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="drugs[<?php echo $drugIndex; ?>][dosage]">Dosage:</label>
                                        <input type="text" class="form-control" id="drugs[<?php echo $drugIndex; ?>][dosage]" name="drugs[<?php echo $drugIndex; ?>][dosage]" value="<?php echo htmlspecialchars($drug['dosage'] ?? 'Not specified', ENT_QUOTES, 'UTF-8'); ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="drugs[<?php echo $drugIndex; ?>][frequency]">Frequency:</label>
                                        <input type="text" class="form-control" id="drugs[<?php echo $drugIndex; ?>][frequency]" name="drugs[<?php echo $drugIndex; ?>][frequency]" value="<?php echo htmlspecialchars($drug['frequency'] ?? 'Not specified', ENT_QUOTES, 'UTF-8'); ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="drugs[<?php echo $drugIndex; ?>][duration]">Duration:</label>
                                        <input type="text" class="form-control" id="drugs[<?php echo $drugIndex; ?>][duration]" name="drugs[<?php echo $drugIndex; ?>][duration]" value="<?php echo htmlspecialchars($drug['duration'] ?? 'Not specified', ENT_QUOTES, 'UTF-8'); ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="drugs[<?php echo $drugIndex; ?>][instructions]">Instructions:</label>
                                        <textarea class="form-control" id="drugs[<?php echo $drugIndex; ?>][instructions]" name="drugs[<?php echo $drugIndex; ?>][instructions]"><?php echo htmlspecialchars($drug['instructions'] ?? 'None', ENT_QUOTES, 'UTF-8'); ?></textarea>
                                    </div>
                                    <button type="button" class="btn btn-danger" onclick="deleteDrug(this)">Delete This Drug</button>
                                    <hr>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <button type="button" class="btn btn-secondary" onclick="addDrug(<?php echo $index; ?>)">Add Drug</button>
                        <button type="submit" class="btn btn-success">Update Prescription</button>
                    </form>
                </div>

                <div class="divider"></div>
            </div>
    <?php 
            endif;
        endforeach; 
    else: 
    ?>
        <p>No prescriptions found for this patient.</p>
    <?php endif; ?>
    <a href="<?php echo BASE_URL;?>/index.php?controller=Doctor&action=createPrescription&patientID=<?php echo $patient['patientID'];?>">
        <button class="btn btn-primary">Add Prescription</button>
    </a>
</div>

<?php require_once APP_ROOT . '/views/partials/footer.php'; ?>
<script>
    $(document).ready(function() {
            function bindAutocomplete(element) {
                $(element).autocomplete({
                    source: function(request, response) {
                        $.ajax({
                            url: "<?php echo BASE_URL; ?>/index.php?controller=Doctor&action=getDrugSuggestions",
                            dataType: "json",
                            data: {
                                term: request.term
                            },
                            success: function(data) {
                                response(data);
                            },
                            error: function() {
                                response([]);
                            }
                        });
                    },
                    minLength: 1,
                });
            }

            // Bind autocomplete to existing drug inputs
            $('.drug-autocomplete').each(function() {
                bindAutocomplete(this);
            });

            window.addDrug = function(prescriptionID) {
                const drugsContainer = document.getElementById('drugsContainer_' + prescriptionID);
                const drugCount = drugsContainer.children.length;
                const newDrugDiv = document.createElement('div');
                newDrugDiv.className = 'drug-entry';
                newDrugDiv.innerHTML = `
                    <div class="form-group">
                        <h4>Drug ${drugCount + 1}</h4>
                        <label for="drugs[${drugCount}][drug_name]">Drug Name:</label>
                        <input type="text" class="form-control drug-autocomplete" id="drugs[${drugCount}][drug_name]" name="drugs[${drugCount}][drug_name]" required>
                        <label for="drugs[${drugCount}][dosage]">Dosage:</label>
                        <input type="text" class="form-control" id="drugs[${drugCount}][dosage]" name="drugs[${drugCount}][dosage]">
                        <label for="drugs[${drugCount}][frequency]">Frequency:</label>
                        <input type="text" class="form-control" id="drugs[${drugCount}][frequency]" name="drugs[${drugCount}][frequency]">
                        <label for="drugs[${drugCount}][duration]">Duration:</label>
                        <input type="text" class="form-control" id="drugs[${drugCount}][duration]" name="drugs[${drugCount}][duration]">
                        <label for="drugs[${drugCount}][instructions]">Instructions:</label>
                        <textarea class="form-control" id="drugs[${drugCount}][instructions]" name="drugs[${drugCount}][instructions]"></textarea>
                        <button type="button" class="btn btn-danger mt-2" onclick="deleteDrug(this)">Delete This Drug</button>
                        <hr>
                    </div>`;
                drugsContainer.appendChild(newDrugDiv);
                
                // Bind autocomplete to the new drug input
                bindAutocomplete(newDrugDiv.querySelector('.drug-autocomplete'));
            }

            window.deleteDrug = function(button) {
                button.closest('.drug-entry').remove();
            }
        });
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js"></script>
</body>
</html>