---
adr: ADR-0013
slug: frontend
title: Frontend
summary: >-
  Rule the frontend framework, and keep styling in the design system's
  tokens. Recommended: Astro, static by default, with islands where a page
  needs them.
status: rejected
revision: 1
date: 2026-12-31
authors: [Tristan Rivoallan]
supersedes: []
---

# Frontend

## Status

Rejected

## Context

While this key is empty, an agent writing a user interface picks its own
framework, and picks a different one on the next repository. Once it is
written, the agent sets up that framework without deliberating, and follows
the rules below.

**What this ADR does not decide:** the test runner and its command, read
from the repository's own files. Nor the coverage threshold, which is
[ADR-0007](ADR-0007-tests.md)'s. A repository with no user interface (a
service, a library, a command-line tool) rules this ADR `rejected`.

## Decision

**Ce que ce dépôt décide.** Aucun framework d'interface. Les gabarits Symfony restent, avec
du CSS écrit à la main et du JavaScript natif.

**Motif.** Une refonte avec Astro a été étudiée le 2026-12-31, puis écartée par le
mainteneur : le site est modernisé sans elle.

**Constat.** Le site public charge encore jQuery et jPlayer. Leur remplacement fait l'objet
d'une pull request séparée. Arvo et Rambla viennent de Google Fonts, qui voit donc chaque
visite : les servir depuis le site reste à décider.

**Règles.**

1. Aucun framework ni aucune bibliothèque d'interface nouvelle.
2. Une page se lit sans JavaScript : il ajoute, il ne porte pas le contenu.
3. L'apparence suit `DESIGN.md`.

## Consequences

### Positive

- Rien à construire : ce qui est écrit est ce que le navigateur reçoit.

### Negative

- Les composants partagés et les garde-fous d'un framework sont à la charge du dépôt.

### Neutral

- Starlight ([ADR-0008](ADR-0008-documentation.md)), bâti sur Astro, ne concerne que la
  documentation.

## Alternatives Considered

### `astro`

Static by default, islands for interactivity, Vite underneath. Recommended.

### `react`

The most widely used, and the one coding agents write most reliably. A
better fit than Astro for an application that is interactive throughout.

### `vue` or `svelte`

Single-file components and a smaller runtime than React; less common, so
fewer ready-made libraries.

### `@angular/core`

A complete framework with strong conventions, and a major version to track
twice a year.

## References

- Suggested skills: `frontend-design` from `frontend-design@claude-plugins-official`; `playwright` from `playwright@melodic-software` (rule 7); `accessibility-review` from `design@knowledge-work-plugins`.
- [ADR-0001](ADR-0001-record-architecture-decisions.md): how ontrack-engineering ADRs are ruled on.
- [Astro](https://astro.build/) and [Playwright](https://playwright.dev/).

**The key.**

| Key | What it holds | Allowed values |
| --- | --- | --- |
| `frontend.framework` | the frontend framework, as installed | a package name such as `astro`, `react`, `vue`, `svelte` or `@angular/core` |

**Not checked against a list**: frameworks are not a closed set. The schema
checks that you gave a value, never that the value is right.

**An empty key is not a value**: this one is required. The value is
written in this file and nowhere else; whoever needs it links here. See
ADR-0001 for the check command.
