# SDoc avec Docker

SDoc est une application PHP sans framework. Le point d’entrée `sdoc.php` se trouve à la racine et Apache le sert aussi à l’adresse `/`. L’image utilise PHP 8.2, Apache avec `mod_rewrite`, les extensions `pdo_mysql`, `mysqli` et `mbstring`, et installe PHPMailer depuis `composer.lock`.

## Démarrer

1. Démarrez Docker Desktop en mode conteneurs Linux.
2. Si `.env` est absent, copiez `.env.example` vers `.env` et définissez deux mots de passe distincts. Un `.env` local avec des mots de passe générés est déjà fourni dans le dossier de travail initial.
3. Libérez les ports locaux 8765 et 8081 si un autre serveur les occupe, puis lancez ces commandes depuis la racine du projet.

```powershell
docker compose up -d --build
docker compose ps
```

- SDoc [http://127.0.0.1:8765/sdoc.php](http://127.0.0.1:8765/sdoc.php)
- phpMyAdmin [http://127.0.0.1:8081](http://127.0.0.1:8081), avec `DB_USER` et `DB_PASSWORD` du fichier `.env`

L’application se connecte à MySQL 8.0 via le nom de service `db`. La base et les photos de profil ont chacune un volume persistant. Depuis WampServer, PHP utilise ses paramètres locaux par défaut si les variables `DB_*` sont absentes.

## Initialiser ou importer la base

Au premier démarrage d’un volume MySQL vide, MySQL exécute les fichiers `.sql` placés dans `docker/mysql-init`, dans l’ordre de leurs noms. Le script fourni contient le schéma des tables `utilisateur` et `verifier` relevé dans WampServer. Il démarre avec des tables vides. Pour transférer les enregistrements existants, importez un export de données autorisé via phpMyAdmin vers la base `sdoc`.

Les scripts d’initialisation et les variables d’identification de MySQL s’appliquent à la création du volume. Sur un volume existant, importez le SQL via phpMyAdmin et gérez les changements de mots de passe dans MySQL.

Le prototype `jet/test.php` dépend d’une autre base, `verif_doc`, et de sa table `doc_users`. Cette table était absente de la base WampServer examinée. Pour utiliser ce prototype, restaurez son schéma et accordez à l’utilisateur de l’application les droits nécessaires sur cette base.

## Consulter les journaux et arrêter

```powershell
docker compose logs --tail=100 app db
docker compose down
```
