<?php
// send_admin_reply.php - admin posts reply to a user's email
session_start();
if (empty($_SESSION['admin'])) { header('Location: admin_login.php'); exit(); }
$db = new PDO('sqlite:database.db');
$email = trim($_POST['email'] ?? '');
$reply = trim($_POST['reply'] ?? '');
if ($email && $reply) {
  $stmt = $db->prepare('INSERT INTO messages (email,sender,message,created_at) VALUES (?, ?, ?, datetime("now"))');
  $stmt->execute([$email, 'admin', $reply]);
}
header('Location: admin.php');
exit();
?>