<!--clinic/app/models/ChatModel.php-->
<?php
require_once APP_ROOT . '/config/Database.php';

class ChatModel {
    private $db;


    public function __construct() {
        $this->db = new Database();
    }

    public function getUserID($identifier) {
        $sql = "SELECT id FROM users WHERE patientID = '$identifier' OR docID = '$identifier'";
        $stmt = $this->db->query($sql);
        return $stmt->fetchColumn();
    }

    public function getMessages($senderID, $recipientID) {
        $sql = "SELECT * FROM chat_messages WHERE (sender = $senderID AND recipient = $recipientID) OR (sender = $recipientID AND recipient = $senderID) ORDER BY created_at ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function sendMessage($sender, $recipient, $message) {
        $sql = "INSERT INTO chat_messages (sender, recipient, message) VALUES ($sender, $recipient, '$message')";
        return $this->db->exec($sql);
    }

    public function getNewMessages($senderID, $recipientID, $lastMessageId) {
        $sql = "SELECT * FROM chat_messages 
                WHERE ((sender = $senderID AND recipient = $recipientID) 
                OR (sender = $recipientID AND recipient = $senderID)) 
                AND id > $lastMessageId 
                ORDER BY created_at ASC";
        
        // Add this line for debugging
        error_log("SQL Query: " . $sql);
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
