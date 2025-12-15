<?php
// admin.php - admin dashboard (requires session)
session_start();
if (empty($_SESSION['admin'])) { header('Location: admin_login.php'); exit(); }
$db = new PDO('sqlite:database.db');
$users = $db->query('SELECT * FROM utilisateurs ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);
$messages = $db->query('SELECT * FROM messages ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8"><title>OrienCampus - Admin</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
  body{font-family:Segoe UI;margin:0;background:#f5f5f5;}
  header{background:#004d40;color:#fff;padding:14px;text-align:center;}
  .grid{display:grid;grid-template-columns:1fr 1fr;gap:18px;padding:18px;}
  table{width:100%;border-collapse:collapse;background:#fff;border-radius:8px;overflow:hidden;box-shadow:0 6px 18px rgba(0,0,0,0.08);}
  th,td{padding:10px;border-bottom:1px solid #eee;text-align:left;}
  th{background:#009688;color:#fff;}
  .files{padding:12px;}
  .chat{padding:12px;}
  form.reply{display:flex;gap:8px;margin-top:8px;}
  input.replybox{flex:1;padding:8px;border-radius:6px;border:1px solid #ccc;}
  button.send{padding:8px 12px;background:#00bfa5;border:none;color:#fff;border-radius:6px;cursor:pointer;}
  footer{background:#004d40;color:#fff;text-align:center;padding:10px;position:fixed;bottom:0;width:100%;}
  .small{font-size:13px;color:#004d40;margin-top:6px;}
</style>
</head>
<body>
<header><h1>OrienCampus - Tableau de bord</h1></header>

<div class="grid">
  <div>
    <h3 style="margin:0 0 8px 0;">Utilisateurs inscrits</h3>
    <table>
      <tr><th>ID</th><th>Nom</th><th>Email</th><th>Service</th><th>Fichier</th><th>Inscrit</th></tr>
      <?php foreach($users as $u): ?>
      <tr>
        <td><?= $u['id'] ?></td>
        <td><?= htmlspecialchars($u['nom']) ?></td>
        <td><?= htmlspecialchars($u['email']) ?></td>
        <td><?= htmlspecialchars($u['service']) ?></td>
        <td>
          <?php if ($u['fichier']): ?>
            <a href="uploads/<?= rawurlencode($u['fichier']) ?>" download>Télécharger</a>
          <?php else: echo '-'; endif; ?>
        </td>
        <td><?= $u['created_at'] ?></td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>

  <div>
    <h3 style="margin:0 0 8px 0;">Messages (dernier 1er)</h3>
    <div class="chat">
      <table>
        <tr><th>Email</th><th>Sender</th><th>Message</th><th>Date</th><th>Répondre</th></tr>
        <?php foreach($messages as $m): ?>
        <tr>
          <td><?= htmlspecialchars($m['email']) ?></td>
          <td><?= htmlspecialchars($m['sender']) ?></td>
          <td><?= nl2br(htmlspecialchars($m['message'])) ?></td>
          <td><?= $m['created_at'] ?></td>
          <td>
            <form class="reply" action="send_admin_reply.php" method="POST">
              <input type="hidden" name="email" value="<?= htmlspecialchars($m['email']) ?>">
              <input class="replybox" name="reply" placeholder="Réponse à <?= htmlspecialchars($m['email']) ?>" required>
              <button class="send" type="submit">Envoyer</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>
</div>

<footer>📞 65 84 23 84</footer>
</body>
</html>
