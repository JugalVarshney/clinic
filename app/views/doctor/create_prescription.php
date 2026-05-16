<!--clinic/app/views/create_prescription.php-->
<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!defined('APP_ROOT')) {
    require_once '../../config/config.php';
}
require_once APP_ROOT . '/config/config.php';
require_once APP_ROOT . '/config/Database.php';
require_once APP_ROOT . '/views/partials/header.php';
$db = new Database();
$doctor_id = $_SESSION['user']['docID'];
$patient_id = isset($_GET['patientID']) ? $_GET['patientID'] : null;

try {
    // Fetch doctor's name
    $stmt = $db->prepare("SELECT name, specialization, qualifications FROM doctors WHERE docID = :docID");
    $stmt->bindParam(':docID', $doctor_id, PDO::PARAM_STR);
    $stmt->execute();
    $doctor = $stmt->fetch(PDO::FETCH_ASSOC);

    // Fetch patient's name and address
    $stmt = $db->prepare("SELECT name, address FROM users WHERE patientID = :patientID");
    $stmt->bindParam(':patientID', $patient_id, PDO::PARAM_STR);
    $stmt->execute();
    $patient = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    return;
}
?>
<div class="container mt-5">
    <h1 class = 'text-center'>Create Prescription</h1>
    <form action="" method="POST">
        <div class="form-group">
            <label for="date">Date:</label>
            <input type="date" id="date" name="date" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="doctor_name">Prescriber:</label>
            <input type="text" id="doctor_name" name="doctor_name" class="form-control" value="<?= $doctor['name'] ?>, <?= $doctor['specialization'] ?>, <?= $doctor['qualifications'] ?>" readonly>
        </div>

        <div class="form-group">
            <label for="patient_name">Patient Name:</label>
            <input type="text" id="patient_name" name="patient_name" class="form-control" value="<?= $patient['name'] ?>" readonly>
        </div>

        <div class="form-group">
            <label for="patient_age">Patient Age:</label>
            <input type="text" id="patient_age" name="patient_age" class="form-control">
        </div>

        <div class="form-group">
            <label for="patient_address">Patient Address:</label>
            <textarea id="patient_address" name="patient_address" class="form-control" readonly><?= $patient['address'] ?></textarea>
        </div>

        <div class="form-group">
            <label for="diagnosis">Diagnosis:</label>
            <textarea id="diagnosis" name="diagnosis" class="form-control"></textarea>
        </div>

        <div class="form-group">
            <label for="treatment">Treatment:</label>
            <textarea id="treatment" name="treatment" class="form-control"></textarea>
        </div>

        <div class="form-group">
            <label for="tests">Tests:</label>
            <textarea id="tests" name="tests" class="form-control"></textarea>
        </div>

        <div class="form-group">
            <label for="signature">Signature:</label>
            <input type="text" id="signature" name="signature" class="form-control" value="<?= $doctor['name'] ?>" required>
        </div>

        <div class="form-group">
            <label for="additional_fields">Additional Fields:</label>
            <textarea id="additional_fields" name="additional_fields" class="form-control"></textarea>
        </div>

        <div id="drugsContainer">
            <div class="drug-entry">
                <h3>Drug 1</h3>
                <div class="form-group">
                    <label for="drugs[0][drug_name]">Drug Name:</label>
                    <input type="text" id="drugs[0][drug_name]" name="drugs[0][drug_name]" class="form-control drug-autocomplete" required>
                </div>
                <div class="form-group">
                    <label for="drugs[0][dosage]">Dosage:</label>
                    <input type="text" id="drugs[0][dosage]" name="drugs[0][dosage]" class="form-control">
                </div>
                <div class="form-group">
                    <label for="drugs[0][frequency]">Frequency:</label>
                    <input type="text" id="drugs[0][frequency]" name="drugs[0][frequency]" class="form-control">
                </div>
                <div class="form-group">
                    <label for="drugs[0][duration]">Duration:</label>
                    <input type="text" id="drugs[0][duration]" name="drugs[0][duration]" class="form-control">
                </div>
                <div class="form-group">
                    <label for="drugs[0][instructions]">Instructions:</label>
                    <textarea id="drugs[0][instructions]" name="drugs[0][instructions]" class="form-control"></textarea>
                </div>
                <button type="button" class="btn btn-danger" onclick="deleteDrug(this)">Delete This Drug</button>
                <hr>
            </div>
        </div>

        <button type="button" class="btn btn-secondary" onclick="addDrug()">Add Another Drug</button><br>

        <input type="submit" class="btn btn-primary mt-3" value="Create Prescription">
    </form>
</div>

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
    bindAutocomplete('.drug-autocomplete');
    window.addDrug = function() {
        const drugsContainer = document.getElementById('drugsContainer');
        const drugCount = drugsContainer.children.length;
        const newDrugDiv = document.createElement('div');
        newDrugDiv.className = 'drug-entry';
        newDrugDiv.innerHTML = `
            <h3>Drug ${drugCount + 1}</h3>
            <div class="form-group">
                <label for="drugs[${drugCount}][drug_name]">Drug Name:</label>
                <input type="text" id="drugs[${drugCount}][drug_name]" name="drugs[${drugCount}][drug_name]" class="form-control drug-autocomplete" required>
            </div>
            <div class="form-group">
                <label for="drugs[${drugCount}][dosage]">Dosage:</label>
                <input type="text" id="drugs[${drugCount}][dosage]" name="drugs[${drugCount}][dosage]" class="form-control">
            </div>
            <div class="form-group">
                <label for="drugs[${drugCount}][frequency]">Frequency:</label>
                <input type="text" id="drugs[${drugCount}][frequency]" name="drugs[${drugCount}][frequency]" class="form-control">
            </div>
            <div class="form-group">
                <label for="drugs[${drugCount}][duration]">Duration:</label>
                <input type="text" id="drugs[${drugCount}][duration]" name="drugs[${drugCount}][duration]" class="form-control">
            </div>
            <div class="form-group">
                <label for="drugs[${drugCount}][instructions]">Instructions:</label>
                <textarea id="drugs[${drugCount}][instructions]" name="drugs[${drugCount}][instructions]" class="form-control"></textarea>
            </div>
            <button type="button" class="btn btn-danger" onclick="deleteDrug(this)">Delete This Drug</button>
            <hr>`;
            drugsContainer.appendChild(newDrugDiv);
        
            // Bind autocomplete to the new drug input
            bindAutocomplete(newDrugDiv.querySelector('.drug-autocomplete'));
        }
    });

    function deleteDrug(button) {
        button.closest('.drug-entry').remove();
    }
</script>

<?php require_once APP_ROOT . '/views/partials/footer.php'; ?>
