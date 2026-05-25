# TP E-commerce Symfony

Projet Symfony pour un TP e-commerce.

## Technologies

- Symfony 7
- Doctrine ORM
- Twig
- MySQL 8
- Docker Compose

## Lancement sur Linux

```bash
docker compose down -v
docker compose up -d --build
docker compose exec php composer install --no-scripts
docker compose exec php rm -rf var/cache/*
docker compose exec php php bin/console cache:clear
docker compose exec php php bin/console doctrine:database:create --if-not-exists
docker compose exec php php bin/console doctrine:migrations:migrate -n
docker compose exec php php bin/console app:load-sample-data
```

Ouvrir ensuite :

```text
http://localhost
```

## Identifiants de test

```text
Email : admin@test.com
Mot de passe : password
```

## Fonctionnalités

- Affichage des produits
- Affichage des catégories
- Détail d’un produit
- Panier en session
- Inscription
- Connexion / déconnexion
- Profil sécurisé
- Pages d’erreurs personnalisées
```
