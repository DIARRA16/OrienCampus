<?php
// admin_login.php - simple admin login (admin / 1234)
session_start();
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user = $_POST['user'] ?? '';
  $pass = $_POST['pass'] ?? '';
  if ($user === 'admin' && $pass === '1234') {
    $_SESSION['admin'] = true;
    header('Location: admin.php');
    exit();
  } else {
    $err = 'Identifiants invalides.';
  }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8"><title>Admin Login</title>
<style>
  body{font-family:Segoe UI;background:linear-gradient(120deg,#43a047,#66bb6a);color:#fff;display:flex;align-items:center;justify-content:center;height:100vh;margin:0;}
  form{background:#fff;color:#222;padding:20px;border-radius:10px;min-width:300px;}
  input{width:100%;padding:8px;margin:6px 0;border-radius:6px;border:1px solid #ccc;}
  button{width:100%;padding:10px;background:#004d40;color:#fff;border:none;border-radius:6px;cursor:pointer;}
  .err{color:red;margin-bottom:8px;}
</style>
</head>
<body>
<form method="POST">
  <h2>Connexion Admin</h2>
  <?php if ($err): ?><div class="err"><?= htmlspecialchars($err) ?></div><?php endif; ?>
  <input name="user" placeholder="Utilisateur" required>
  <input name="pass" type="password" placeholder="Mot de passe" required>
  <button type="submit">Se connecter</button>
</form>
</body>
</html>
