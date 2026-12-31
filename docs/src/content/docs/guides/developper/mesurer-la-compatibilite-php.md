---
title: Mesurer la compatibilité PHP
description: Rejouer la suite sous une autre version de PHP
sidebar:
  order: 7
---

## Reproduire la mesure

```bash
docker run --rm --network musiqueapproximative_default \
  -v "$PWD/src:/app" -v /app/cache -v /app/log -w /app php:8.3-cli sh -c '
  docker-php-ext-install pdo_mysql >/dev/null 2>&1
  php symfony test:unit
  php symfony test:functional frontend
  php symfony test:functional admin'
```

Les deux volumes anonymes sur `cache/` et `log/` ne sont pas décoratifs : sans eux, le
cache du conteneur de développement fait échouer la mesure pour une raison qui n'a rien à
voir avec PHP 8.

## Comment le verdict reste vrai

Un chiffre écrit dans une page vieillit sans prévenir. C'est arrivé quatre fois dans
cette release.

La suite tourne donc à chaque pull request sous la version servie, dans
`.github/workflows/tests.yml`. Pour préparer une montée, on ajoute la version visée à la
matrice, avec le même statut bloquant.

Pendant la montée, la matrice a payé dès ses deux premières exécutions, en trouvant deux défauts que la
mesure locale n'avait pas vus : la contrainte `php` de `composer.json`, invisible tant que
`vendor/` était déjà installé, et l'échec de `doctrine:insert-sql` décrit plus haut,
invisible tant que la base de test existait déjà.

Une passe seulement consultative aurait viré au rouge permanent puis à l'ignorance —
c'est le mode de défaillance habituel des vérifications facultatives, et il vaut mieux ne
pas en ajouter que d'en ajouter sans dents.

Le contrôle a été vérifié par l'échec avant d'être déclaré bon : le garde retiré,
`test:unit` rend un code 1 sous 7.4 en nommant les assertions, et la suite fonctionnelle
rend un code 1 sous 8.1 en nommant `sfGuardUser.class.php` et sa ligne.
