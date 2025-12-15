OrienCampus 2.0
---------------
Contenu:
 - index.html            (formulaire d'inscription + upload)
 - save_user.php         (enregistre l'utilisateur et le fichier)
 - chat_user.php         (espace utilisateur pour discuter)
 - send_message.php      (envoie message utilisateur)
 - fetch_messages.php    (retourne les messages en HTML)
 - admin_login.php       (login admin: admin / 1234)
 - admin.php             (tableau de bord admin pour utilisateurs/messages)
 - send_admin_reply.php  (admin répond à un utilisateur)
 - init_db.php           (script pour initialiser la base si nécessaire)
 - database.db           (fichier SQLite vide avec tables créées)
 - uploads/              (dossier où seront stockés les fichiers uploadés)
Installation:
 1) Copier le dossier OrienCampus dans votre htdocs/www de votre serveur local.
 2) Vérifier les permissions d'écriture pour le dossier uploads et database.db.
 3) Ouvrir init_db.php si besoin pour (re)créer les tables.
 4) Accéder à index.html dans le navigateur.
Admin:
 - identifiants rapides: admin / 1234
Notes:
 - Ceci est une version simple: pas d'authentification complète, utilisez en local/test.
 - Pour production, renforcez la sécurité (auth, validation, limitations d'upload).
