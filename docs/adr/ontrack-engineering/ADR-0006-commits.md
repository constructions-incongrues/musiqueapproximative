---
adr: ADR-0006
slug: commits
title: Commits
summary: >-
  Commit messages follow Conventional Commits, with its eleven types.
  Recommended: commitlint checks them, when versions come from commit
  messages.
status: accepted
revision: 2
date: 2026-12-31
authors: [Tristan Rivoallan]
supersedes: []
check: npx --no-install ontrack-engineering-check ADR-0006
traits:
  commits:
    scopes: [adr, admin, api, catalogue, ci, dependabot, deps, deps-dev, desastres, dev, docs, exploitation, flux, formats, main, migration, openspec, php8, pm, release, securite, site, unicode]
    tool: commitlint
---

# Commits

## Status

Accepted

## Context

While these keys are empty, an agent writing a commit message **invents a
scope**: `fix(api)`, then `fix(backend)`, then `fix(server)` for the same
place. The history can no longer be filtered, and a release generated from
the messages sorts changes into the wrong places. Once the list is written,
the agent picks from it.

**The format itself is not decided here.** ontrack-engineering requires
[Conventional Commits](https://www.conventionalcommits.org/) and its eleven
types. What is yours to decide is the **scope vocabulary** of this
repository, and the **tool** that enforces it, or the absence of one.

**What `rejected` means in this ADR**, then: that you name neither scopes
nor a tool. Not that you refuse the format, which does not depend on you. A
single-area repository with no pipeline is the typical case.

## Decision

**What ontrack-engineering fixes, and is not up for ruling:** the Conventional
Commits format, its **eleven types** (`feat`, `fix`, `docs`, `style`,
`refactor`, `perf`, `test`, `build`, `ci`, `chore`, `revert`) and its
breaking-change syntax. It is the one thing that makes histories comparable
from one repository to the next.

**Ce que ce dépôt décide.**

| Clé | Valeur | Constat |
| --- | --- | --- |
| `commits.scopes` | les 23 portées listées en tête de ce fichier | celles qui servent plus d'une fois depuis juin 2026, plus `adr`, `flux`, `securite` et `deps-dev` |
| `commits.tool` | `commitlint` | arrive avec cette décision : `commitlint.config.mjs` et `.github/workflows/commits.yml` |

La recommandation est adoptée : release-please tire les versions des messages de commit.

**Règles.**

1. Les messages suivent Conventional Commits, avec les onze types de la norme : `feat`,
   `fix`, `docs`, `style`, `refactor`, `perf`, `test`, `build`, `ci`, `chore`, `revert`.
2. La portée est facultative. `main` sert à release-please, `deps` et `deps-dev` à Dependabot.
3. Une nouvelle portée s'ajoute dans ce fichier et nulle part ailleurs.
4. Le titre de la pull request suit la même règle : c'est lui qui devient le message sur
   `main` quand la branche a plusieurs commits.
5. Les messages sont en français.

## Consequences

### Positive

- Un message qui fausserait la version ou le journal des changements se voit avant la
  fusion.

### Negative

- Un commit intermédiaire mal formé fait échouer le contrôle, même s'il disparaît à la
  fusion.
- Deux paquets npm de plus, `@commitlint/cli` et `@commitlint/config-conventional`.

### Neutral

- `ontrack check` applique en plus la limite de 100 caractères par ligne, que
  `commitlint.config.mjs` lève pour Dependabot.

## Alternatives Considered

### A closed list of scopes

One word per area of the repository, decided once. Filterable history; the
list needs updating when areas change.

### No scopes

`feat:` with no parentheses. A sound value for a single-area repository;
write `[]`, not nothing.

### `commitlint`

The reference tool, run in CI: it refuses the pull request, so it also
protects what arrives through the forge.

### `hook`

A local check before each commit. It warns earlier, but it does not see what
is pushed from a machine that does not have it installed.

### No tool

Review keeps the convention. Enough when versions are set by hand.

## References

- Suggested skills: `commit` from `source-control@melodic-software`.
- [Conventional Commits](https://www.conventionalcommits.org/).
- [ADR-0001](ADR-0001-record-architecture-decisions.md): how ontrack-engineering ADRs are ruled on.
- [ADR-0009](ADR-0009-branching.md): with `squash`, the merge message is the one that carries the type.

**The keys.**

| Key | What it holds | Allowed values |
| --- | --- | --- |
| `commits.scopes` | the scopes allowed in this repository | a list of words, or `[]` |
| `commits.tool` | what enforces the convention, and **where** | `commitlint` in CI, `hook` locally, or `none` |

**What these keys do not cover:** the eleven types and the breaking-change
syntax. They come from ontrack-engineering and are not declared here.

**An empty key is not a value**: both are required. `[]` and `none` are
values; empty is not. The value is written in this file and nowhere else;
whoever needs it links here. See ADR-0001 for the check command.

**Revisions.** What changed in the convention at each revision, and what
a repository that already ruled must rule on again.

- Revision 2: in a new repository with no `origin` remote, the check reads every commit instead of failing on a missing `origin/HEAD`. The keys are unchanged: nothing to rule on again.
