---
title: Écrire la documentation
description: Ajouter ou modifier une page de ce site
sidebar:
  order: 4
---

Ce site est construit par [Starlight](https://starlight.astro.build/) à partir de pages Markdown.
Il est publié sur GitHub Pages à chaque fusion sur `main` qui touche `docs/`.

## Prévisualiser

Il faut Node.js 22.23.4 ou plus récent.

```bash
npm ci
npm run docs:dev
```

Le site s'ouvre sur <http://localhost:4321/musiqueapproximative/> et suit les modifications.

## Ajouter une page

1. Choisir le dossier d'après le besoin du lecteur (tableau ci-dessous).
1. Créer le fichier `.md`, avec un titre et une description.
1. Lancer `npm run docs:build`.

La navigation suit l'arborescence : il n'y a pas de liste de pages à tenir.

| Dossier de `docs/src/content/docs/` | Le lecteur veut                 |
| ----------------------------------- | ------------------------------- |
| `tutoriels/`                        | apprendre en faisant, pas à pas |
| `guides/`                           | accomplir une tâche précise     |
| `reference/`                        | retrouver un fait               |
| `explications/`                     | comprendre un choix             |

```markdown
---
title: Titre de la page
description: Ce que la page apporte, en une ligne
sidebar:
  order: 3
---

Premier paragraphe.
```

Le titre vient de l'en-tête : la page commence sans titre de niveau 1. La ligne `order` est
facultative.

## Écrire un lien

Un lien interne part de la racine du site et finit par une barre oblique :

```markdown
[Commandes utiles](/musiqueapproximative/reference/commandes/)
```

Un lien vers une page ou un titre absent fait échouer la construction, qui nomme le fichier
fautif. La CI construit le site sur chaque pull request.

## Rester bref

Une page se lit en deux minutes, soit 400 mots. Au-delà, elle se découpe. Vale le signale, avec
les fautes de typographie :

```bash
mise run prose
```

La documentation est publique : aucun nom de serveur, aucune adresse interne, aucun secret.
