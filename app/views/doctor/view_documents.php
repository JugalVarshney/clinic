<!-- clinic/app/views/doctor/view_documents.php -->
<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!defined('APP_ROOT')) {
    require_once '../../config/config.php';
}
require_once APP_ROOT . '/config/config.php';
require_once APP_ROOT . '/views/partials/header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Documents</title>
    <link href="<?php echo BASE_URL; ?>/public/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo BASE_URL; ?>/public/css/medico.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h1 class="text-center my-4">Documents</h1>
        
        <!-- Display Documents -->
        <?php if ($data['documents']): ?>
            <div class="card mb-4">
                <div class="card-header">
                    <h4>Uploaded Documents</h4>
                </div>
                <div class="card-body">
                    <ul class="list-group">
                        <?php foreach ($data['documents'] as $document): ?>
                            <li class="list-group-item">
                                <strong><?php echo htmlspecialchars($document['document_name'], ENT_QUOTES, 'UTF-8'); ?></strong> 
                                uploaded at <?php echo htmlspecialchars($document['uploaded_at'], ENT_QUOTES, 'UTF-8'); ?>
                                <br>
                                <?php
                                $fileExtension = strtolower(pathinfo($document['document_path'], PATHINFO_EXTENSION));
                                $fileName = htmlspecialchars($document['document_name'], ENT_QUOTES, 'UTF-8');
                                $filePath = APP_ROOT . '/uploads/documents/' . basename($document['document_path']);

                                if (file_exists($filePath)) {
                                    $mimeType = mime_content_type($filePath);

                                    if (in_array($fileExtension, ['pdf'])) {
                                        $pdfData = base64_encode(file_get_contents($filePath));
                                        echo '<iframe src="data:application/pdf;base64,' . $pdfData . '" width="100%" height="400"></iframe>';
                                    } elseif (in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif'])) {
                                        $imageData = base64_encode(file_get_contents($filePath));
                                        echo '<img src="data:' . $mimeType . ';base64,' . $imageData . '" alt="' . $fileName . '" class="img-fluid">';
                                    } elseif (in_array($fileExtension, ['mp4', 'webm', 'ogg'])) {
                                        $videoData = base64_encode(file_get_contents($filePath));
                                        echo '<video controls class="img-fluid">
                                                <source src="data:' . $mimeType . ';base64,' . $videoData . '" type="' . $mimeType . '">
                                            Your browser does not support the video tag.
                                            </video>';
                                    } else {
                                        echo '<a href="data:application/octet-stream;base64,' . base64_encode(file_get_contents($filePath)) . '" class="btn btn-secondary" download="' . $fileName . '">Download Document</a>';
                                    }
                                } else {
                                    echo 'File not found. Please check the file path.';
                                }
                                ?>
                                <br>
                                <a href="data:application/octet-stream;base64,<?php echo base64_encode(file_get_contents($filePath)); ?>" class="btn btn-secondary mt-2" download="<?php echo $fileName; ?>">Download</a>
                                <br>
                                <form action="<?php echo htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8'); ?>/index.php?controller=Doctor&action=viewDocuments&patientID=<?php echo htmlspecialchars($data['patientID'], ENT_QUOTES, 'UTF-8'); ?>" method="POST" style="display:inline;">
                                    <input type="hidden" name="delete_document_id" value="<?php echo $document['id']; ?>">
                                    <button type="submit" class="btn btn-danger mt-2">Delete</button>
                                </form>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-warning">No documents found.</div>
        <?php endif; ?>

        <!-- Upload Document Form -->
        <div class="card mt-4">
            <div class="card-header">
                <h4>Upload Document</h4>
            </div>
            <div class="card-body">
                <form action="<?php echo htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8'); ?>/index.php?controller=Doctor&action=viewDocuments&patientID=<?php echo htmlspecialchars($data['patientID'], ENT_QUOTES, 'UTF-8'); ?>" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="document">Choose document:</label>
                        <input type="file" name="document" id="document" class="form-control-file" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Upload Document</button>
                </form>
            </div>
        </div>
    </div>
    <script src="<?php echo BASE_URL; ?>/public/js/jquery.min.js"></script>
    <script src="<?php echo BASE_URL; ?>/public/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php require_once APP_ROOT . '/views/partials/footer.php'; ?>
