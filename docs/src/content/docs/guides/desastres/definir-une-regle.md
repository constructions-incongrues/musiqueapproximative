---
title: Définir une règle
description: Dire quand un désastre se déclenche
sidebar:
  order: 2
---

Les règles déterminent **quand** un désastre se déclenche.

**Structure** :

```yaml
# yaml-language-server: $schema=../schemas/regles.schema.json

regles:
  - query: "query.title ~ /.*bleu.*/i"
    recettes: [bleu]
    probability: 0.7
    trigger: debug_bleu
```

**Propriétés** :

- `query` (requis) : Expression de condition
  - Syntaxe : `query.FIELD ~ /REGEX/FLAGS`
  - Champs disponibles : `title`, `artist`, `album`, etc.
- `recettes` (requis) : Liste des recettes à appliquer
- `probability` : Probabilité de déclenchement (0.0 à 1.0, 1.0 par défaut)
- `trigger` : Paramètre URL pour forcer le déclenchement (exemple : `?debug_bleu`)

**Unicité** :

Une règle n'est évaluée qu'une fois, même si elle est déclarée dans plusieurs des fichiers
importés par `desastres.yml`. Deux déclarations sont la même règle lorsque leur `query`,
leur `probability`, leurs `recettes` et leur `trigger` sont identiques — c'est la copie
d'un bloc d'un fichier à l'autre. Sans ce dédoublonnage, une règle à `probability: 0.7`
déclarée deux fois se déclencherait dans 91 % des cas au lieu de 70 %.

Deux règles qui ne diffèrent que par leur `trigger` restent en revanche deux règles :
les fusionner reviendrait à supprimer un déclencheur, et un désastre ne doit jamais être
observable seulement par tirage.

Une recette désignée par plusieurs règles satisfaites n'est appliquée qu'une fois, au rang
de la première règle qui la désigne. C'est le cas courant lorsque deux conditions se
recouvrent.

**Exemples de conditions** :

```yaml
# Titre contient "fish" ou "poisson"
query: "query.title ~ /.*(fish|poisson).*/i"

# Artiste exact
query: "query.artist == 'Kraftwerk'"

# Titre commence par "La"
query: "query.title ~ /^La .*/i"
```
