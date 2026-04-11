# MediatekFormation - Évolution
## Lien vers le dépôt d'origine
Ce projet est une évolution de l'application MediatekFormation développée initialement par le CNED.
Le dépôt d'origine contient la présentation de l'application d'origine dans le readme. Il est accessible ici : [https://github.com/CNED-SLAM/mediatekformation](https://github.com/CNED-SLAM/mediatekformation) 
## Fonctionnalités ajoutées
Les évolutions suivantes ont été apportées à l'application existante :
### Page "Playlists"
Une nouvelle colonne a été ajoutée dans le tableau des playlists pour afficher le nombre de formations contenues dans chaque playlist.
Colonne "nombre de formations" : 
  - Tri croissant et décroissant fonctionnel (boutons "<" et ">")
  - Affichage également dans la page de détail d'une playlist

![Page playlists avec compteur](captures/playlists_compteur.png)
### Back-office d'administration
Un espace d'administration accessible via “/admin” a été développé pour permettre la gestion du contenu.
#### Authentification
L'accès au back-office est sécurisé :
- Page de connexion avec email et mot de passe
- Redirection automatique si non connecté
- Lien de déconnexion présent sur toutes les pages admin

![Page de connexion](captures/login.png)
#### Page "Gestion des formations"
Cette page permet de :
- Afficher toutes les formations avec les mêmes tris et filtres que le front-office
- Ajouter une formation (titre, description, vidéo YouTube, playlist, catégories, date)
- Modifier une formation existante
- Supprimer une formation (avec confirmation)

Validations :
- Date de publication non postérieure à aujourd'hui
- Playlist obligatoire (sélection dans une liste)
- Catégories optionnelles (sélection multiple)

![Gestion des formations](captures/admin_formations.png)
#### Page "Gestion des playlists"
Cette page permet de :
- Afficher toutes les playlists avec tri et filtre par nom et nombre de formations
- Ajouter une playlist (nom et description)
- Modifier une playlist avec affichage de ses formations
- Supprimer une playlist (uniquement si vide)

Contrainte : Une playlist contenant des formations ne peut pas être supprimée (message d'erreur affiché).

![Gestion des playlists](captures/admin_playlists.png)
#### Page "Gestion des catégories"
Cette page permet de :
- Afficher toutes les catégories
- Ajouter une catégorie via un formulaire intégré
- Supprimer une catégorie (uniquement si non utilisée)

Validations :
- Le nom de la catégorie doit être unique (message d'erreur sinon)
- Une catégorie rattachée à des formations ne peut pas être supprimée

![Gestion des catégories](captures/admin_categories.png)
## Installation en local
### Prérequis
- PHP 8.1 ou supérieur
- Composer
- MySQL
- WampServer (ou équivalent)
- Git
### Étapes d'installation
#### 1. Cloner le dépôt
git clone https://github.com/wrd-bnt/mediatekformation.git
#### 2. Déplacer le dossier dans le répertoire web de votre serveur local
Pour WampServer : C:\wamp64\www\mediatekformation
#### 3. Installer les dépendances
Ouvrir un terminal dans le dossier du projet et exécuter : composer install
#### 4. Créer la base de données
- Démarrer votre serveur local (exemple : WampServer)
- Accéder à phpMyAdmin
- Créer une base de données nommée “mediatekformation”
#### 5. Importer les données
Importer le fichier “mediatekformation.sql” (à la racine du projet) dans la base créée.
#### 6. Configurer la connexion à la base de données (si nécessaire)
Si votre configuration MySQL utilise un mot de passe, modifier le fichier ".env" à la racine du projet.
Exemple : DATABASE_URL="mysql://utilisateur:motdepasse@127.0.0.1:3306/mediatekformation"
#### 7. Accéder à l'application en local 
Après avoir lancé le serveur local : 
- Front-office : http://localhost/mediatekformation/public/ 
- Back-office : http://localhost/mediatekformation/public/admin 
## Tester l'application en ligne
L'application est déployée et accessible en ligne :
- Front-office : https://mediatekformation.rf.gd/public/ 
- Back-office : https://mediatekformation.rf.gd/public/admin

Les identifiants administrateur sont fournis dans la fiche de réalisation professionnelle.
