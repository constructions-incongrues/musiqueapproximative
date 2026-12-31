---
title: Lancer les tests
description: Vérifier la syntaxe, la suite Lime et les conteneurs
sidebar:
  order: 3
---

## Types de tests

Le projet utilise plusieurs types de tests :

- **Tests de syntaxe** : Validation PHP
- **Tests fonctionnels** : Tests Symfony
- **Tests d'intégration** : Tests Docker

## Tests de syntaxe

### Validation PHP

Vérifier que tous les fichiers PHP sont syntaxiquement corrects :

```bash
# Tous les fichiers
find src -name "*.php" -exec php -l {} \;

# Un fichier spécifique
php -l src/apps/frontend/modules/home/actions/actions.class.php
```

Cette commande est exécutée automatiquement dans le workflow CI.

## Tests fonctionnels

:::note
Les tests fonctionnels et une partie des tests unitaires écrivent dans la base
`musiqueapproximative_test`, qui doit exister et porter le schéma. Voir
[Base de test](/musiqueapproximative/guides/developper/preparer-la-base-de-test/). Sans elle, trois
scripts échouent sur le refus du bootstrap de charger des fixtures.
:::

### Tests Symfony

```bash
# Exécuter tous les tests
docker-compose exec php php symfony test:all

# Tests fonctionnels uniquement
docker-compose exec php php symfony test:functional

# Tests unitaires uniquement
docker-compose exec php php symfony test:unit
```

La CI lance la même suite : voir [GitHub Actions](/musiqueapproximative/reference/github-actions/).

## Tests Docker

### Build de l'image

```bash
# Build
docker-compose build

# Build sans cache
docker-compose build --no-cache

# Build d'un service spécifique
docker-compose build php
```

### Tests de démarrage

```bash
# Démarrer les services
docker-compose up -d

# Vérifier l'état
docker-compose ps

# Vérifier les logs
docker-compose logs

# Tester l'accès HTTP
curl -I http://localhost:8080
```

## Tests d'intégration

### Base de données

```bash
# Vérifier la connexion
docker-compose exec php php symfony doctrine:check-schema

# Tester une requête
docker-compose exec db mysql -u root -proot -e "SHOW DATABASES;"
```

### Services

```bash
# Tester PHP-FPM
docker-compose exec php php -v

# Tester Nginx
docker-compose exec nginx nginx -t

# Tester MySQL
docker-compose exec db mysqladmin -u root -proot ping
```

## Ressources

- [Tests Symfony 1.4](https://symfony.com/legacy/doc/gentle-introduction/1_4/en/15-Unit-and-Functional-Testing)
- [Docker Compose](https://docs.docker.com/compose/)
- [GitHub Actions](https://docs.github.com/en/actions)
