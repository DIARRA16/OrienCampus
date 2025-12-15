<?php
// fetch_messages.php - returns html of messages for a given email
$db = new PDO('sqlite:database.db');
$email = trim($_GET['email'] ?? '');
if (!$email) { echo ''; exit; }

$stmt = $db->prepare('SELECT * FROM messages WHERE email = ? ORDER BY created_at ASC');
$stmt->execute([$email]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $r) {
  $cls = ($r['sender'] === 'admin') ? 'admin' : 'user';
  echo '<div class="msg ' . $cls . '">';
  echo '<div class="meta">' . htmlspecialchars($r['sender']) . ' - ' . htmlspecialchars($r['created_at']) . '</div>';
  echo '<div>' . nl2br(htmlspecialchars($r['message'])) . '</div>';
  echo '</div>';
}
?>