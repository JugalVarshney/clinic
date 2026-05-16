<!--clinic/app/controllers/ChatController.php-->
<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once APP_ROOT . '/models/ChatModel.php';

class ChatController {
    private $chatModel;

    public function __construct() {
        $this->chatModel = new ChatModel();
    }

    public function chatWithUser() {
        $recipientID = $_GET['recipientID'] ?? '';
        if (empty($recipientID)) {
            echo "Recipient ID not provided.";
            return;
        }

        $recipientUserID = $this->chatModel->getUserID($recipientID);

        if (!$recipientUserID) {
            echo "Recipient not found.";
            return;
        }

        $senderID = $_SESSION['user']['id'];
        $messages = $this->chatModel->getMessages($senderID, $recipientUserID);

        require_once APP_ROOT . '/views/chat.php';
    }

    public function sendMessage() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $sender = $_SESSION['user']['id'];
            $recipient = $_POST['recipient'];
            $message = $_POST['message'];

            $recipientUserID = $this->chatModel->getUserID($recipient);

            if (!$recipientUserID) {
                echo json_encode(['success' => false, 'message' => 'Recipient not found.']);
                return; 
            }

            if ($this->chatModel->sendMessage($sender, $recipientUserID, $message)) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to send message.']);
            }
        }
    }
    public function getLatestMessages() {
        ob_clean(); // Clear the output buffer
        header('Content-Type: application/json');
        
        $recipientID = $_GET['recipientID'] ?? '';
        $lastMessageId = isset($_GET['lastMessageId']) ? intval($_GET['lastMessageId']) : 0;
    
        if (empty($recipientID)) {
            echo json_encode([]);
            return;
        }
    
        $recipientUserID = $this->chatModel->getUserID($recipientID);
        $senderID = $_SESSION['user']['id'];
    
        $messages = $this->chatModel->getNewMessages($senderID, $recipientUserID, $lastMessageId);
        
        echo json_encode($messages);
        exit;
    }
    
}
?>
