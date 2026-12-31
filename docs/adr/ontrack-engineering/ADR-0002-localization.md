---
adr: ADR-0002
slug: localization
title: Localization
summary: >-
  Rule which language each medium is written in: documentation, commits,
  code and comments. Recommended: English everywhere, one language with no
  rule to remember.
status: proposed
revision: 1
instructions:
  - "Write documentation, commit messages, code and comments in the language the matching `localization.language` key rules (`localization.language.default` when that key is empty) from the first draft, and never write English first to translate it."
date:
authors: []
supersedes: []
traits:
  localization:
    language:
      default:
      documentation:
      commits:
      code:
      comments:
---

# Localization

## Status

Proposed

## Context

While these keys are empty, an agent writing in this repository does not
know three things. Which language to name a function in, which to comment
in, and how to write a commit message. It guesses, and guesses differently each
time. Once the values are written, it reads and applies them without asking
you again.

The convention exists because each medium has different readers.
Each medium has its own readers. Documentation is read by the people who use
and maintain the repository. A symbol is read by anyone who reads the code,
tools included. A comment is read by whoever rereads a function in six
months. A commit message is read by whoever walks the history in two years. "The same language everywhere" is a value, but it
is one you choose, and `default` is where you say it.
Which words to use within a language is
[ADR-0028](ADR-0028-writing.md)'s.

## Decision

**What ontrack-engineering recommends, and why.** One default language, no
overrides:

| Key | Recommended value | Reason |
| --- | --- | --- |
| `default` | `english` | the repository may be read by anyone, and by agents and tools whose default language is English; one language means no rule to remember |

`documentation`, `commits`, `code` and `comments` are left empty: they take
`default`. **Only fill one of those four to depart from the default.**
Otherwise leave it empty, which keeps the decision readable at a glance.
Removing the key says the same thing, and both forms pass the check.

**This recommendation does not bind your repository.** It exists so there
is something to react to instead of a blank page: keep it, amend it or set
it aside. A team that works in French and writes for itself has good
reasons to rule `default: french` with `code: english`.

Everything below disappears when you rule, from this sentence up to the
Consequences heading, which stays. To rule, follow the steps in
[ADR-0001](ADR-0001-record-architecture-decisions.md).

## Consequences

### Positive

- An agent never has to guess the language of a name, a comment, a commit
  or a page.
- Contributors who do not read French can read and contribute to
  everything.

### Negative

- A French-speaking maintainer writes their own notes and commit messages
  in a second language, which is slower and loses nuance.
- Domain terms that only exist in French (legal, administrative) need a
  translation or stay as untranslated words in English text.

### Neutral

- Changing the ruling later means rewriting documentation, not code: the
  history keeps the old commit language either way.

## Alternatives Considered

### Everything in French

Documentation, commits, symbols and comments in French. Natural for a
French-speaking team writing for itself. But symbols in French read oddly
next to every library and API. And the repository closes itself to
non-French readers.

### French prose, English symbols

`default: french`, `code: english`. A good fit for a French-speaking team.
ontrack-engineering does not recommend it: its repositories are written for
a wider audience, and two languages means one more rule to apply.

### Another split

The four overrides are independent: nothing forces them to line up, for
example English code and comments with French documentation. Each extra
override is one more thing to remember.

## References

- [ADR-0001](ADR-0001-record-architecture-decisions.md): how ontrack-engineering ADRs are ruled on.

**The keys.**

| Key | What it holds | Allowed values |
| --- | --- | --- |
| `default` | the language of everything not overridden below | `french`, `english` |
| `documentation` | documentation, if it differs from the default | `french`, `english` |
| `commits` | commit messages, if they differ | `french`, `english` |
| `code` | symbols (functions, classes, variables), if they differ | `french`, `english` |
| `comments` | code comments, if they differ | `french`, `english` |

**Only `default` is required.** The other four are overrides: an empty or
removed key means "same as `default`", and that is a value, not an
oversight. The value is written in this file and nowhere else; whoever needs
it links here.

**Checking.** The schema refuses an empty `default` and names it, and lets
an empty override pass. It does not see a removed `default`: an absent key
passes, and only review catches it. See ADR-0001 for the command.
