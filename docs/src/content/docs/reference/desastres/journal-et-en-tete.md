---
title: Journal et en-tête des désastres
description: Ce que le site enregistre et annonce de chaque tirage
sidebar:
  order: 4
---

## L'en-tête `X-Desastre`

Chaque réponse nomme le désastre appliqué :

```text
X-Desastre: splitouine_titles_matchduration
X-Desastre: consonnard,voyelliste
X-Desastre: aucun
```

**L'absence est déclarée, pas omise.** Un en-tête manquant ne distinguerait pas « aucun
désastre » d'« en-tête cassé ».

L'en-tête est **invariant** : il est posé pendant la production de la page et resservi tel
quel à chaque consultation issue du cache. Le mécanisme est celui du corps —
`sfViewCacheManager::setPageCache()` sérialise la réponse entière, en-têtes compris, et
`getPageCache()` remplace l'objet réponse par celui qu'il désérialise. Un en-tête posé sur
un succès de cache serait donc jeté sans effet.

## Le journal

Une ligne JSON par production de page, sous `log/desastres.log`, y compris quand aucune
recette n'est retenue — une règle qui ne se déclenche jamais et une règle jamais évaluée
sont deux situations différentes.

```json
{"date":"…","uri":"/post/…","recettes":[{"recette":"danse","mode":"force","trigger":"danse"}]}
{"date":"…","uri":"/post/…","recettes":[]}
```

Rien n'est écrit quand la page est servie depuis le cache. C'est la contrepartie directe du
choix de compter les tirages.

:::caution
**Les journaux tournent.** La période couverte par un relevé n'est pas l'histoire du site.
C'est acceptable pour éclairer des décisions sur les désastres ; ça ne le serait pas pour
une statistique de long terme, et le jour où on en voudra une, ce sera une table et non un
fichier.
:::
