## Context

Antora s'installait sans verrou, dans le workflow qui publie. `src/` est déjà pris par le site PHP.

## Goals / Non-Goals

**Goals:** un seul verrou npm, une navigation sans liste à tenir, des adresses qui survivent.

**Non-Goals:** plusieurs versions de la documentation, un thème sur mesure.

## Decisions

- **Le site Astro vit dans `docs/`**, avec les dépendances dans le `package.json` racine. Un second
  verrou demanderait une seconde entrée Dependabot.
- **La navigation est calculée** à partir des dossiers. Un dossier sans nom déclaré apparaît quand
  même, sous son nom de fichier.
- **`starlight-links-validator` contrôle les liens.** Un script maison referait l'analyse des titres.
- **Le seul schéma devient une liste numérotée.** Rendre Mermaid demanderait un paquet de plus.

## Risks / Trade-offs

- Un lien interne porte la base du site, `/musiqueapproximative/`. Changer de domaine demandera un
  remplacement dans toutes les pages.
- Deux dépendances indirectes d'Astro ont des failles publiées, de gravité haute au plus. Elles ne
  servent qu'à la construction, sur nos propres fichiers.
