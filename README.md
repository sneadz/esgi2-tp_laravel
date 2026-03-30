# TP Laravel - To-Do List

Petit projet de To-Do List fait en Laravel pour le cours.

## Installation

1. On récupère le projet : `git clone ...`
2. `composer install`
3. On crée le fichier `.env` et on génère la clé : `php artisan key:generate`
4. On configure la base de données dans le `.env`
5. On lance les migrations : `php artisan migrate`
6. Pour lancer le serveur : `php artisan serve`

## Ce qu'il y a dedans

- Liste des tâches (récupérées de la base de données)
- Ajout de nouvelles tâches via un formulaire
- Utilisation de Bootstrap pour le style
