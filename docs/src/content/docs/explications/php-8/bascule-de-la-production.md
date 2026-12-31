---
title: La bascule en PHP 8.3
description: Ce qui a changé le 29 août 2026, et dans quel ordre
sidebar:
  order: 3
---

La contrainte a été élargie le 2026-08-29, une fois 8.2 et 8.3 vérifiées. Elle est
resserrée le 2027-01-01 : `src/composer.json` déclare `"php": "~8.3.0"`, la seule version
que la suite exerce encore.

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

**Le retour à 7.4 n'est plus une simple commande.** Composer refuse désormais cette version.
Il faudrait d'abord élargir la contrainte et remettre 7.4 dans la suite de tests.
