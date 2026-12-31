---
adr: ADR-0003
slug: architecture
title: Software architecture
summary: >-
  Rule the software architecture pattern. Recommended: hexagonal, so an
  agent changes and tests the domain without a running environment.
status: accepted
revision: 1
date: 2026-12-31
authors: [Tristan Rivoallan]
supersedes: []
traits:
  architecture:
    pattern: layered
---

# Software architecture

## Status

Accepted

## Context

While this key is empty, an agent adding a module to this repository invents
a structure. It invents a different one each time, because it infers from
whichever file it has open. Once the value is written, it knows
where code goes and what may depend on what.

The convention comes early because it is expensive to undo. A directory
layout and dependency boundaries change one module at a time, long after
anyone stopped thinking about them.

Where the architecture is *documented* is a separate convention, proposed by
[ADR-0010](ADR-0010-architecture-documentation.md).

## Decision

**Ce que ce dépôt décide.**

| Clé | Valeur | Constat |
| --- | --- | --- |
| `architecture.pattern` | `layered` | en place : Symfony 1, avec les actions et gabarits de `src/apps/`, et les modèles Doctrine de `src/lib/model/` |

Le site suit le modèle MVC de Symfony 1. `mvc` ne fait pas partie des valeurs que
le schéma accepte ; `layered`, le code organisé en couches, en est la plus proche.

**Écart avec la recommandation :** `layered` au lieu de `hexagonal`. Le site est
déjà construit ainsi, et Symfony 1 impose cette structure.

## Consequences

### Positive

- Un agent range le nouveau code là où se trouve déjà le code voisin.

### Negative

- Les règles métier dépendent de Doctrine et de Symfony : une partie des tests a
  besoin d'une base de données.

### Neutral

- `AGENTS.md` décrit la répartition des dossiers.

## Alternatives Considered

### `hexagonal`

Ports and adapters: the domain depends on no I/O.

### `layered`

Classic layers, each knowing only the next one down.

### `microservices`

Services deployed separately.

### `monolithic`

One deployable, without strong internal boundaries.

### `event-driven`

Components communicate through events.

### `soa`

Shared services, coupled through contracts.

## References

- Suggested skills: `architecture` and `system-design` from `engineering@knowledge-work-plugins`.
- [ADR-0001](ADR-0001-record-architecture-decisions.md): how ontrack-engineering ADRs are ruled on.

**The key.**

| Key | What it holds | Allowed values |
| --- | --- | --- |
| `architecture.pattern` | the pattern that structures this repository's code | `event-driven`, `hexagonal`, `layered`, `microservices`, `monolithic`, `soa` |

**One key, on purpose.** ontrack-engineering does not carry your directory layout,
package names or dependency rules: they are decided in your repository and
written in this ADR's body. The trait carries only what an agent must read
without interpreting.

**An empty key is not a value**: this one is required. The value is
written in this file and nowhere else; whoever needs it links here. See
ADR-0001 for the check command.
