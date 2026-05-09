# QuizGalaxy
QuizGalaxy est une application web de génération de QCM construite appartir des technologies suivantes :
  •	HTML5 
  •	CSS3
  • JavaScript
  •	PHP 
  •	MySQL / MariaDB / PDO

L’application permettra aux utilisateurs de :
  •	s’inscrire et se connecter / se déconnecter
  •	répondre à un QCM de 10 questions choisi aléatoirement depuis la base de donnée
  •	obtenir une note sur 20 
  •	voir les réponses incorrectes avec les bonnes réponses 
  •	consulter leur historique de quiz effectué ainsi que leur moyenne

# Présrequis Pour participer au projet

## 1. Installer XAMPP/MAMP ( Apache + MySQL + PHP )
- [Télécharger XAMPP](https://www.apachefriends.org/fr/index.html)
- Installer → Lancer **XAMPP Control Panel**
- **Démarrer** : Apache (vert) + MySQL (vert)
- [Télécharger MAMP](https://www.mamp.info/en/windows/)
- Installer → Lancer **MAMP Control Panel**
- **Démarrer** : Apache (vert) + MySQL (vert)

## 2. Cloner le projet
Ovrir le terminal et exécuter les lignes suivante une à une:

`cd C:\xampp\htdocs` ( ou `cd C:\MAMP\htdocs` si server local est MAMP )

`git clone https://github.com/ibozag03-glitch/QuizGalaxy.git`

`cd QuizGalaxy`

## 3. Créer la base de donnée
1. Ouvrir : http://localhost/phpmyadmin
2. "Nouvelle base" → nom: projet-web-perso → Créer
3. Onglet SQL → Coller le script BDD → Exécuter

## 4. Configurer la connexion local
Dans le fichier `dataBase.php` effectuer les modifications/vérifications suivantes:

    <?php
    $host = 'localhost';
    $dataBaseUsername = 'root';
    $dataBasePassword = '';
    $dataBaseName = 'QuizGalaxy';
    $dataBaseConnection = mysqli_connect($host, $dataBaseUsername, $dataBasePassword, $dataBaseName);
    if(!$dataBaseConnection){
        die('Erreur de Connection à la base de donnée : '.mysqli_connect_error($dataBaseConnection));
    }
    ?>

Si vous utilisez XAMPP `$dataBasePassword` doit être laissé tel quel. Si vous utilisez MAMP `$dataBasePassword = 'root'`

## 5. Lancer le projet
Pour lancer le projet vous avez deux moyen :
1. Ecrire dans la barre de recherche de votre navigateur le lien suivant : `http://localhost/QuizGalaxy` 
2. Cliquer ici : [QuizGalaxy](http://localhost/QuizGalaxy)

# Arborisation du projet

    quizgalaxy/
    ├── config/
    │   └── dataBase.php                 # Connexion à la base de données (partagé partout où c'est requis)
    ├── assets/                          # Ressources front (styles, scripts JS, images)
    │   ├── css/
    |   |   ├── admin.css                # Styles personnel du dossier admin/
    │   │   └── style.css                # Styles principaux du site (user + admin pour l'instant)
    │   ├── js/
    │   │   ├── app.js                   # JS général (petites interactions, navigation)
    │   │   ├── quiz.js                  # JS spécifique au quiz (timer, interactions QCM simples)
    │   │   └── antiCheat.js             # Mécanismes anti-triche côté front (sur le navigateur de l'utilisateur)
    │   └── images/
    │       └── logo.png                 # Logo de QuizGalaxy
    ├── includes/
    │   ├── header.php                   # En-tête HTML commun (doctype, debut du HTML, <head>, début <body>)
    │   ├── footer.php                   # Pied de page commun (scripts JS, fin du HTML)
    │   └── navbar.php                   # Barre de navigation
    ├── pages/
    │   ├── auth/
    │   │   ├── login.php                # Connexion utilisateur
    │   │   └── register.php             # Inscription utilisateur
    │   ├── user/
    │   │   ├── profil.php               # Profil de l'utilsateur
    │   │   └── mes-favoris.php          # Quiz favoris de l'utilisateur
    │   ├── quiz/
    │   │   ├── createQuiz.php           # Créer un quiz (admin seulement)
    |   |   ├── editQuiz.php             # Gestion des questions (ajout, édition, suppression par l'admin seulement)
    │   │   ├── viewQuiz.php             # Voir un quiz
    |   |   ├── startQuiz.php            # Lancer un quiz (affiche les questions)
    |   |   ├── resultat.php              # Affiche les résultats du quiz
    |   |   ├── history.php              # Affiche l'historique des tentatives de l'utilisateur
    |   |   └── antiCheatService.php     # Règles anti-triche côté serveur
    |   ├── messages/
    |   │   ├── indexMessage.php         # Inbox utilisateur (conversations)
    |   │   ├── conversation.php         # discussion privé entre vendeur et acheteur
    |   │   ├── sendMessage.php          # Envoi de message
    |   │   └── notification.php         # Section pour rester à jour sur les nouveauté
    │   └── admin/
    │       ├── users.php                # Gestion de base des utilisateurs (liste, rôle et état de conncexion des utilisateurs)
    │       └── dashboard.php            # Gestion des activités sur la plateforme par l'admin (Page d'acceuil perso de l'admin)
    ├── index.php                        # Page d'accueil (présentation, boutons "Commencer", etc.)
    ├── logout.php                       # Déconnexion utilisateur
    ├── .gitignore                       # Fichier pour la sécurisation des données (Ignore database.db, /config/dataBase.php, etc)
    └── README.md                        # Instructions installation et présentation du projet

# Étapes de réalisation du projet
1.  Configuration de la connexion à la base de donnée (BDD)
2.  Conception des pages d'Inscription et Conncexion/déconnexion (quizgalaxy/logout.php, pages/auth/login.php & pages/auth/register.php)
3.  Conception de la page utilisateur pour Vérifier l'enregistrement des utilisateurs dans La BDD (pages/admin/users.php)
4.  Conception de la page d'acceuil du site (quizgalaxy/index.php) + redirection après inscription/connexion
5.  Conception de la page profil (pages/user/profil.php)
6.  Conception des pages de création et vue des quiz (pages/quiz/createQuiz.php & pages/quiz/viewQuiz.php)
7.  Conception de la page de lancement du quiz (pages/quiz/startQuiz.php)
8.  Conception de la page d'édition des quiz (pages/quiz/editQuiz.php)
9.  Conception des pages d'affichages des résultats et d'historiques des quiz (pages/quiz/resultat.php & history.php)
10. Conception des pages anti-triche (pages/quiz/antiCheatService.php & assets/js/antiCheat.js)
11. Conception de la page mes favoris pour chaque utilisateur (pages/user/mes-favoris.php)
12. Conception de la page d'acceuil des messageries de l'utilisateur (pages/messages/indexMessages.php)
13. Conception des pages de conversation et d'envois de message entre utilisateur et admin (pages/messages/conversation.php & sendMessage.php)
14. Conception de la page de réception des notifications (pages/messages/notification.php)
15. Conception de la table de gestion des utilisateurs par l'admin (pages/admin/users.php)
16. Conception du dahsboard de l'admin (pages/admin/dashboard.php)
