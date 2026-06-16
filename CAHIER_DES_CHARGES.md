# Cahier des charges

## 1. Intitule du projet

Application web de gestion de bibliotheque pour l'UNIKAM.

## 2. Contexte

Le bibliothecaire Fidele Masengo gere les livres, les emprunts et les rapports avec des cahiers papier. Cette methode provoque des difficultes dans la recherche des livres, le controle du stock et le suivi des emprunts.

## 3. Probleme a resoudre

Le systeme manuel ne permet pas de connaitre rapidement :

- les livres disponibles ;
- les livres empruntes ;
- les etudiants ayant emprunte des livres ;
- l'etat du stock ;
- les statistiques mensuelles de la bibliotheque.

## 4. Objectif du projet

Developper une application simple permettant de gerer les livres, les emprunts, les retours, les recherches et les rapports mensuels.

## 5. Utilisateurs cibles

### Bibliothecaire

Il est responsable de la gestion quotidienne de la bibliotheque.

### Etudiant

Il cherche les livres disponibles dans la bibliotheque.

### Directeur

Il consulte les statistiques et le rapport mensuel.

## 6. Besoins fonctionnels

### Gestion des utilisateurs

- Connexion du bibliothecaire.
- Connexion du directeur.
- Creation d'un compte etudiant.
- Connexion de l'etudiant.
- Separation des acces selon le role.

### Gestion des livres

- Ajouter un livre.
- Enregistrer le titre du livre.
- Enregistrer l'auteur.
- Enregistrer la categorie.
- Enregistrer le nombre d'exemplaires.
- Afficher le stock disponible.
- Rechercher un livre par titre, auteur ou categorie.

### Gestion des emprunts

- Enregistrer le nom de l'etudiant.
- Enregistrer le matricule de l'etudiant.
- Choisir le livre emprunte.
- Enregistrer la date prevue de retour.
- Diminuer automatiquement le stock apres l'emprunt.

### Gestion des retours

- Afficher les emprunts en cours.
- Confirmer le retour d'un livre.
- Augmenter automatiquement le stock apres le retour.

### Rapport mensuel

- Selectionner un mois.
- Afficher le nombre d'emprunts du mois.
- Afficher le nombre de retards.
- Afficher le nombre d'etudiants inscrits.
- Lister les emprunts du mois.

## 7. Besoins non fonctionnels

- L'application doit etre simple a utiliser.
- L'interface doit etre claire et lisible.
- L'application doit fonctionner avec XAMPP.
- L'application doit pouvoir etre hebergee sur un serveur PHP.
- Les donnees doivent etre conservees localement dans des fichiers JSON.
- Le dossier des donnees doit etre protege contre l'acces direct.

## 8. Contraintes techniques

- Langages imposes : PHP, HTML et CSS.
- Pas d'obligation d'utiliser une base de donnees.
- Fonctionnement sans internet en local.
- Hebergement possible sur un serveur PHP gratuit.

## 9. Architecture du projet

- `index.php` : fichier principal contenant la logique PHP et les pages HTML.
- `style.css` : fichier de mise en forme.
- `data/books.json` : stockage des livres.
- `data/loans.json` : stockage des emprunts.
- `data/students.json` : stockage des comptes etudiants.
- `.htaccess` : protection de l'application.
- `data/.htaccess` : protection des fichiers de donnees.

## 10. Comptes administratifs

Les comptes fixes sont :

- Bibliothecaire : `bibliothecaire`
- Directeur : `directeur`

Les mots de passe sont configures dans le fichier `index.php`.

## 11. Livrables attendus

- Code source de l'application.
- Fichier CSS.
- Dossier de donnees.
- Guide d'hebergement.
- Rapport de projet.
- Cahier des charges.
- Manuel utilisateur.

## 12. Critere d'acceptation

Le projet est accepte si :

- le bibliothecaire peut ajouter un livre ;
- l'etudiant peut creer son compte ;
- l'etudiant peut rechercher un livre ;
- le bibliothecaire peut enregistrer un emprunt ;
- le stock change automatiquement ;
- le directeur peut consulter le rapport mensuel ;
- les fichiers de donnees ne sont pas consultables directement dans le navigateur.
