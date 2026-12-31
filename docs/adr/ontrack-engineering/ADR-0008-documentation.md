---
adr: ADR-0008
slug: documentation
title: Documentation
summary: >-
  Rule where documentation lives, which tool builds it and which version
  the site shows. Recommended: Starlight under docs/, written for the
  public.
status: accepted
revision: 3
date: 2026-12-31
authors: [Tristan Rivoallan]
supersedes: []
check: npx --no-install ontrack-engineering-check ADR-0008
traits:
  docs:
    tool: starlight
    root: docs/
    audience: public
    channels: [main]
---

# Documentation

## Status

Accepted

## Context

While these keys are empty, an agent that has to write a page does not know
**where to put it**. Nor whether **it has to touch a navigation file**, or
**what it may write in it**. It drops the file by guesswork, leaves a stale table
of contents behind, and may publish an internal URL in a page the world
reads. Nor does it know **which version of the pages the site shows**. A
site deployed from the default branch describes features no release has.
Whoever installed the latest release then copies an option that does not
exist yet. Once these four values are written, it knows.

**This ADR governs the documentation written for whoever uses the
product**: guides, tutorials, references. Two other readers have their own
documents, ruled elsewhere: whoever changes the product reads the
architecture document ([ADR-0010](ADR-0010-architecture-documentation.md)),
and whoever rules reads the ADRs in `docs/adr/`. `docs.root`,
`docs.audience`, `docs.channels` and Diátaxis apply to the user
documentation only.

**The classification is not decided here.** ontrack-engineering requires
[Diátaxis](https://diataxis.fr/) (tutorial, how-to guide, explanation,
reference) and the Google developer documentation style for prose. Which words to use
is [ADR-0028](ADR-0028-writing.md)'s. What is
yours is the **tooling**, the **location** and the **audience**.

## Decision

**Ce que ce dépôt décide.**

| Clé | Valeur | Constat |
| --- | --- | --- |
| `docs.tool` | `starlight` | pas encore en place : le site est construit par Antora (`antora-playbook.yml`), à partir de 24 fichiers AsciiDoc |
| `docs.root` | `docs/` | en place : `start_path: docs` dans `antora-playbook.yml` |
| `docs.audience` | `public` | en place : le dépôt est public et le site est servi par GitHub Pages |
| `docs.channels` | `[main]` | en place : `.github/workflows/documentation.yml` publie à chaque poussée sur `main`, qui est aussi la mise en production du site |

La recommandation est adoptée telle quelle. Antora reste en service jusqu'à la
conversion.

## Consequences

### Positive

- La navigation suit l'arborescence : ajouter une page ne demande plus de tenir
  `nav.adoc` à la main, ni le contrôle de la CI qui la surveille.
- La documentation est en Markdown, comme les ADR.

### Negative

- Le dépôt ne suit pas encore cette décision, et `ontrack check` échoue sur cette
  ADR jusqu'à la conversion. Il faut convertir les pages AsciiDoc, l'interface et
  la publication.
- Les adresses des pages publiées changeront, sauf redirections.
- Starlight ajoute un site Node.js à tenir à jour dans un dépôt PHP.
- `public` interdit d'écrire un détail d'infrastructure ou une adresse interne
  dans une page.

### Neutral

- La langue de la documentation relève de
  [ADR-0002, langue](ADR-0002-localization.md).

## Alternatives Considered

### Starlight

A generated site on Astro, automatic navigation. Recommended, for the
reasons above.

### Docusaurus

A generated site on React, automatic navigation. It reads `docs/` by
default and renders Mermaid through an official theme (which also needs
`@mermaid-js/layout-elk` installed). Its versioning copies the pages per
version, which `docs.channels` does not need (see below). Its default build was the
slowest measured, about seven times Starlight's; with `future.faster` and
`future.v4` turned on it comes within about 25 % of Starlight. LikeC4 views
need `likec4 codegen webcomponent` before every build. A sound value:
turn `future.faster` on if you choose it.

### MkDocs

A generated site in Python, for a repository with no Node.js at all.

