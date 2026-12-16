FamiZen

Site d'organisation familiale réalisé en PHP.

Fonctionnalités

Inscription et suppression de compte
Espaces parent et enfant
Tâches et devoirs attribués à un ou plusieurs enfants
Cookie pour mémoriser l'e-mail de connexion
E-mail automatique (SMTP) à la création d'une tâche
Prérequis
PHP 8 avec les extensions mysqli, mbstring et openssl
MySQL ou MariaDB
Apache (par exemple avec UwAMP)

Installation

Cloner le dépôt dans le dossier web (www) : git clone  https://github.com/denismylove2000-cloud/projet2.git 
Copier config.example.php en config.php.
Remplir config.php : base de données, compte administrateur, SMTP.
Démarrer Apache et MySQL.
Ouvrir install.php dans le navigateur (par exemple http://localhost/famizen/install.php).
Ouvrir index.php et créer un compte parent.
E-mails avec Gmail

Activer la validation en deux étapes, puis créer un mot de passe d'application et le placer dans SMTP_PASS.

Base de données

La relation many-to-many relie taches et utilisateurs par la table tache_membre.

Sécurité
Requêtes préparées contre les injections SQL
Mots de passe hachés avec password_hash
Jeton CSRF sur les formulaires
config.php exclu du dépôt
