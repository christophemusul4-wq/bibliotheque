# Mise en ligne de la bibliotheque UNIKAM

## 1. Choisir un hebergement

Il faut un hebergement qui supporte PHP. Une base de donnees MySQL n'est pas obligatoire pour cette version, car les donnees sont stockees dans des fichiers JSON.

Exemples possibles :
- Hebergement cPanel avec PHP.
- Hebergement gratuit PHP pour test academique.
- Serveur de l'universite si PHP est active.

## 2. Fichiers a envoyer

Envoyer tout le contenu du dossier `biblioth` :

- `index.php`
- `style.css`
- `README.md`
- `.htaccess`
- dossier `data`

Le dossier `data` doit rester sur le serveur, car il contient les livres, les emprunts et les comptes etudiants.

## 3. Ou mettre les fichiers ?

Sur un hebergement cPanel, il faut generalement mettre les fichiers dans :

- `public_html/` si le site doit s'ouvrir directement avec le nom de domaine.
- `public_html/biblioth/` si le site doit s'ouvrir avec `domaine.com/biblioth`.

## 4. Permissions importantes

Le dossier `data` doit pouvoir etre modifie par PHP, sinon l'ajout des livres et des comptes etudiants ne fonctionnera pas.

Permissions conseillees :
- dossiers : `755`
- fichiers : `644`

Si l'ecriture ne marche pas, essayer temporairement `775` sur le dossier `data`.

## 5. Protection des donnees

Deux fichiers `.htaccess` ont ete ajoutes :

- `.htaccess` a la racine du projet.
- `data/.htaccess` dans le dossier des donnees.

Ils servent a empecher les visiteurs de lire directement les fichiers JSON dans le navigateur.

## 6. Comptes administratifs

Les comptes fixes sont dans `index.php` :

- bibliothecaire : `bibliothecaire`
- directeur : `directeur`

Avant de publier officiellement, il faut changer les mots de passe dans le tableau `$staffUsers`.

## 7. Adresse du site

Apres l'envoi, tester dans le navigateur :

- `https://votre-domaine.com/`
- ou `https://votre-domaine.com/biblioth/`

## 8. Remarque academique

Cette version est simple et adaptee a un travail pratique. Pour une vraie application professionnelle, il faudrait utiliser une base de donnees MySQL et chiffrer tous les mots de passe.