### A generated site, hand-kept navigation

More control over order, and one more file to update with every page.

### No site

Pages are read on the forge. A tenable value, frequent for a repository
with no outside readers; write `docs.tool: none`.

### Versioned copies

A copy of the pages per version, as Docusaurus's `versioned_docs/`.
Refused: an agent finds the same page several times and edits the wrong
copy, or fixes one and forgets the others. Building each channel from its
own commit keeps `docs/` in one place.

### Channels derived from ADR-0012

Publish `release` when `delivery.environments` deploys on tags, `main` when
it deploys on merge. Refused: what a reader of the documentation should see
is not what a user receives. A package deployed only on tags may still want
its default branch readable.

### One enum value

`docs.channels: release | main | both`. Simpler to read, but a later
value, such as older majors kept online, would turn it into a list and
break every ruling. The list takes that value without breaking any.

## References

- Suggested skills: `write-for-humans` from `docs-hygiene@melodic-software`.
- Build times measured on 2026-11-14, Apple M1 Pro, Node 22, three cold
  builds each (outputs and caches removed). The site held 302 Markdown
  pages, 30 of them with a Mermaid diagram, and one page with a LikeC4 view. The medians:
  - Docusaurus 3.10.2 default: 57.6 s, of which 1.5 s of LikeC4 code generation.
  - Docusaurus 3.10.2 with `future.faster`: 10.4 s, of which 1.6 s.
  - Starlight 0.43.1 on Astro 7.4: 7.6 s, the Pagefind index included.

  The development server was not measured.
- [ADR-0001](ADR-0001-record-architecture-decisions.md): how ontrack-engineering ADRs are ruled on.
- [Diátaxis](https://diataxis.fr/) and the [Google developer documentation style guide](https://developers.google.com/style).

**The keys.**

| Key | What it holds | Allowed values |
| --- | --- | --- |
| `docs.tool` | what generates the site, if there is one | `starlight`, `docusaurus`, `mkdocs`, `none` |
| `docs.root` | the directory the pages live in | a path, for example `docs/` |
| `docs.audience` | how far this documentation reaches | `single-user`, `team`, `public`, as described above |
| `docs.channels` | which versions of the pages the site publishes | a list of `release`, `main`, or both, each at most once; absent when `docs.tool` is `none` |

**`docs.audience` is not decorative.** `public` commits an agent to never
writing an internal URL, a customer name or an infrastructure detail in a
page. `single-user` says the opposite: nothing leaves the repository, and a
raw note belongs there. **Nothing checks it**: review does, which is why the
value must be written rather than assumed.

**Two of these keys are decided by looking at the repository**, not by
reading this file. Does a site already exist? Where do the pages live?
Only `docs.audience` is decided by reading.

**`docs/adr/` does not move with `docs.root`.** It is where ontrack reads
the ADRs, not a documentation page; the architecture document stays where
ADR-0010 puts it.

**What these keys do not cover:** the Diátaxis classification, the prose
style, the language, the architecture document and the ADRs. **And Diátaxis
itself is not refused here**: `rejected` means you keep no user
documentation, whatever ADR-0010 rules, not that you classify it
differently.

**`docs.tool`, `docs.root` and `docs.audience` are required, and so is
`docs.channels` unless `docs.tool` is `none`**: an empty key is not a
value. The value is
written in this file and nowhere else; whoever needs it links here. See
ADR-0001 for the check command.

**Revisions.** What changed in the convention at each revision, and what
a repository that already ruled must rule on again.

- Revision 2: the ADR governs the user documentation only; the architecture document and the ADRs are ADR-0010's, and no path moves with `docs.root` any more. Keys and values are unchanged, but the scope of `docs.root` and `docs.audience` narrowed: check that your values still hold for the user documentation alone.
- Revision 3: adds `docs.channels`, the versions of the pages the site publishes. A repository whose `docs.tool` is not `none` must rule on it. Its deploy workflow must run on the pushes the value names. With `docs.tool: none`, there is nothing to rule on.
