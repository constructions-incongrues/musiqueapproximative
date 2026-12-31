---
title: Relevé des morceaux altérés
description: Combien de titres l'encodage a détruits, et comment ils ont été comptés
sidebar:
  order: 1
---

Mesuré sur la production le 18 août 2026, depuis le catalogue public.

|                                               |                 |
| --------------------------------------------- | --------------- |
| Morceaux au catalogue                         | 8 098           |
| Morceaux dont le titre ou l'auteur est altéré | **85** (1,05 %) |
| Contributeurs concernés                       | **37**          |
| Premier dommage                               | 2008-06-19      |
| Dernier dommage                               | 2026-07-27      |

Un morceau sur cent. C'est peu en proportion et beaucoup en absolu : ce sont
85 morceaux dont personne ne peut plus lire le titre.

## Deux populations, deux espoirs différents

| Période       | Morceaux | Ce qu'on peut en attendre                                                                                                                                   |
| ------------- | -------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------- |
| 2022 et après | **23**   | Chez 9 contributeurs, tous actifs. Se souvenir d'un morceau posté il y a trois ans est plausible. C'est là que la reconstitution a une chance réelle.       |
| Avant 2022    | **62**   | Jusqu'à 2008. Se souvenir de ce qu'on a saisi en 2009 n'est pas se souvenir de la semaine dernière. La plupart ne seront pas retrouvés, et il faut le dire. |

## Contributeurs les plus touchés

| Contributeur  | Morceaux |
| ------------- | -------- |
| oyibo         | 9        |
| bertier       | 8        |
| sinead        | 5        |
| johan         | 5        |
| mccimperatriz | 4        |
| glafouk       | 3        |
| fourmi        | 3        |
| djmixme       | 3        |

## Méthode, pour que ce relevé soit refaisable

Les données viennent du catalogue public, non d'un accès à la base :

```bash
curl -s "https://www.musiqueapproximative.net/posts?format=json"
```

Un morceau est retenu lorsque son titre ou son auteur porte un point d'interrogation
**collé à une lettre** ou **répété** — `Bj?rk`, `??????`. Un point d'interrogation isolé en
fin de phrase est une ponctuation légitime et n'est pas compté.

:::note
Ce critère est une heuristique, pas une preuve. Deux ou trois entrées de la liste
peuvent être de la ponctuation volontaire — `Alors Infidèle??!` en est un candidat
sérieux. Seul le contributeur peut trancher, et c'est précisément l'objet de cette page.
:::

Deux vérifications accompagnent le relevé :

- **Aucun morceau du catalogue ne porte de caractère hors cp1252.** Sur 8 098 morceaux
  et dix-huit ans, il n'en existe pas un seul. Rien n'a jamais survécu.
- En conséquence, **la production n'a pas encore eu l'occasion de démontrer que la
  migration fonctionne** : aucun morceau posté depuis ne demandait un tel caractère. La
  preuve existe, mais elle est dans la suite de tests, pas en ligne.
