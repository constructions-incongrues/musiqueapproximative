---
title: La bascule en PHP 8.3
description: Ce qui a changé le 29 août 2026, et dans quel ordre
sidebar:
  order: 3
---

La contrainte a été élargie le 2026-08-29 : `src/composer.json` déclare désormais
`"php": "^7.4 || ^8.2"`, et le drapeau `--ignore-platform-req` ne subsiste que pour la
branche 8.1 de la matrice. **L'ordre a compté** — le drapeau est tombé pour 8.2 et 8.3 avant
que la contrainte s'élargisse, faute de quoi rien n'aurait vérifié la déclaration.

8.1 n'est pas déclarée supportée, et ne le sera pas : on ne déclare pas une version que
l'hébergement ne peut pas servir. Elle reste dans la matrice comme **témoin** — si 8.2 casse
un jour et que 8.1 passe, le défaut est daté.

**La bascule a eu lieu le 2026-08-29.** La production sert désormais en **PHP 8.3.33**, par le
gestionnaire `plesk-php83-fpm-dedicated`.

Précautions prises avant, et elles valent d'être notées pour la prochaine fois : les jeux
d'extensions de 7.4 et 8.3 ont été comparés terme à terme — identiques sur `mbstring`,
`pdo_mysql`, `iconv`, `zlib`, `xml`, `ctype`, `json`, `intl` — et la contrainte
`^7.4 || ^8.2` était déjà déployée, de sorte qu'aucun `composer install` ne pouvait tomber
sur l'ancienne. C'était le second piège relevé plus bas : sans cette comparaison, un
`mbstring` manquant aurait fait accuser PHP 8 à tort.

Vérifié après bascule : toutes les routes répondent, `json`, `xspf` et `max` s'analysent,
`/posts?format=json` — la route qui avait cassé sous 8.1 — parse, l'API Subsonic répond, et
le journal d'erreurs ne porte **aucune** ligne `fatal`, `warning` ou `deprecated`.

Retour en arrière en une commande :
`plesk bin site --update musiqueapproximative.net -php_handler_id plesk-php74-fpm-dedicated`

**Le conteneur de développement reste en 7.4.33.** C'est un écart assumé : la CI exerce les
quatre versions, et développer sur la version que la production servait hier reste le moyen
le plus sûr de voir venir ce qui casserait un retour arrière.

Cette contrainte est **le seul verrou déclaré de toute la chaîne** — chaque dépendance
annonce déjà PHP 8 de son côté. Elle suffit à faire refuser `composer install` sous 8.1,
ce qui est la raison pour laquelle la branche 8.1 de l'intégration continue passe
`--ignore-platform-req=php` : vérifier avant de déclarer, et non l'inverse. Le jour de la
migration, ce drapeau disparaît et la contrainte s'élargit — dans cet ordre. Cette page établit que la porte
s'ouvre. La franchir se décide séparément, avec une production à surveiller.
