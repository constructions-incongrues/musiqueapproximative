---
adr: ADR-0004
slug: languages
title: Languages
summary: >-
  Rule the repository's main language, whose tooling is the reference.
  Recommended: TypeScript or Python, both mature and well handled by
  coding agents.
status: accepted
revision: 1
date: 2026-12-31
authors: [Tristan Rivoallan]
supersedes: []
traits:
  languages:
    main:
      name: PHP
---

# Languages

## Status

Accepted

## Context

While this key is empty, an agent adding code to this repository does not
know which language to write it in. It infers from what it sees, and gets it
wrong as soon as the repository holds more than one. Once the value is
written, it reads it and sticks to it.

The main language is not the only language in the repository. It is the one
code is written in by default. Its tooling is the reference.
A repository can hold others without changing the ruling.

## Decision

**Ce que ce dépôt décide.**

| Clé | Valeur | Constat |
| --- | --- | --- |
| `languages.main.name` | `PHP` | en place : 164 fichiers `.php` et 36 `.js` sous `src/`, hors plugins et code tiers (`git ls-files`, 2026-12-31) |

**Écart avec la recommandation :** `PHP` au lieu de `Python` ou `TypeScript`. Le
site repose sur Symfony 1 et Doctrine 1, qui n'existent qu'en PHP.

## Consequences

### Positive

- Un agent écrit le nouveau code en PHP sans avoir à le deviner.

### Negative

- Les outils que la track recommande pour la validation (ADR-0005) ne
  s'appliquent pas ici.
- CodeQL, qu'exige le ruleset de `main`, n'analyse pas le PHP.

### Neutral

- La version servie en production est décrite dans `CLAUDE.md` et testée par
  `.github/workflows/tests.yml`.

## Alternatives Considered

### `Python`

Mature test and typing tooling, `pydantic` for validation, a large
ecosystem for scripts and data work.

### `TypeScript`

One language from browser to server, gradual typing, `zod` for validation.

### `Go`

One binary to deploy, fast compilation, simple concurrency. ontrack-engineering does
not recommend it, because its repositories rarely need a
static binary and one fewer language keeps the other recommendations
shorter. It remains a valid value when justified.

### Another language

Possible, and justified in this file: what the recommended languages did not
give you.

### No main language

For a documentation, configuration or infrastructure repository. Rule
`rejected` then, and say what the repository holds instead.

## References

- [ADR-0001](ADR-0001-record-architecture-decisions.md): how ontrack-engineering ADRs are ruled on.
- [ADR-0005](ADR-0005-validation.md) and [ADR-0007](ADR-0007-tests.md): validation and coverage, which depend on this ruling.

**The key.**

| Key | What it holds | Allowed values |
| --- | --- | --- |
| `languages.main.name` | the main language, as a person writes it | `Python`, `TypeScript`, or another one justified above |

**What this key does not cover:** no test runner, test command, coverage
threshold, lint command or tool. The coverage threshold is ADR-0007's;
commands are not carried by ontrack-engineering, which does not know what your
repository runs.

**An empty key is not a value**: this one is required. The value is
written in this file and nowhere else; whoever needs it links here. See
ADR-0001 for the check command.
