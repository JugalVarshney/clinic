<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
ob_start();
if (!defined('APP_ROOT')) {
    require_once '../config/config.php';
}
require_once APP_ROOT . '/config/config.php';
require_once APP_ROOT . '/config/Database.php';
require_once APP_ROOT . '/views/partials/header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Chat</title>
    <link href="<?php echo BASE_URL; ?>/public/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo BASE_URL; ?>/public/css/medico.css" rel="stylesheet">
    <style>
        .chat-container {
            margin: 20px 0;
        }
        .messages {
            border: 1px solid #ccc;
            padding: 10px;
            height: 400px;
            overflow-y: scroll;
        }
        .message {
            padding: 5px 10px;
            border-bottom: 1px solid #eee;
        }
        .message strong {
            display: block;
            margin-bottom: 5px;
        }
        .message span {
            display: block;
            font-size: 0.8em;
            color: #999;
        }
        #payment-section {
            margin-top: 20px;
        }
        #payment-form {
            display: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="text-center my-4">Chat</h1>
        <div class="chat-container">
            <div id="messages-container" class="messages">
                <?php if (!empty($messages)): ?>
                    <?php foreach ($messages as $message): ?>
                        <div class="message" id="message-<?php echo $message['id']; ?>">
                        <strong>
                            <?php
                            $currentUserID = $_SESSION['user']['id'];
                            if ($message['sender'] == $currentUserID) {
                                echo 'You';
                            } else {
                                echo 'Other';
                            }
                            ?>:
                        </strong>
                            <?php echo htmlspecialchars($message['message']); ?>
                            <span><?php echo $message['created_at']; ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No messages yet.</p>
                <?php endif; ?>
            </div>
            <form method="post" action="<?php echo BASE_URL; ?>/index.php?controller=Chat&action=sendMessage" id="chat-form" class="mt-3">
                <input type="hidden" name="recipient" value="<?php echo $recipientID; ?>">
                <div class="input-group">
                    <textarea name="message" class="form-control" required></textarea>
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-primary">Send</button>
                    </div>
                </div>
            </form>
            <?php if ($_SESSION['user']['role'] === 'doctor'): ?>
                <div id="payment-section" class="mt-3">
                    <button id="ask-to-pay-btn" class="btn btn-primary">Ask to Pay</button>
                    <div id="payment-form" class="mt-3">
                        <div class="form-group">
                            <input type="text" id="vpa" placeholder="VPA (e.g., 1234567890@paytm)" class="form-control">
                        </div>
                        <div class="form-group">
                            <input type="number" id="amount" placeholder="Amount" class="form-control">
                        </div>
                        <button id="generate-payment-link" class="btn btn-success">Generate and Send</button>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            var lastMessageId = 0;

            function loadMessages() {
                $.ajax({
                    url: '<?php echo BASE_URL; ?>/index.php?controller=Chat&action=getLatestMessages',
                    method: 'GET',
                    data: {
                        recipientID: '<?php echo $recipientID; ?>',
                        lastMessageId: lastMessageId
                    },
                    success: function(response) {
                        if (response.length > 0) {
                            response.forEach(function(message) {
                                if ($('#message-' + message.id).length === 0) {
                                    var messageHtml = '<div class="message" id="message-' + message.id + '">' +
                                        '<strong>' + (message.sender == <?php echo $_SESSION['user']['id']; ?> ? 'You' : 'Other') + ':</strong> ' +
                                        message.message +
                                        '<span>' + message.created_at + '</span>' +
                                        '</div>';
                                    $('#messages-container').append(messageHtml);
                                    lastMessageId = message.id;
                                }
                            });
                            $('#messages-container').scrollTop($('#messages-container')[0].scrollHeight);
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.error('AJAX error:', textStatus, errorThrown);
                        console.log('Error response:', jqXHR.responseText);
                    }
                });
            }

            loadMessages();
            setInterval(loadMessages, 4000);

            $('#chat-form').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function() {
                        $('textarea[name="message"]').val('');
                        loadMessages();
                    }
                });
            });

            $('#ask-to-pay-btn').click(function() {
                $('#payment-form').toggle();
            });

            $('#generate-payment-link').click(function() {
                var vpa = $('#vpa').val();
                var amount = $('#amount').val();

                if (!vpa || !amount) {
                    alert('Please enter both VPA and amount.');
                    return;
                }

                var paymentLink = `https://pay.upilink.in/pay/${vpa}?am=${amount}`;

                $.ajax({
                    url: '<?php echo BASE_URL; ?>/index.php?controller=Chat&action=sendMessage',
                    method: 'POST',
                    data: {
                        recipient: '<?php echo $recipientID; ?>',
                        message: 'Please pay using this link: ' + paymentLink
                    },
                    success: function() {
                        alert('Payment link sent successfully!');
                        $('#payment-form').hide();
                        $('#vpa').val('');
                        $('#amount').val('');
                        loadMessages();
                    },
                    error: function() {
                        alert('Failed to send payment link. Please try again.');
                    }
                });
            });
        });
    </script>
</body>
</html>
<?php require_once APP_ROOT . '/views/partials/footer.php'; ?>
