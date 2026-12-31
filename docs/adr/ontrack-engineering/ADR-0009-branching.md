---
adr: ADR-0009
slug: branching
title: Branching
summary: >-
  Rule how branches are named and how they merge. Recommended: GitHub
  flow, squash merges, and the prefixes feat, fix and docs.
status: accepted
revision: 2
date: 2026-12-31
authors: [Tristan Rivoallan]
supersedes: []
check: npx --no-install ontrack-engineering-check ADR-0009
traits:
  branching:
    model: github-flow
    merge: squash
    prefixes: [feat, fix, docs, chore]
---

# Branching

## Status

Accepted

## Context

While these keys are empty, an agent starting a piece of work does not know
**how to name its branch**. Nor whether it may **push to the default
branch**, or whether its eight commits will land **as eight or as one**. All three
get guessed, badly, and differently each time. Once the three values are
written, it has nothing left to guess.

The three models below work the same on any forge. What a pipeline runs on
a branch is a separate convention, proposed by
[ADR-0011](ADR-0011-forge-and-ci.md) (forge and CI).

## Decision

**Ce que ce dépôt décide.**

| Clé | Valeur | Constat |
| --- | --- | --- |
| `branching.model` | `github-flow` | en place : un changement, une branche, une pull request |
| `branching.merge` | `squash` | en place : seule méthode que GitHub autorise ici |
| `branching.prefixes` | `[feat, fix, docs, chore]` | 59 des 77 dernières branches de travail les suivent |

**Écart avec la recommandation :** elle ne retient que `feat`, `fix` et `docs`. `chore`
s'ajoute, parce que douze branches d'entretien le portaient déjà.

**Règles.**

1. Une branche se nomme `<préfixe>/<description-en-kebab-case>`.
2. Un nouveau préfixe se prend parmi les types de commit
   ([ADR-0006](ADR-0006-commits.md)), jamais ailleurs.
3. La fusion ne garde que le message final : c'est lui qui porte le type du commit et la
   marque de rupture, et c'est de lui que release-please tire la version.
4. Les branches des robots (`dependabot/`, `release-please--`) gardent leur nom.

## Consequences

### Positive

- L'historique de `main` se lit comme la liste des changements livrés.
- Le nom d'une branche dit ce qu'elle porte.

### Negative

- Les branches `tritri/`, `test/`, `perf/` et `feature/` ne passent plus le contrôle.
- Les commits intermédiaires disparaissent à la fusion.

### Neutral

- Le contrôle ne lit que le nom de la branche courante, et `ontrack check` ne tourne pas
  encore en CI.

## Alternatives Considered

### `github-flow`

A short branch per change, a pull request, a review, and the default branch
stays shippable at all times. The name comes from GitHub; nothing in the
model is specific to it.

### `trunk-based`

Push to the default branch, and hide what is not ready behind a flag. Very
fast, and expensive: it needs the flags, and a pipeline you trust.

### `gitflow`

Extra `develop`, `release` and `hotfix` branches. Made for software shipped
as versions installed by third parties; costly for a service deployed
continuously.

## References

- Suggested skills: `worktree` and `pull-request` from `source-control@melodic-software`; `finishing-a-development-branch` from `superpowers@superpowers-marketplace`.
- [ADR-0001](ADR-0001-record-architecture-decisions.md): how ontrack-engineering ADRs are ruled on.
- [ADR-0006](ADR-0006-commits.md): the commit format and its eleven types.

**The keys.**

| Key | What it holds | Allowed values |
| --- | --- | --- |
| `branching.model` | how work reaches the default branch | `github-flow`, `trunk-based`, `gitflow` |
| `branching.merge` | what a branch becomes once merged | `squash` (one commit), `merge-commit` (history kept under a merge commit), `rebase` (commits replayed as they are) |
| `branching.prefixes` | the prefixes allowed in a branch name | a list taken from the eleven commit types, for example `[feat, fix, docs]` |

**A prefix is not a branch name.** The form is
`prefix/description-in-kebab-case`, with a slash, in lower case, for example
`feat/schema-port` or `fix/dead-glossary-link`. This form is not a trait: it
follows from the prefixes, and a key for a separator would be noise.

**The name of the default branch is not a trait, on purpose.** It can be
read from the repository (`git symbolic-ref refs/remotes/origin/HEAD`), and
a key that copies a checkable fact only goes stale.

**Two of the three keys are checked, the third is not.** `branching.model`
and `branching.merge` have a closed set. `branching.prefixes` is a free
list: the schema checks that you wrote one, never what it contains.
Consistency with the eleven types is kept by review.

**All three keys are required**: an empty key is not a value. The value is
written in this file and nowhere else; whoever needs it links here. See
ADR-0001 for the check command.

**Revisions.** What changed in the convention at each revision, and what
a repository that already ruled must rule on again.

- Revision 2: in CI, the check reads the forge's merge settings. On GitHub, only the method of `branching.merge` is allowed. On GitLab, `squash_option` and `merge_method` follow `branching.merge`. With `github-flow`, merged branches are deleted. The keys are unchanged: nothing to rule on again. On GitHub, give the ADR-0009 step `GH_TOKEN`; on GitLab, a `GITLAB_TOKEN` variable if you want the settings read. Align the settings if the check fails.
