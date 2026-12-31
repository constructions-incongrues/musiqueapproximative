---
title: Écrire une recette
description: Dire comment un désastre se comporte, et valider sa configuration
sidebar:
  order: 3
---

Les recettes définissent **comment** le désastre se comporte.

**Structure** :

```yaml
# yaml-language-server: $schema=../schemas/recettes.schema.json

recettes:
  nom_recette:
    enabled: true
    desastre: type_desastre
    scripts:
      - "/desastres/shared/gsap.min.js"
      - "/desastres/mangelettres/javascript/mangelettres.js"
    options:
      # Options spécifiques au désastre
      rate: 0.5
      selector: "section.content"
```

**Propriétés** :

- `enabled` (requis) : Active/désactive la recette
- `desastre` (requis) : Type de désastre (correspond au dossier dans `/desastres/`)
- `scripts` : Scripts JavaScript à charger
- `options` : Configuration spécifique au désastre

## Validation avec JSON Schema

Le système utilise des schémas JSON pour valider la configuration.

**Avantages** :

- ✅ Autocomplétion dans VSCode, IntelliJ
- ✅ Validation en temps réel
- ✅ Documentation intégrée
- ✅ Prévention d'erreurs

**Installation dans VSCode** :

1. Installer l'extension **YAML** (Red Hat)
1. Ajouter la directive `# yaml-language-server` en haut des fichiers
1. Profiter de l'autocomplétion ! 🎉

**Validation en CI** :

La suite de tests confronte chaque fichier à son schéma. Un fichier non conforme fait échouer la CI.

```bash
docker-compose exec php php symfony test:unit plugins/DesastreSchemas
```
