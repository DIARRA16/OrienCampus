<?php
// save_user.php
// Reçoit le formulaire, sauvegarde le fichier uploadé, insère utilisateur et message.
try {
  $db = new PDO('sqlite:database.db');
  $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  $nom = trim($_POST['nom'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $service = trim($_POST['service'] ?? '');
  $message = trim($_POST['message'] ?? '');

  if (!$nom || !$email) {
    throw new Exception('Nom et email requis.');
  }

  // Handle file upload
  $uploaded_filename = null;
  if (!empty($_FILES['fichier']) && $_FILES['fichier']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = __DIR__ . '/uploads';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
    $original = basename($_FILES['fichier']['name']);
    $ext = pathinfo($original, PATHINFO_EXTENSION);
    $safeName = preg_replace('/[^a-zA-Z0-9._-]/', '_', time() . '_' . $original);
    $target = $uploadDir . '/' . $safeName;
    if (move_uploaded_file($_FILES['fichier']['tmp_name'], $target)) {
      $uploaded_filename = $safeName;
    }
  }

  // Insert or update user
  $stmt = $db->prepare('INSERT INTO utilisateurs (nom,email,service,fichier,created_at) VALUES (?, ?, ?, ?, datetime("now"))');
  $stmt->execute([$nom, $email, $service, $uploaded_filename]);

  // If a message was provided, save it
  if ($message !== '') {
    $stmt2 = $db->prepare('INSERT INTO messages (email,sender,message,created_at) VALUES (?, ?, ?, datetime("now"))');
    $stmt2->execute([$email, 'user', $message]);
  }

  // Redirect to chat for convenience
  header('Location: chat_user.php?email=' . urlencode($email));
  exit();

} catch (Exception $e) {
  echo '<h2>Erreur :</h2><p>' . htmlspecialchars($e->getMessage()) . '</p>';
  echo '<p><a href="index.html">Retour</a></p>';
}
?>