---
title: Écrire un test
description: Ajouter un test fonctionnel, et connaître l'effet du cache
sidebar:
  order: 4
---

Créer un fichier de test dans `src/test/functional/` :

```php
<?php

include(dirname(__FILE__).'/../bootstrap/functional.php');

$browser = new sfTestFunctional(new sfBrowser());

$browser->
  get('/')->
  with('request')->begin()->
    isParameter('module', 'home')->
    isParameter('action', 'index')->
  end()->
  with('response')->begin()->
    isStatusCode(200)->
    checkElement('body', '!/This is a temporary page/')->
  end()
;
```

## L'environnement de test met en cache

`settings.yml` déclare `cache: true` pour l'environnement `test`. Ce n'est pas un détail de
configuration : c'est ce qui permet à la suite d'observer **ce que voit le deuxième
visiteur**, là où se sont produits les bugs de cette zone. Un désastre dont les options
n'étaient injectées qu'à la production de la page, ou un `Content-Type` réécrit après
l'écriture de l'entrée, ne se voient pas autrement.

Deux conséquences pour qui écrit un test :

- `test/bootstrap/functional.php` vide le répertoire de cache à chaque fichier. L'isolation
  entre fichiers est donc acquise, sans rien faire.
- **À l'intérieur d'un même fichier, deux demandes de la même adresse renvoient la même
  réponse.** La seconde vient du cache. C'est voulu, mais c'est un piège si on attend une
  réponse fraîche : varier l'adresse, ou vider le cache entre les deux.

`src/test/functional/frontend/desastreCacheTest.php` montre le motif.

## Couverture de code

:::note
La couverture de code n'est pas encore configurée pour ce projet.
:::

Pour l'ajouter, installer PHPUnit avec Xdebug :

```bash
# Dans le Dockerfile
RUN pecl install xdebug && docker-php-ext-enable xdebug

# Générer le rapport
phpunit --coverage-html coverage/
```

## Bonnes pratiques

### Avant de commiter

1. **Vérifier la syntaxe** : `find src -name "*.php" -exec php -l {} \;`
1. **Tester localement** : Vérifier que l'application fonctionne
1. **Vérifier Docker** : `docker-compose build`

### Avant de merger

1. **CI passant** : Vérifier que tous les tests CI sont verts
1. **Review** : Faire reviewer le code
1. **Tests manuels** : Tester les nouvelles fonctionnalités

## Debugging des tests

### Tests qui échouent

1. **Lire les logs** : Comprendre l'erreur
1. **Reproduire localement** : Exécuter le test en local
1. **Debugger** : Utiliser `var_dump()` ou Xdebug
1. **Corriger** : Fixer le problème
1. **Re-tester** : Vérifier que ça fonctionne

### Tests lents

1. **Profiler** : Identifier les goulots d'étranglement
1. **Optimiser** : Améliorer les requêtes SQL
1. **Cacher** : Utiliser le cache Symfony
1. **Paralléliser** : Exécuter les tests en parallèle
