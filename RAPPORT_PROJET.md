# Rapport de projet

## Sujet

Mise en place d'une application web de gestion de bibliotheque pour le bibliothecaire Fidele Masengo de l'UNIKAM.

## 1. Introduction

La bibliotheque de l'UNIKAM etait geree manuellement dans des cahiers papier. Cette methode rendait difficile la recherche des livres, le suivi des emprunts, la mise a jour du stock et la production des rapports mensuels pour la direction.

Pour resoudre ce probleme, une application web simple a ete developpee avec les langages PHP, HTML et CSS. Elle fonctionne en local avec XAMPP et peut aussi etre mise en ligne sur un hebergement PHP gratuit.

## 2. Objectif general

L'objectif general du projet est de faciliter la gestion de la bibliotheque de l'UNIKAM en remplacant le cahier papier par une application informatique simple.

## 3. Objectifs specifiques

- Ajouter les livres disponibles dans la bibliotheque.
- Consulter la disponibilite d'un livre.
- Permettre aux etudiants de rechercher un livre.
- Enregistrer les emprunts effectues par les etudiants.
- Confirmer le retour d'un livre emprunte.
- Mettre a jour le stock automatiquement apres un emprunt ou un retour.
- Produire un rapport mensuel pour le directeur.
- Donner des acces differents selon le profil de l'utilisateur.

## 4. Technologies utilisees

- PHP : traitement des formulaires, gestion des sessions et manipulation des donnees.
- HTML : structure des pages de l'application.
- CSS : mise en forme de l'interface utilisateur.
- JSON : stockage simple des livres, emprunts et comptes etudiants.
- XAMPP : serveur local pour executer PHP.

## 5. Description de l'application

L'application comporte trois types d'utilisateurs :

- Bibliothecaire : il ajoute les livres, enregistre les emprunts, confirme les retours et suit le stock.
- Etudiant : il cree son compte, se connecte et recherche les livres disponibles.
- Directeur : il consulte le rapport mensuel de la bibliotheque.

Les comptes administratifs sont predefinis dans le code PHP, tandis que les comptes etudiants sont crees depuis la page d'accueil.

## 6. Fonctionnement du systeme

Au demarrage, l'application verifie si le dossier `data` existe. Si ce dossier n'existe pas, il est cree automatiquement. Les fichiers suivants servent au stockage :

- `books.json` : liste des livres.
- `loans.json` : liste des emprunts.
- `students.json` : liste des comptes etudiants.

Lorsqu'un livre est emprunte, le nombre d'exemplaires disponibles diminue automatiquement. Lorsqu'un livre est retourne, ce nombre augmente automatiquement.

## 7. Securite et acces

L'application utilise les sessions PHP pour identifier l'utilisateur connecte. Chaque role voit uniquement les fonctions qui lui sont autorisees.

Le dossier `data` est protege par un fichier `.htaccess` afin d'empecher l'acces direct aux fichiers JSON depuis le navigateur.

## 8. Resultats obtenus

Le projet permet maintenant :

- une gestion plus rapide des livres ;
- une meilleure visibilite sur le stock ;
- un suivi clair des emprunts ;
- une recherche simple pour les etudiants ;
- la production d'un rapport mensuel pour le directeur.

## 9. Limites du projet

Cette application est adaptee a un travail pratique academique. Cependant, pour une utilisation professionnelle, certaines ameliorations seraient necessaires :

- utilisation d'une base de donnees MySQL ;
- chiffrement des mots de passe avec `password_hash()` ;
- ajout d'un module de suppression ou modification avancee des livres ;
- sauvegarde automatique des donnees ;
- export du rapport en PDF ou Excel.

## 10. Conclusion

Ce projet montre comment PHP, HTML et CSS peuvent etre utilises pour resoudre un probleme concret de gestion. L'application remplace le cahier papier par un outil simple, accessible et adapte aux besoins de la bibliotheque de l'UNIKAM.
