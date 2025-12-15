<?php
// send_message.php - handles user sending message
$db = new PDO('sqlite:database.db');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');
if ($email && $message) {
  $stmt = $db->prepare('INSERT INTO messages (email,sender,message,created_at) VALUES (?, ?, ?, datetime("now"))');
  $stmt->execute([$email, 'user', $message]);
}
header('Location: chat_user.php?email=' . urlencode($email));
exit();
?>