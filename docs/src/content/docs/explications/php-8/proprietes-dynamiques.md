---
title: Les propriétés dynamiques
description: Pourquoi le risque annoncé pour PHP 8.2 ne s’est pas matérialisé
sidebar:
  order: 2
---

La version précédente de cette page avertissait que les dépréciations de 8.2 sur les
propriétés dynamiques deviendraient « un sujet à part entière », Doctrine 1 en faisant un
usage massif. **C'est faux, et pour une raison vérifiable.**

La dépréciation de PHP 8.2 ne s'applique pas aux classes qui déclarent `__set()`. Or
`Doctrine_Access::__set()` existe — `lib/Doctrine/Access.php`, ligne 58 — et
`Doctrine_Record` en hérite. Tous les enregistrements Doctrine sont donc exemptés **par
construction**, pas par chance. Là où l'exemption ne pouvait pas jouer, le fork
`friendsofsymfony1/doctrine1` a déjà posé l'attribut : `#[\AllowDynamicProperties]` sur
`lib/Doctrine/Import/Builder.php`.

Le travail avait été fait en amont. L'avertissement était prudent, il n'était pas fondé.

:::note
Ces chiffres datent du jour de la mesure et vieilliront. Ce qui fait foi est la matrice de
`.github/workflows/tests.yml` : si elle est verte, la suite passe sous les **quatre**
versions, quel que soit le nombre de tests qu'elle porte alors.

La remarque n'est pas de principe. La ligne ci-dessus a annoncé 269 unitaires pendant
quelques heures alors que le change qui l'écrivait en avait ajouté 8 — dans la même
journée où le plan de release consignait, pour la quatrième fois, qu'un packet vieillit
par ses chiffres et non par ses phrases.
:::
