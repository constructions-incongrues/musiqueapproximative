---
title: L'usure de la bande
description: Pourquoi un morceau ancien, ou souvent écouté, sonne plus altéré
sidebar:
  order: 3
---

**L'usure suit l'âge du morceau.** Le catalogue va de juin 2008 à aujourd'hui — 6 643 jours,
8 216 morceaux — et l'ancienneté n'avait jamais rien déclenché ni modulé. Elle module
désormais l'intensité :

| morceau de | intensité | amplitude  |
| ---------- | --------- | ---------- |
| 2026       | 0,15      | 4,4 cents  |
| 2016       | 0,45      | 13,1 cents |
| 2011       | 0,74      | 21,6 cents |
| 2008       | 1,00      | 28,6 cents |

La courbe — plancher 0,15 puis exposant 2 — a été choisie **sur les morceaux réels**. Une
courbe linéaire placerait 43 % du catalogue dans la bande la plus altérée, ce qui ferait de
l'usure l'état normal plutôt que la marque d'un âge. Le plancher existe parce que sans lui,
29 % des morceaux recevraient une altération inaudible alors que l'en-tête `X-Desastre`
annonce le désastre.

La référence de dix-huit ans est une **constante**, et non l'étendue du catalogue : celle-ci
grandit chaque jour, et l'usure d'un morceau donné dériverait sans que personne ne l'ait
décidé.

La date de publication est lue dans la page, où elle ne figurait jusqu'alors nulle part —
notable pour une archive de dix-huit ans. Elle n'est pas réservée au désastre.

**L'usure vous appartient aussi.** Depuis, l'âge n'est plus la seule source d'altération : le
nombre de fois où **ce navigateur** a écouté le morceau s'y ajoute. C'est la première recette
du catalogue qui se souvient de quoi que ce soit — les dix-huit autres repartent de zéro à
chaque visite.

L'usure ne s'ajoute pas à l'intensité mais **à l'âge**, en jours virtuels, avant la courbe :
écouter vieillit la bande. Le `min(1, ...)` déjà présent sert alors de plafond, sans qu'il
ait fallu l'écrire — le morceau reste audible quoi qu'il arrive. Conséquence à connaître :
un morceau de dix-huit ans ou plus est déjà au plafond, l'écouter cent fois n'y change rien,
ce qui concerne environ 2 % du catalogue.

Une écoute est comptée au démarrage de la lecture, une seule fois par chargement de page ;
elle s'oublie ensuite, avec une demi-vie de trente jours. **Rien ne quitte le navigateur** :
aucune requête, aucun identifiant, aucune corrélation entre appareils. Ce n'est pas une
politesse mais une contrainte — une page mise en cache doit servir un corps identique à
chaque requête, et une usure calculée au service romprait cette invariance.
