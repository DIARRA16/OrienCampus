<?php
// chat_user.php - simple chat access for user by email (no auth)
$db = new PDO('sqlite:database.db');
$email = trim($_GET['email'] ?? ($_POST['email'] ?? ''));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>OrienCampus - Chat</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
  body{font-family:'Segoe UI',sans-serif;background:linear-gradient(120deg,#00bfa5,#1de9b6);margin:0;color:#222;}
  header{background:#00695c;color:#fff;padding:16px;text-align:center;}
  .wrap{max-width:900px;margin:24px auto;background:#fff;padding:18px;border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,0.12);}
  form{display:flex;gap:8px;align-items:center;}
  input[type="email"]{flex:1;padding:10px;border-radius:8px;border:2px solid #e0f2f1;}
  textarea{width:100%;padding:10px;border-radius:8px;border:2px solid #e0f2f1;}
  button{padding:10px 14px;background:#00bfa5;border:none;color:#fff;border-radius:8px;cursor:pointer;}
  .messages{height:320px;overflow:auto;border:1px solid #eee;padding:12px;border-radius:8px;background:#f7fffd;}
  .msg{margin:8px 0;padding:8px;border-radius:8px;max-width:80%;}
  .user{background:#e0f2f1;margin-left:auto;}
  .admin{background:#ffe0b2;margin-right:auto;}
  .meta{font-size:12px;color:#666;margin-bottom:6px;}
  .top{display:flex;gap:10px;align-items:center;margin-bottom:12px;}
  .note{font-size:13px;color:#00695c;margin-top:8px;}
</style>
</head>
<body>
<header><h1>OrienCampus - Chat</h1></header>
<div class="wrap">
  <div class="top">
    <form id="emailForm" method="GET" action="chat_user.php">
      <input type="email" name="email" placeholder="Ton email utilisé pour l'inscription" value="<?= htmlspecialchars($email) ?>" required>
      <button type="submit">Accéder</button>
    </form>
    <a href="index.html" style="margin-left:auto;text-decoration:none;color:#00695c;font-weight:700;">Retour</a>
  </div>

  <?php if ($email): ?>
    <div id="messages" class="messages"></div>

    <form id="sendForm" method="POST" action="send_message.php">
      <input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">
      <textarea name="message" rows="3" placeholder="Écrire un message à l'administrateur..." required></textarea>
      <button type="submit">Envoyer</button>
    </form>

    <p class="note">Le chat se rafraîchit automatiquement toutes les 5 secondes.</p>

    <script>
      const email = <?= json_encode($email) ?>;
      async function loadMessages(){
        try {
          const res = await fetch('fetch_messages.php?email=' + encodeURIComponent(email));
          const html = await res.text();
          const container = document.getElementById('messages');
          container.innerHTML = html;
          container.scrollTop = container.scrollHeight;
        } catch(e) { console.error(e); }
      }
      // initial and periodic refresh
      loadMessages();
      setInterval(loadMessages, 5000);
    </script>
  <?php else: ?>
    <p>Entrez votre email pour accéder à votre conversation avec l'administrateur.</p>
  <?php endif; ?>
</div>
</body>
</html>
