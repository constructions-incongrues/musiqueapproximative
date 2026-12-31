---
adr: ADR-0013
slug: frontend
title: Frontend
summary: >-
  Rule the frontend framework, and keep styling in the design system's
  tokens. Recommended: Astro, static by default, with islands where a page
  needs them.
status: proposed
revision: 1
date:
authors: []
supersedes: []
traits:
  frontend:
    framework:
---

# Frontend

## Status

Proposed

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

**What ontrack-engineering recommends, and why.**

| Key | Recommended value | Reason |
| --- | --- | --- |
| `frontend.framework` | `astro` | the same Vite toolchain as the documentation site ([ADR-0008](ADR-0008-documentation.md)). Static HTML by default, so a page ships no JavaScript it does not need. Islands in React, Vue or Svelte where a page needs interactivity |

**The value is the name the framework is installed under** (`astro`,
`react`, `vue`, `svelte`, `@angular/core`…), with no version: the version
lives in the dependency file. Any framework is a valid value; another one
than `astro` says why in this ADR's body.

**What ontrack-engineering fixes, whatever the framework.**

1. **Pin the scaffolder and the major version.** Create the project with an
   exact version of its generator (`npm create astro@<version>`), never
   `@latest`, never a globally installed command line. No version range in
   the dependency file crosses a major version.
2. **One package manager, one lockfile.** A second package manager adds a
   second lockfile, and the two drift.
3. **Pin coupled packages exactly.** Packages that must move together (a
   component library and its framework bindings) use the same exact
   version, without `^` or `~`.
4. **Commit no unpinned tool configuration a generator leaves behind.** An
   `.mcp.json` that runs `npx -y <package>` resolves a different server on
   every run: delete it before the first commit, or pin it.
5. **Style through design tokens.** No hard-coded colour, font weight or
   spacing in components. They come from the design system's tokens or
   theme, so a change of theme is one change.
6. **Self-host fonts.** A font loaded from a third-party host leaks visits,
   and needs a `font-src` entry in the Content Security Policy. It cannot be
   pinned either: `@font-face` takes no integrity attribute. Fetch font and
   icon files at a tag, never a branch, and check them against their
   published hashes.
7. **Test end to end with Playwright.** Wait for the state you assert
   instead of reading it immediately, and check which element actually
   scrolls before scrolling.
8. **Write down silent failures.** Some setup steps render a blank page with
   no error when omitted: an unregistered component, a missing theme class.
   The repository's own documentation lists them.

**Departing from a rule** is declared in your own ADR, with its reason.

Everything below disappears when you rule, from this sentence up to the
Consequences heading, which stays. To rule, follow the steps in
[ADR-0001](ADR-0001-record-architecture-decisions.md).

## Consequences

### Positive

- An agent sets up the same framework the same way every time, from a
  pinned generator.
- Pages ship static HTML unless they need interactivity, which keeps them
  fast and readable without JavaScript.
- The documentation site and the application share one toolchain.

### Negative

- A highly interactive application (a dashboard, an editor) gains little
  from Astro's static default and is often better served by a
  single-page framework.
- Islands in another framework mean two component models in one
  repository.

### Neutral

- The design system itself is not a trait: name it in this ADR's body if
  the repository uses one.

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
