---
adr: ADR-0029
slug: reading-load
title: Reading load
summary: >-
  Every text an agent writes has a reading budget, met by moving text to
  its layer. References name their subject, and inline code stays sparse.
  Vale warns on files.
status: accepted
revision: 1
date: 2026-12-31
authors: [Tristan Rivoallan]
supersedes: []
check: npx --no-install ontrack-engineering-check ADR-0029
instructions:
  - "Keep each text within its `reading.budget`, at 200 words a minute. In a file, move what does not fit to its layer. In an issue, pull request or comment, fold it in a `<details>` block whose summary says what it holds."
  - "Name what you refer to: an ADR, an issue or a pull request gets its subject next to its number. Above `reading.code_spans` per 100 words, put keys and paths in a table or a code block."
traits:
  reading:
    budget:
      adr: 2
      change: 2
      docs: 2
      pull_request: 1
      track:
      issue: 2
      comment: 1
    code_spans: 5
---

# Reading load

## Status

Accepted

## Context

Agents write a lot, and a person reads all of it. The fatigue has two
sources:

- **The volume.** An agent writes until it has said everything. A reader
  stops before the end: 2,000 words take ten minutes. Michael Nygard, whose
  format [ADR-0001, ADRs](ADR-0001-record-architecture-decisions.md)
  picks, asks for one or two pages.
- **The density.** Each key, path and bare ADR number is one more thing to
  decode and hold in mind.

Before this ADR, [ADR-0028, writing](ADR-0028-writing.md) held the
reading budgets. Issues and comments had none.

## Decision

**What ontrack-engineering fixes, whatever you rule:**

1. **A budget is met by moving text, not by compressing it.** A text over
   budget is not shortened sentence by sentence. What does not belong
   moves to its layer.
2. **A file moves its surplus out**, to one of three layers:
   - `instructions:`, copied into AGENTS.md and read in every session. They
     hold the rules an agent breaks on any task, three per ADR at most;
   - the body: the decision;
   - outside the file. What a check reads goes in the check's output. How
     to do a task goes in a skill or a how-to page. Measurements go in a
     page of the repository that measured them. What changed goes in the
     Revisions list.
3. **A text with no file folds its surplus.** An issue, a pull request or a
   comment has nowhere to move it. It folds it in a `<details>` block whose
   `<summary>` says what it holds. The folded part does not count.
4. **A reference names its subject.** `[ADR-0002, localization](…)`, not
   `[ADR-0002](…)`. "#269 (sentence length)", not "#269".
5. **A rule is written once.** When an instruction holds it, the body names
   it and does not repeat it.

A minute is 200 words, a rate for a reader of English as a second language.
Fenced code does not count; tables do. In this revision the rules warn.
Blocking is left to a later one, once the track's own ADRs comply.

**Ce que ce dépôt décide.**

| Clé | Valeur, en minutes | Constat |
| --- | --- | --- |
| `reading.budget.adr` | `2` | nouveau |
| `reading.budget.change` | `2` | nouveau ; l'archive OpenSpec n'est pas concernée |
| `reading.budget.docs` | `2` | nouveau ; plusieurs pages actuelles dépassent largement |
| `reading.budget.pull_request` | `1` | nouveau |
| `reading.budget.track` | vide | ce dépôt ne publie pas de conventions |
| `reading.budget.issue` | `2` | nouveau |
| `reading.budget.comment` | `1` | nouveau |
| `reading.code_spans` | `5` pour 100 mots | nouveau |

La recommandation est adoptée telle quelle.

**Règles.**

1. Un texte trop long se découpe ou renvoie ailleurs, il ne se compresse pas.
2. Une pull request, un ticket ou un commentaire trop long se replie dans un `<details>`.
3. Une référence nomme son sujet : « ADR-0012, livraison », pas « ADR-0012 ».
4. Vale avertit, sans bloquer, et sur le Markdown seulement.

## Consequences

### Positive

- Un texte se lit d'une traite, ou dit où trouver la suite.

### Negative

- Les pages AsciiDoc trop longues ne sont pas signalées avant leur conversion
  ([ADR-0008, documentation](ADR-0008-documentation.md)), qui devra les découper.

### Neutral

- Rien ne mesure les pull requests, les tickets ni les commentaires : c'est à l'auteur d'y
  veiller.

## Alternatives Considered

### Keep the budgets in ADR-0028

One ADR fewer. But ADR-0028 ran to 2,850 words, seven times its own
budget. Splitting it applies the rule to itself.

### A budget per path

More flexible than one per type, and it lets a repository leave the
imported ADRs in scope, where nothing can be done about them.

### Block from the start

The track's own ADRs do not comply yet: 24 of 28 exceed their budget.
Blocking would stop every change to them.

## References

- Original to ontrack-engineering.
- [ADR-0001, ADRs](ADR-0001-record-architecture-decisions.md): how ADRs are ruled on, and Nygard's format.
- [ADR-0028, writing](ADR-0028-writing.md): the words and the sentences, and the reading budgets before its revision 7.
- Vale: [`script` rules](https://vale.sh/docs/checks/script), [`existence` rules](https://vale.sh/docs/checks/existence).
- Read on 2026-12-12.

**The keys.**

| Key | What it holds | Allowed values |
| --- | --- | --- |
| `reading.budget` | a reading budget in minutes, under `adr`, `change`, `docs`, `pull_request`, `track`, `issue` and `comment` | a positive whole number, or `none`; `track` may be empty, which means the value of `adr` |
| `reading.code_spans` | the most inline code spans per 100 words of prose | a positive whole number, or `none` |

**`rejected` means the repository sets no reading budget.** Every key is
required: an empty key is not a value, except `budget.track`, which takes
the value of `adr`. The value is written in this file and nowhere else;
whoever needs it links here. See ADR-0001 for the check command.
