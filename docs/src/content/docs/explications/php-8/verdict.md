---
title: Compatibilité PHP 8
description: La montée de PHP 7.4 à 8.3, et ce qui a été mesuré
sidebar:
  order: 1
---

Le projet tourne en PHP 8.3 depuis le 2026-08-29. C'est la seule version prise en charge
depuis le 2027-01-01 : la suite de tests, `src/composer.json` et le conteneur de
développement n'en connaissent plus d'autre.

Le reste de la page raconte la montée depuis 7.4 : ce qui a été mesuré, quand, avec quoi,
et ce que la mesure ne prouve pas.

## Ce que l'hébergement peut servir

Un verdict rendu sur une version que l'hébergement ne propose pas est un verdict sans
objet : il donne le sentiment d'une porte ouverte sur un mur. Cet inventaire vient donc
avant le verdict.

| Relevé                          | Valeur                                                                                                                                  |
| ------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------- |
| Relevé le                       | 2026-08-29, sur l'hébergement de production                                                                                             |
| Versions proposées              | **7.4, 8.2, 8.3** — et rien d'autre. `apt-cache search ^plesk-php` ne connaît que `plesk-php74`, `plesk-php82`, `plesk-php83`.          |
| Version servie                  | 7.4.33 au moment du relevé ; 8.3.33 après la bascule du même jour                                                                       |
| **PHP 8.1 est hors d'atteinte** | Ni installée, ni installable. Or c'est la seule version sur laquelle portait le verdict du 2026-08-19. La cible mesurée n'existait pas. |

Cet inventaire dépend de l'hébergeur et changera sans prévenir : c'est pourquoi il porte sa
date. Le reproduire tient en deux commandes — `ls -d /opt/plesk/php/*/` et
`apt-cache search ^plesk-php`.

## Verdict

| Relevé           | Valeur                                                                                                                                                                                 |
| ---------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Verdict          | **Atteignable, et sur les versions qu'on peut réellement servir.** La suite complète passe sous 8.2 et sous 8.3, sans une seule dépréciation.                                          |
| Mesuré le        | 2026-08-29 pour 8.2 et 8.3 ; 2026-08-19 pour 8.1                                                                                                                                       |
| Interpréteurs    | PHP **8.3.33 (production depuis le 2026-08-29)**, 7.4.33 (développement), 8.1.34 (témoin), 8.2.33                                                                                      |
| Base             | MariaDB 10.11, la version de production                                                                                                                                                |
| Résultat         | 290 unitaires, 402 fonctionnels frontend, 4 fonctionnels admin — **verts sur 8.2 comme sur 8.3**                                                                                       |
| Diagnostics émis | **Aucune dépréciation, aucun avertissement, aucune erreur fatale.** Seules 28 `Notice: tempnam()` remontent, et elles viennent de Lime — le cadre de test, jamais servi à un visiteur. |

Voir aussi [ce que ce verdict ne prouve pas](/musiqueapproximative/explications/php-8/limites-du-verdict/).
