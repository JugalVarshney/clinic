<!--clinic/app/models/DocumentModel.php-->

<?php
require_once APP_ROOT . '/config/Database.php';

class DocumentModel
{
    private $connection;

    public function __construct() {
        $this->connect();
    }

    private function connect() {
        $this->connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if ($this->connection->connect_error) {
            die("Connection failed: " . $this->connection->connect_error);
        }
    }

    private function escapeString($string) {
        return $this->connection->real_escape_string($string);
    }

    private function fetchAll($result) {
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function uploadDocument($document_name, $document_path, $uploaded_by, $uploaded_for) {
        $document_name = $this->escapeString($document_name);
        $document_path = $this->escapeString($document_path);
        $uploaded_by = intval($uploaded_by);
        $uploaded_for = $this->escapeString($uploaded_for);

        $sql = "INSERT INTO documents (document_name, document_path, uploaded_by, uploaded_for) VALUES ('$document_name', '$document_path', $uploaded_by, '$uploaded_for')";
        $this->connection->query($sql);
    }

    public function getDocumentsByPatient($patientID) {
        $patientID = $this->escapeString($patientID);

        $sql = "SELECT * FROM documents WHERE uploaded_for = '$patientID'";
        $result = $this->connection->query($sql);
        return $this->fetchAll($result);
    }
    public function getDocumentById($documentID) {
        $documentID = intval($documentID);
        $sql = "SELECT * FROM documents WHERE id = $documentID";
        $result = $this->connection->query($sql);
        return $result->fetch_assoc();
    }
    public function deleteDocument($documentID) {
        $documentID = intval($documentID);
        $sql = "DELETE FROM documents WHERE id = $documentID";
        return $this->connection->query($sql);
    }

}
?>
