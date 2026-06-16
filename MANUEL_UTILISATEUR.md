# Manuel utilisateur

## 1. Presentation

Cette application permet de gerer la bibliotheque de l'UNIKAM. Elle est utilisee par trois types d'utilisateurs : le bibliothecaire, l'etudiant et le directeur.

## 2. Lancement en local avec XAMPP

1. Ouvrir XAMPP.
2. Demarrer Apache.
3. Placer le projet dans `C:\xampp\htdocs\biblioth`.
4. Ouvrir le navigateur.
5. Aller a l'adresse : `http://localhost/biblioth`.

## 3. Page d'accueil

La page d'accueil contient deux parties principales :

- un formulaire de connexion ;
- un formulaire de creation de compte etudiant.

## 4. Creation d'un compte etudiant

Pour creer un compte etudiant :

1. Aller sur la page d'accueil.
2. Remplir le nom complet.
3. Remplir le matricule.
4. Choisir un nom utilisateur.
5. Choisir un mot de passe d'au moins 4 caracteres.
6. Cliquer sur `Creer le compte`.

Apres la creation, l'etudiant peut se connecter avec son nom utilisateur et son mot de passe.

## 5. Connexion

Pour se connecter :

1. Entrer le nom utilisateur.
2. Entrer le mot de passe.
3. Cliquer sur `Se connecter`.

Comptes administratifs :

- Bibliothecaire : `bibliothecaire`
- Directeur : `directeur`

Les mots de passe sont fournis par l'administrateur du projet.

## 6. Utilisation par l'etudiant

L'etudiant peut :

- rechercher un livre ;
- voir le titre du livre ;
- voir l'auteur ;
- voir la categorie ;
- voir si le livre est disponible ou indisponible.

Etapes :

1. Se connecter avec un compte etudiant.
2. Utiliser la barre de recherche.
3. Entrer le titre, l'auteur ou la categorie.
4. Cliquer sur `Chercher`.
5. Lire le resultat dans le tableau des livres.

## 7. Utilisation par le bibliothecaire

Le bibliothecaire peut gerer les livres et les emprunts.

### Ajouter un livre

1. Se connecter comme bibliothecaire.
2. Aller dans la partie `Ajouter un livre`.
3. Remplir le titre.
4. Remplir l'auteur.
5. Remplir la categorie.
6. Indiquer le nombre d'exemplaires.
7. Cliquer sur `Ajouter`.

### Enregistrer un emprunt

1. Se connecter comme bibliothecaire.
2. Aller dans la partie `Enregistrer un emprunt`.
3. Choisir le livre dans la liste.
4. Entrer le nom de l'etudiant.
5. Entrer le matricule.
6. Choisir la date prevue de retour.
7. Cliquer sur `Enregistrer`.

Apres l'enregistrement, le stock disponible diminue automatiquement.

### Confirmer un retour

1. Se connecter comme bibliothecaire.
2. Aller dans la partie `Emprunts en cours`.
3. Chercher l'emprunt concerne.
4. Cliquer sur `Retour`.

Apres le retour, le stock disponible augmente automatiquement.

## 8. Utilisation par le directeur

Le directeur peut consulter le rapport mensuel.

Etapes :

1. Se connecter comme directeur.
2. Aller dans la partie `Rapport mensuel`.
3. Choisir le mois a consulter.
4. Cliquer sur `Afficher`.

Le rapport affiche :

- le mois choisi ;
- le nombre d'etudiants inscrits ;
- les emprunts du mois ;
- les retards actuels ;
- la liste des emprunts du mois.

## 9. Recherche d'un livre

La recherche est disponible pour tous les utilisateurs connectes.

On peut chercher par :

- titre ;
- auteur ;
- categorie.

## 10. Deconnexion

Pour quitter la session :

1. Cliquer sur `Quitter` en haut de la page.
2. L'utilisateur revient a la page d'accueil.

## 11. Conseils d'utilisation

- Toujours confirmer le retour d'un livre lorsqu'il est ramene.
- Verifier la disponibilite avant d'enregistrer un emprunt.
- Ne pas supprimer manuellement les fichiers du dossier `data`.
- Faire une copie du dossier `data` avant une mise en ligne ou une modification importante.

## 12. Problemes possibles

### Le site ne s'ouvre pas en local

Verifier que Apache est demarre dans XAMPP.

### Les donnees ne s'enregistrent pas

Verifier que le dossier `data` existe et que PHP peut ecrire dedans.

### Un etudiant ne peut pas creer son compte

Verifier que le nom utilisateur n'existe pas deja.

### Le rapport mensuel est vide

Verifier qu'il y a eu des emprunts pendant le mois selectionne.
