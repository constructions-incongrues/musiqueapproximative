---
title: Lire le relevé des désastres
description: Lister les tirages de chaque recette
sidebar:
  order: 5
---

```bash
docker-compose exec php php symfony musiqueapproximative:desastres-releve
```

La sortie liste **les dix-neuf recettes déclarées**, y compris celles qui n'ont jamais été
tirées, avec un décompte nul. C'est le principal intérêt du relevé : une recette absente de
la liste et une recette à zéro se confondraient autrement, alors que la question posée est
justement « laquelle ne sort jamais ».

Les applications forcées :

```bash
docker-compose exec php php symfony musiqueapproximative:desastres-releve --forces
```

La portée est réimprimée à chaque exécution, sous le tableau. Elle est là et non ici parce
qu'un avertissement rangé dans une page de documentation n'est pas lu au moment où le
chiffre est interprété.

## Tirage et application forcée

Le champ `trigger` d'une règle nomme **un paramètre d'URL qui applique la règle sans tirer** :

```text
https://…/post/mon-morceau?danse=1
```

applique `danse` quelle que soit sa probabilité. C'est l'outil par lequel on essaie un
désastre à la main.

Ces applications sont **exclues du décompte des tirages**. Les compter ensemble gonflerait
exactement les recettes sur lesquelles on est en train de travailler. Le relevé garde
l'information, et l'option `--forces` les dénombre à part.

À noter : la clé de cache varie sur la chaîne de requête. `?danse=1` a sa propre entrée et
ne remplace pas la page ordinaire — un essai en crée une seconde.
