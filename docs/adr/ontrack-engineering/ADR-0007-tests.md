---
adr: ADR-0007
slug: tests
title: Tests
summary: >-
  Rule a minimum test coverage, enforced in CI. Recommended: 90 per cent,
  high enough that untested code stands out.
status: accepted
revision: 1
date: 2026-12-31
authors: [Tristan Rivoallan]
supersedes: []
traits:
  tests:
    coverage_target: 90
---

# Tests

## Status

Accepted

## Context

While this key is empty, an agent adding code to this repository does not
know what coverage to hold. So it aims for none, and ships code tested
according to whatever seemed useful at the time. Once the value is written,
it knows what it must reach before opening its pull request.

ontrack-engineering already requires **test-driven development** and **three fixed
bounds** on what "coverage" means. What is left to you is the **number**. It
depends on what this repository does, and on what you are willing to defend
in review.

## Decision

**Ce que ce dépôt décide.**

| Clé | Valeur | Constat |
| --- | --- | --- |
| `tests.coverage_target` | `90` | pas encore en place : `.github/workflows/tests.yml` lance les tests avec `coverage: none`, et la couverture actuelle n'est pas mesurée |

La recommandation est adoptée telle quelle, avec ses trois bornes :

1. tests unitaires seulement ;
2. code écrit à la main : ni tests, ni fichiers générés, ni gabarits ;
3. couverture en lignes.

Le seuil porte sur le PHP, le langage principal selon
[ADR-0004, langage](ADR-0004-languages.md).

## Consequences

### Positive

- Un agent a un chiffre à atteindre avant de proposer un changement.

### Negative

- Le dépôt ne suit pas encore cette décision. Il faut d'abord mesurer la
  couverture, puis écrire les tests manquants.
- Beaucoup de tests existants sont fonctionnels, et ne comptent pas dans ce
  seuil.
- Rien ne bloque tant que la CI ne mesure pas la couverture : `ontrack check` ne
  la vérifie pas.

### Neutral

- Le chiffre ne dit rien de la qualité des assertions.

## Alternatives Considered

### A numeric threshold

The one you hold and can defend. Recommended, at `90`.

### `none`

For a language with no coverage tool, or a repository where the measure
would teach nothing. **It is a value**, and it is justified in this file
like any other.

## References

- Suggested skills: `test-driven-development` from `superpowers@superpowers-marketplace`.
- [ADR-0001](ADR-0001-record-architecture-decisions.md): how ontrack-engineering ADRs are ruled on.
- [ADR-0004](ADR-0004-languages.md): the main language the threshold applies to.

**The key.**

| Key | What it holds | Allowed values |
| --- | --- | --- |
| `tests.coverage_target` | the coverage threshold of the main language, as a percentage | a number, or `none` |

**What this key does not cover:** no runner, test command, expected output
or coverage tool. ontrack-engineering does not carry them: it does not know what your
repository runs.

**An empty key is not a value**: this one is required, and `none` is a
value where empty is not. **On this point the check does not protect
you.** It can refuse a value outside a closed set. But here the value is a
number or the word `none`, and no type covers both. So **an empty key
passes**. Review catches it, and it is better to know that than to find out.
The value is written in this file and nowhere else; whoever needs it links
here. See ADR-0001 for the check command.
