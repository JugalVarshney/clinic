<?php
require_once APP_ROOT . '/config/Database.php';

class ClinicInfoModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getClinicInfo() {
        $sql = "SELECT * FROM clinic_info LIMIT 1";
        $stmt = $this->db->query($sql);
        return $stmt->fetch();
    }
}
?>
