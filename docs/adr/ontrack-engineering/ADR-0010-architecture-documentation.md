---
adr: ADR-0010
slug: architecture-documentation
title: Architecture documentation
summary: >-
  Rule how the architecture is documented. Recommended: arc42 in one file
  per section, a LikeC4 model, and Mermaid for the other diagrams.
status: accepted
revision: 2
date: 2026-12-31
authors: [Tristan Rivoallan]
supersedes: []
check: npx --no-install ontrack-engineering-check ADR-0010
traits:
  architecture:
    document: arc42
    model: likec4
    diagrams: mermaid
---

# Architecture documentation

## Status

Accepted

## Context

Take an agent that needs to understand the system as a whole: its context,
its building blocks, how it is deployed. While this key is empty, it has
nowhere to look. It rebuilds that picture from the code each time, and
rebuilds it differently. An agent that changes the architecture does not know whether a
document or a diagram should change with it. Once these values are written,
it knows where the document is, whether the diagrams are code it can edit,
or that there is neither.

This convention is separate from the code's pattern
([ADR-0003](ADR-0003-architecture.md)) because the two are ruled at
different times. A pattern is chosen before the first module. A document is
worth writing once there is something to describe. A repository can rule on
one without the other.

## Decision

**Ce que ce dépôt décide.**

| Clé | Valeur | Constat |
| --- | --- | --- |
| `architecture.document` | `arc42` | pas encore en place : l'architecture tient dans `docs/modules/ROOT/pages/architecture.adoc` |
| `architecture.model` | `likec4` | pas encore en place : aucun modèle dans le dépôt |
| `architecture.diagrams` | `mermaid` | en place : les schémas existants sont déjà en Mermaid |

La recommandation est adoptée telle quelle. Le document vit dans
`docs/architecture/arc42/`, un fichier par section, de `01` à `12`. Une section
sans contenu garde son fichier, avec une ligne qui le dit. Le modèle vit dans
`docs/architecture/model/` et fournit les vues des sections 3, 5 et 7. La section
9 renvoie à `docs/adr/` sans recopier les décisions.

## Consequences

### Positive

- Chaque fait d'architecture a une place fixe, et une section vide se voit.
- Les vues de structure viennent d'un seul modèle : elles ne peuvent pas se
  contredire.

### Negative

- Le dépôt ne suit pas encore cette décision, et `ontrack check` échoue sur cette
  ADR tant que les douze fichiers et le modèle n'existent pas.
- Rien ne signale que le document s'éloigne du code.
- LikeC4 est un outil et un langage de plus à apprendre.

### Neutral

- Le dépôt étant public, ce document l'est aussi.
- La structure elle-même relève de [ADR-0003, architecture](ADR-0003-architecture.md).

## Alternatives Considered

### `arc42` in one directory, one file per section

`docs/architecture/arc42/`, twelve files. Recommended.

### `arc42` in a single file

One `arc42.md`. Simpler to start, but every change
touches the same file, and the file grows long enough that an agent reads
far more than it needs.

### `elsewhere`

The architecture already lives in another document. Keep it there and name
its path in this ADR.

### `none`

No architecture document. Honest for a small repository whose structure is
read from the code and ADR-0003.

### Diagrams drawn by hand

Images or drawing-tool files next to the document. No tool to learn, but an
agent cannot change them, review cannot diff them, and each view drifts from
the others on its own.

### PlantUML for diagrams outside the model

Richer sequence and state notation than Mermaid, but it needs a renderer.
GitHub does not display it from a code block. A documentation site needs a
plugin or a rendering server.

### Another architecture-as-code tool

Structurizr DSL or diagrams as code in Mermaid or PlantUML. Valid values
when named; ontrack-engineering recommends LikeC4 because one model feeds every view,
where diagram-by-diagram tools repeat each element in each picture.

## References

- Suggested skills: `arc42-section-01` to `arc42-section-12` and `arc42-review` from `arc42-toolkit@arc42-toolkit`.
- [arc42](https://arc42.org/overview): the twelve sections.
- [LikeC4](https://likec4.dev/): architecture as code, one model and generated views.
- [C4 model](https://c4model.com/): the context, container and component levels LikeC4 views draw.
- [Mermaid](https://mermaid.js.org/): diagrams as text, rendered by GitHub and in the browser by the documentation site.
- [ADR-0001](ADR-0001-record-architecture-decisions.md): how ontrack-engineering ADRs are ruled on.

**The keys.**

| Key | What it holds | Allowed values |
| --- | --- | --- |
| `architecture.document` | where this repository's architecture document lives | `arc42` (`docs/architecture/arc42/`, one file per section), `elsewhere`, `none` |
| `architecture.model` | what the architecture diagrams are made from | `likec4` (`docs/architecture/model/`), another named tool, or `none` |
| `architecture.diagrams` | the text format of diagrams the model does not cover | `mermaid`, `plantuml`, `none` |

**`architecture.model` is not checked against a list**: architecture-as-code
tools are not a closed set. The schema checks that you gave a value,
never that the value is right.

**All three keys are required**: an empty key is not a value. The value is
written in this file and nowhere else; whoever needs it links here. See
ADR-0001 for the check command.

**Revisions.** What changed in the convention at each revision, and what
a repository that already ruled must rule on again.

- Revision 2: arc42 and the model live at fixed paths under `docs/architecture/`, not under `docs.root`, and their audience is the repository's visibility. Keys and values are unchanged: if your arc42 sections sit under another `docs.root`, move them to `docs/architecture/arc42/`.
