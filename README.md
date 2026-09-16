# projet_webTransac

Un site de gestion d'équipe et de tournois d'esports qui permet de créer, gérer et s'inscrire à des tournois en équipe.

Version: V3(chapitre-3)

## 🎯 Problème résolu

Il n'existe actuellement aucun site majeur qui permet de centraliser, de visualiser et de gérer facilement les tournois d'esports ainsi que les joueurs au même endroit. Ce projet propose une solution clé en main pour simplifier cette gestion.

## 💻 Logiciels Requis

- **XAMPP** (Incluant Apache, PHP et MariaDB/MySQL)

## 🚀 Guide de Démarrage

Suivez ces étapes pour installer et lancer le projet localement :

### 1. Configuration du Serveur Apache

Ajustez la configuration de votre serveur Apache pour pointer vers le répertoire du projet.

1. Ouvrez le fichier de configuration d'Apache (`httpd.conf` ou `httpd-vhosts.conf`).
2. Modifiez ou ajoutez les lignes suivantes en remplaçant `"YourPath/website"` par le chemin réel vers votre dossier de projet :

```apache
Alias /website "YourPath/website"
DocumentRoot "YourPath/website"

<Directory "YourPath/website">
    # Options possibles pour la directive Options
    Options Indexes FollowSymLinks ExecCGI Includes

    # Permet l'utilisation des fichiers .htaccess
    AllowOverride All

    # Contrôle l'accès au serveur
    Require all granted
</Directory>
```

### 2. Configuration des Variables d'Environnement

Ajoutez les variables d'environnement suivantes à votre configuration Apache (généralement à l'intérieur du bloc `<Directory>` ci-dessus ou dans votre fichier de configuration global) pour lier l'application à la base de données :

```apache
SetEnv DB_HOST "localhost"
SetEnv DB_PORT "3306"
SetEnv DB_DATABASE "EsportMan"
SetEnv DB_USERNAME "mysql"
SetEnv DB_PASSWORD "your_password"
```

_N'oubliez pas de remplacer `your_password` par votre mot de passe de base de données._

### 3. Préparation de la Base de Données

1. Lancez **MySQL/MariaDB** via le panneau de contrôle XAMPP.
2. Accédez à votre outil de gestion (ex: phpMyAdmin).
3. Importez le schéma initial situé dans le dossier du projet : `/database/Schema.sql`.

### 4. Accès au Site

Une fois le serveur Apache et MySQL démarrés, ouvrez votre navigateur et accédez à l'URL suivante :
👉 [http://localhost/website/](http://localhost/website/)
