---
title: Mesurer la couverture
description: Connaître les lignes qu'aucun test unitaire n'exécute
sidebar:
  order: 5
---

La cible est de 90 % des lignes. Elle est fixée par l'ADR-0007, tests
(`docs/adr/ontrack-engineering/ADR-0007-tests.md`), et la CI échoue en dessous.

```bash
mise run couverture
```

La commande affiche le taux de chaque fichier et les lignes qu'aucun test n'exécute. En CI,
le taux paraît en annotation sur la pull request. Le détail est dans le résumé du workflow
« Tests ».

## Ce qui est compté

- Seuls les tests de `src/test/unit/` comptent. Les tests fonctionnels parcourent aussi ce
  code, mais l'ADR les écarte de la mesure.
- Le code mesuré est celui qui est écrit à la main : `apps/`, `config/`, `lib/`,
  `sfDesastrePlugin` et `web/router.php`.
- Sont écartés les gabarits, les classes `base/`, les migrations, les contrôleurs frontaux
  et les bibliothèques tierces.

## Comment c'est mesuré

`src/test/bin/couverture.php` lance chaque test unitaire avec l'extension PCOV, qui relève
les lignes exécutées. Elle est installée dans l'image Docker de développement et dans la CI,
jamais en production. Après une mise à jour du dépôt, `mise run build` l'ajoute à une image
déjà construite.

`phpdbg`, livré avec PHP, a servi un temps sous PHP 7.4. Sous PHP 8.3, il plante à chaque
mesure.

Voir aussi [Écrire un test](/musiqueapproximative/guides/developper/ecrire-un-test/).
