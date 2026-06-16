# Migration gratuite vers InfinityFree

Ce guide explique comment mettre en ligne l'application de bibliotheque UNIKAM sur un hebergement gratuit PHP.

## Hebergeur conseille

Pour ce TP, InfinityFree est un bon choix parce qu'il propose :

- hebergement gratuit ;
- support de PHP ;
- sous-domaine gratuit ;
- gestionnaire de fichiers en ligne ;
- support des fichiers `.htaccess` ;
- possibilite d'activer SSL/HTTPS.

## 1. Creer le compte

1. Aller sur `https://www.infinityfree.com/`.
2. Cliquer sur inscription / sign up.
3. Creer un compte avec une adresse email.
4. Valider l'email si le site le demande.

## 2. Creer un hebergement

1. Dans le tableau de bord, cliquer sur creer un compte d'hebergement.
2. Choisir un sous-domaine gratuit.
3. Exemple : `bibliounikam.infinityfreeapp.com`.
4. Attendre l'activation du compte.

## 3. Ouvrir le gestionnaire de fichiers

1. Entrer dans le panneau de controle VistaPanel.
2. Ouvrir File Manager / Gestionnaire de fichiers.
3. Entrer dans le dossier `htdocs`.

Important : sur InfinityFree, les fichiers du site doivent etre dans `htdocs`.

## 4. Envoyer les fichiers

Depuis le ZIP `biblioth-deploiement.zip`, envoyer dans `htdocs` :

- `index.php`
- `style.css`
- `.htaccess`
- `README.md`
- `HEBERGEMENT.md`
- le dossier `data`

Si le gestionnaire de fichiers n'accepte pas bien le ZIP, envoyer les fichiers un par un.

## 5. Verifier le dossier data

Le dossier `data` doit contenir :

- `.htaccess`
- `books.json`
- `loans.json`
- `students.json`

Ces fichiers servent de petite base de donnees locale pour le TP.

## 6. Tester le site

Ouvrir le sous-domaine choisi, par exemple :

`https://bibliounikam.infinityfreeapp.com`

Tester ensuite :

1. creation d'un compte etudiant ;
2. connexion bibliothecaire ;
3. ajout d'un livre ;
4. emprunt d'un livre ;
5. rapport du directeur.

## 7. Tester la protection des donnees

Essayer d'ouvrir :

`https://votre-site/data/books.json`

Le navigateur doit refuser l'acces. Si le fichier JSON s'affiche, il faut verifier les fichiers `.htaccess`.

## 8. Comptes administratifs

Les comptes fixes sont dans `index.php`, dans le tableau `$staffUsers`.

Avant de montrer le site, garder des mots de passe propres, par exemple :

- bibliothecaire : `bibliothecaire`
- directeur : `directeur`

Ne pas mettre de vrais mots de passe personnels dans un TP.

## 9. Limite importante

Cette application utilise JSON pour rester simple. C'est acceptable pour un travail pratique academique.

Pour une vraie bibliotheque en production, il faudrait migrer vers MySQL et utiliser `password_hash()` / `password_verify()` pour proteger les mots de passe.
