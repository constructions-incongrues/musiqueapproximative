---
title: Ce que l'exécution a trouvé
description: Deux défauts invisibles en PHP 7.4
sidebar:
  order: 5
---

Deux défauts, tous deux invisibles en PHP 7.4, tous deux corrigés.

## Une lecture de propriété sur `null`

`sfGuardUser::getDisplayName()` et `Post::toJson()` lisaient à travers la relation
`UserProfile`. Les 210 comptes de la base n'ont aucun profil : la branche était prise à
chaque rendu de contributeur.

L'origine n'est pas celle qu'on supposerait. La relation absente prend **deux formes**
selon la requête qui l'a chargée :

```text
chargement paresseux  ->  objet UserProfile vide
chargé par jointure   ->  null
```

La seconde date du `leftJoin('u.UserProfile pr')` ajouté à
`PostTable::buildOnlinePostsQuery` pour supprimer un N+1 — la veille de cette mesure. En
PHP 7.4, lire une propriété sur `null` n'est qu'une notice, et la retombée sur `username`
produit exactement le même affichage qu'un `display_name` vide. **Le défaut était donc
invisible à toute la suite**, et l'est resté une journée.

## Une dépréciation servie dans le corps de la réponse

`strtolower($request->getParameter('c'))` — le paramètre absent vaut `null`, et PHP 8.1
déprécie `null` en premier argument. La dépréciation s'écrivait **dans le corps** de la
réponse, avant le document : `/posts?format=json` servait du JSON invalide, et les
formats `max`, `rss` et `xspf` étaient touchés de même.

Le défaut d'origine est plus ancien que PHP 8 — filtrer un désastre sur un contributeur
nul n'a jamais eu de sens. Seul PHP 8 l'a rendu visible.
