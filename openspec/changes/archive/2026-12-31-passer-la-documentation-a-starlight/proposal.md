---
summary: >-
  Le site de documentation passe d'Antora à Starlight. Les pages sont en Markdown, courtes, et
  rangées selon le besoin du lecteur.
---

## Why

Issue served: constructions-incongrues/musiqueapproximative#269

Le dépôt a retenu Starlight (ADR-0008, documentation), mais Antora construisait encore le site.
La navigation se tenait à la main, et plusieurs pages demandaient plus de cinq minutes de lecture.

## What Changes

- Starlight construit le site ; Antora et ses fichiers sont retirés.
- Les 22 pages AsciiDoc deviennent des pages Markdown de deux minutes au plus.
- Les pages se rangent en tutoriels, guides, référence et explications.
- La navigation suit les dossiers. Un lien interne cassé fait échouer la construction.
- Les anciennes adresses redirigent vers les nouvelles pages.

**Le contrat public du site musical n'est pas concerné.** Seul le site de documentation change.

## Capabilities

### New Capabilities

Aucune.

### Modified Capabilities

- `documentation-publiee` : la navigation se déduit de l'arborescence, les pages sont bornées et
  les anciennes adresses restent valables.

## Hors périmètre

- La documentation d'architecture au format arc42, qui a son propre ticket (#270, arc42 et LikeC4).
- Les fichiers AsciiDoc hors du site : `README.adoc`, `CONTRIBUTING.adoc`, notices des désastres.
- La relecture de fond des pages converties.

## Impact

Trois paquets npm de développement s'ajoutent. Rien n'est installé en production.
