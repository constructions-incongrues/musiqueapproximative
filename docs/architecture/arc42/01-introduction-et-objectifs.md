# 1. Introduction et objectifs

Musique Approximative publie chaque jour un morceau choisi par un membre du collectif, avec
un texte qui dit pourquoi. Le site ressemble à une émission plus qu'à une bibliothèque : il
s'ouvre sur le dernier morceau, jamais sur un catalogue.

## Ce que fait le site

- Il fait écouter un morceau et enchaîne sur le suivant.
- Il laisse les contributeurs publier leurs morceaux.
- Il sert le même contenu dans des formats ouverts : flux RSS, JSON, XSPF, oEmbed et API Subsonic.
- Il altère certaines pages au hasard, avec des « désastres » visuels ou sonores.

Le détail de chaque comportement est dans [les spécifications](../../../openspec/specs/).

## Objectifs de qualité

| Priorité | Objectif        | Ce que cela veut dire                                                              |
| -------- | --------------- | ---------------------------------------------------------------------------------- |
| 1        | Écoute continue | La musique ne se coupe pas quand on change de page                                 |
| 2        | Longévité       | Le site tourne depuis plus de quinze ans et doit rester réparable par une personne |
| 3        | Ouverture       | Les morceaux se lisent hors du site, sans compte                                   |
| 4        | Discrétion      | Consulter une page n'annonce pas le visiteur à un tiers                            |

Les scénarios qui les vérifient sont dans [la section 10](10-exigences-de-qualite.md).
Le dernier objectif garde une exception : voir [la section 11](11-risques-et-dette.md).

## Parties prenantes

| Qui                             | Ce qu'il attend                                                |
| ------------------------------- | -------------------------------------------------------------- |
| Visiteur                        | Écouter tout de suite, sans compte                             |
| Contributeur                    | Publier un morceau et son texte sans aide technique            |
| Consommateur d'un format ouvert | Un contrat stable et conforme à ce qui est servi               |
| Mainteneur                      | Comprendre et réparer seul, et décider de chaque mise en ligne |
