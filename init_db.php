<?php
// init_db.php - create SQLite database and tables. Run once.
$db = new PDO('sqlite:database.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec("CREATE TABLE IF NOT EXISTS utilisateurs (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nom TEXT,
  email TEXT UNIQUE,
  service TEXT,
  fichier TEXT,
  created_at TEXT
);");
$db->exec("CREATE TABLE IF NOT EXISTS messages (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  email TEXT,
  sender TEXT,
  message TEXT,
  created_at TEXT
);");
echo '✅ Base créée ou déjà existante.';
?>