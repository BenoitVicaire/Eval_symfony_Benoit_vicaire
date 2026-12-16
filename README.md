## SETUP 
```
git clone https://github.com/BenoitVicaire/Eval_symfony_Benoit_vicaire.git
cd Eval_symfony
composer install
```

## BDD
Créer `.env.local` & renseigner:
```
DATABASE_URL="mysql://utilisateur:motdepasse@127.0.0.1:3306/eval_blog?serverVersion=8.0&charset=utf8mb4"
```

Puis :
```
symfony console doctrine:database:create --if-not-exists
symfony console doctrine:migrations:migrate
```

## DEMARER LE SERVEUR
`symfony serve -d`

## Données de tests:
`symfony d:f:l`
## CREER UN COMPTE ADMIN ##
Tapez `symfony app:create-admin` dans un terminal et remplissez les champs demandés.

## Features terminées :
- Articles : Liste, détail, filtrage, create, update, delete, 'Mes articles'
- Authentification : Inscription, connexion, déconnexion,
- Admin: Gestion des catégories
- Création de compte admin par ligne de commande.
- Navbar

## Limitation :
- Les catégories ne peux pas être modifiées.

## Tester les droits d'accès
1. Sans connexion, ouvrir `/article/create` : redirection vers `/login`.
2. Avec `user@example.com`, ouvrir `/admin/categories` : erreur 403.
3. Avec le même compte, ouvrir la modification de l'article de l'admin : erreur 403.
4. Avec `admin@example.com`, modifier l'article de l'utilisateur : autorisé.
