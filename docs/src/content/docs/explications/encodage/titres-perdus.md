---
title: Les titres perdus
description: Dix-huit ans de caractères détruits à l'écriture
sidebar:
  order: 1
---

Pendant dix-huit ans, la base de production a stocké les titres et les auteurs en
`latin1`. Tout caractère hors de ce jeu — cyrillique, japonais, polonais, vietnamien,
letton, hongrois, turc — y était remplacé par un point d'interrogation **à l'écriture**,
sans message, sans avertissement et sans trace.

La cause est supprimée depuis le 18 août 2026 : la base est en `utf8mb4` et la
connexion aussi. Cette page ne traite pas la cause, elle traite ce qu'elle a déjà détruit.

:::caution
La destruction a lieu **au moment de l'écriture**, pas à la lecture. Une sauvegarde
antérieure porte donc exactement les mêmes points d'interrogation. **Il n'existe aucune
copie intacte de ces métadonnées dans le système.**

Les seules personnes qui savent ce qui avait été saisi sont celles qui l'ont saisi.
:::

## Pourquoi

La base est en `latin1`. Tout caractère hors cp1252 saisi par un contributeur y est
remplacé par `?` à l'écriture, définitivement.

| saisi                    | ce que la base en fait | après migration |
| ------------------------ | ---------------------- | --------------- |
| `Sigur Rós`, `für Elise` | intact                 | intact          |
| `Paweł Zadrożniak`       | `Pawe? Zadro?niak`     | intact          |
| `Сергей Прокофьев`       | `?????? ?????????`     | intact          |
| `🎵`                     | `?`                    | intact          |

Au relevé qui a motivé cette migration : **81 morceaux** ont un titre ou un auteur
détruit, **37 contributeurs** sont concernés, et **cinq dégâts datent de 2026**. Sur
8 097 morceaux et dix-huit ans, **pas un seul caractère hors cp1252 n'avait survécu**.

:::note
**Ce paragraphe décrit l'avant. La migration a eu lieu, et elle tient — relevé le
2026-08-29 sur `/encodage`, qui interroge la production :**

| Relevé                           | Valeur                                |
| -------------------------------- | ------------------------------------- |
| `caracteres_hors_cp1252_stockes` | **2** — dernier le 2026-08-19 à 21:05 |
| `titres_alteres_en_base`         | 60                                    |
| `encodage_constate`              | `utf8mb4`                             |

Le premier chiffre est celui qui compte : **deux morceaux portent désormais un caractère
que la base détruisait**. La démonstration manquait encore le 2026-08-18 — un extrait de
production de ce jour-là n'en contenait aucun, sur 73 174 chaînes. Elle existe depuis le
lendemain, et elle vient d'un contributeur réel, pas d'un test.

Le second corrige un chiffre qui a circulé à deux valeurs dans ce dépôt — 81 ici, 56 dans
le plan de release. Aucune des deux : **60**, compté par la production elle-même avec la
requête que sert `/encodage`. C'est cette source qui fait foi, pas une page.
:::
