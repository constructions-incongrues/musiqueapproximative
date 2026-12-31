---
title: Fichiers de configuration
description: Quels fichiers sont des gabarits, et pourquoi
sidebar:
  order: 7
---

Certains fichiers de `src/` sont versionnés sous forme de gabarit, suffixés `-dist`.
`make configure` les rend en y substituant les variables du profil, et le résultat est
gitignoré.

Cette page dit lesquels, pourquoi, et où est le piège.

## Les deux gabarits, et pourquoi ils le restent

| Fichier                             | Pourquoi il ne peut pas être versionné rendu                                                                         |
| ----------------------------------- | -------------------------------------------------------------------------------------------------------------------- |
| `apps/frontend/config/app.yml-dist` | Porte le domaine, le titre, le thème et la lecture automatique — quatre valeurs qui diffèrent d'un profil à l'autre. |
| `config/databases.yml-dist`         | Porte l'hôte, le nom de base, l'utilisateur et le mot de passe.                                                      |

`databases.yml` versé rendu reviendrait à publier des secrets dans un dépôt public.
`app.yml` n'en porte plus depuis le 19 août 2026 — le jeton Cloudflare est parti avec la
tâche de purge, morte, remplacée par un workflow qui appelle l'API directement — mais il
reste un gabarit : ses quatre valeurs sont propres à chaque profil de déploiement.

:::note
Un troisième a quitté la convention le 18 août 2026 : le contrat OpenAPI. Il ne portait
aucun secret — seulement le domaine — et cette seule variable a suffi à le rendre
introuvable en production pendant une journée. Il est désormais versionné tel quel, avec
une adresse de serveur relative. Voir `src/web/openapi.yaml`.
:::

## État vérifié le 18 août 2026

Les valeurs publiquement observables ont été confrontées à ce que le profil de production
produirait — en comparant ce qui arrive au visiteur, non des fichiers entre eux.

| Valeur              | Attendue                                 | Servie |
| ------------------- | ---------------------------------------- | ------ |
| Titre de page       | Musique Approximative                    | ✅     |
| URL des pistes      | `//www.musiqueapproximative.net/tracks/` | ✅     |
| `og:url`            | `https://www.musiqueapproximative.net/…` | ✅     |
| Lecture automatique | 0                                        | ✅     |

**Rien n'a dérivé.** Le parc de fichiers périmés qu'on redoutait n'existe pas.
