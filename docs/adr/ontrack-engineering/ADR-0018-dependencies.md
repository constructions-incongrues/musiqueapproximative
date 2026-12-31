---
adr: ADR-0018
slug: dependencies
title: Dependencies
summary: >-
  Keep dependencies pinned and updated by a bot. Recommended: Dependabot,
  with a three-day cooldown, and automerge for patches that pass the
  checks.
status: accepted
revision: 2
date: 2026-12-31
authors: [Tristan Rivoallan]
supersedes: []
check: npx --no-install ontrack-engineering-check ADR-0018
traits:
  dependencies:
    updater: dependabot
    automerge: patch
---

# Dependencies

## Status

Accepted

## Context

[ADR-0011](ADR-0011-forge-and-ci.md) rule 3 pins every action by commit
SHA. A pin does not move, so it does not update either. Without a tool that
proposes the new SHA, it stays where it was written, security fixes
included. The same holds for every dependency a lockfile freezes.

While these keys are empty, an agent that meets a bot's pull request does
not know **whether it may merge it**. It either leaves it open, and the
pull requests pile up until someone closes them all unread, or it merges
what nobody checked.

**Two moments, two keys.** `updater` decides what **proposes** an update.
`automerge` decides which of those proposals **merge without a person**.
The second matters more to an agent than the first.

**A green check is not a review.** Automerge trusts the required checks of
ADR-0011 and nothing else. A patch release can be broken in a way no test
covers, or published by someone who took over the package. Waiting a few
days before proposing it lets others find out first; it proves nothing
about the code.

**Automerge is the exception
[ADR-0022](ADR-0022-review-and-merge.md) allows** to its rule that a
person reviews: a workflow the repository ruled merges the update, not an
agent. With ADR-0022's `review.by: peer`, the ruleset requires an approval.
So Dependabot is the one actor in its bypass list, and its automerge passes
the approval rule. No other actor goes there, except the repository admin
role under [ADR-0026](ADR-0026-agent-identity.md)'s `agent.identity: own`.

**Not concerned:** security alerts that report a vulnerable dependency
without proposing an update. They inform, under
[ADR-0019](ADR-0019-vulnerabilities.md); this ADR is about what keeps the
repository current. Nor is adding a new dependency: that is
[ADR-0020](ADR-0020-adding-dependencies.md)'s convention.

## Decision

**What ontrack-engineering fixes, whatever you rule:**

1. **No automerge without `forge.gate: blocking`** (ADR-0011). With
   `informative` or `none`, a required check does not exist, and automerge
   merges code no test stood in front of. That combination is forbidden.
2. **A cooldown before any update is proposed**: at least three days after
   its release, written explicitly in the configuration (`cooldown` for
   Dependabot, `minimumReleaseAge` for Renovate). It is the only defence an
   automerged update has against a compromised release.
3. **Updates to GitHub Actions are never merged automatically**, whatever
   the level. A new SHA runs with the pipeline's rights, and its version
   number says nothing about what changed. A person merges them.
4. **Major updates are always reviewed by a person.**
5. **The ecosystems watched follow from tracked files**, not from the
   agent's judgement: a `package.json` adds `npm`, a `.github/workflows/`
   directory adds `github-actions`, a `pyproject.toml` adds `pip`. An
   ecosystem no file justifies is not configured.

What is yours to decide is the tool, and how far automerge goes.

**Ce que ce dépôt décide.**

| Clé | Valeur | Constat |
| --- | --- | --- |
| `dependencies.updater` | `dependabot` | en place : `.github/dependabot.yml` ; npm y est ajouté avec cette décision |
| `dependencies.automerge` | `patch` | `.github/workflows/dependabot-fusion.yml` arrive avec cette décision, inactif tant que `Verdict des tests` n'est pas exigé sur `main` |

La recommandation est adoptée telle quelle.

**Règles.**

1. Aucune fusion automatique sans contrôle bloquant. Le correctif part en
   ligne avec la version suivante ([ADR-0012](ADR-0012-delivery.md)) : le workflow lit le ruleset et ne fusionne rien si `Verdict des tests` n'y est pas exigé.
2. Trois jours d'attente entre la sortie d'une version et sa proposition, écrits dans
   `.github/dependabot.yml`.
3. Les montées d'actions GitHub ne se fusionnent jamais seules.
4. Les montées mineures et majeures sont relues par une personne.
5. Les écosystèmes suivis découlent des fichiers du dépôt : `docker`, `composer`, `npm`,
   `github-actions`.

Les outils que mise installe ne sont pas suivis : voir [ADR-0025](ADR-0025-tools.md).

## Consequences

### Positive

- Les correctifs, de sécurité compris, n'attendent plus une relecture.

### Negative

- Un correctif fusionné seul part en ligne sans que personne ne l'ait lu. Les tests sont
  la seule barrière, et leur couverture n'est pas mesurée
  ([ADR-0007](ADR-0007-tests.md)).
- La fusion est demandée avec le jeton du workflow. GitHub peut ne pas déclencher les
  workflows qui suivent une fusion faite ainsi (purge de Cloudflare, contrôle du site,
  release-please) : à vérifier sur la première.

### Neutral

- Les correctifs ont leur propre groupe : une montée mineure dans le même lot les
  retiendrait.

## Alternatives Considered

### `dependabot`

Recommended. Built in, no app to trust, configured in one file. It merges
nothing by itself, which costs a workflow.

### `renovate`

It brings:

- native automerge per rule (`packageRules` with `matchUpdateTypes`);
- `minimumReleaseAge`;
- a preset that pins actions to SHAs (`helpers:pinGitHubActionDigests`);
- regex managers for versions in a Dockerfile or a Makefile;
- a dashboard issue listing every pending update.

The cost: a third-party GitHub App with write access, or a
self-hosted runner to maintain. Its multi-forge reach buys nothing here,
since ADR-0011 fixes GitHub. A legitimate value when pinning or custom
managers matter more than the app.

### `updater: none`

Updates by hand, when someone thinks of it. Tenable for a repository with
no dependency and no workflow; elsewhere, pins go stale silently.

### `automerge: minor`

Fewer pull requests to read. A minor can change behaviour within semver's
promise, and a test suite seldom covers all of it.

### `automerge: none`

Every update read by a person. The safest, and the one whose pull requests
pile up first.

## References

- Suggested skills: `github-project` from `github-project@netresearch-claude-code-marketplace`, for auto-merge of Dependabot pull requests and the repository settings it needs.
- Original to ontrack-engineering.
- [ADR-0001](ADR-0001-record-architecture-decisions.md): how ontrack-engineering ADRs are ruled on.
- [ADR-0011](ADR-0011-forge-and-ci.md): `forge.gate`, and the rules every workflow obeys, the automerge one included.
- [ADR-0009](ADR-0009-branching.md): the merge method `gh pr merge` uses.
- GitHub documentation: [Dependabot options reference](https://docs.github.com/en/code-security/dependabot/working-with-dependabot/dependabot-options-reference) and [automating Dependabot with GitHub Actions](https://docs.github.com/en/code-security/dependabot/working-with-dependabot/automating-dependabot-with-github-actions); Renovate [configuration options](https://docs.renovatebot.com/configuration-options/) and [helper presets](https://docs.renovatebot.com/presets-helpers/), read on 2026-11-14.

**The keys.**

| Key | What it holds | Allowed values |
| --- | --- | --- |
| `dependencies.updater` | what proposes dependency updates | `dependabot`, `renovate`, `none` |
| `dependencies.automerge` | the largest update that merges without a person, actions and majors excepted | `none`, `patch`, `minor` |

**What the check does not see.** It refuses an empty or unknown value. It
reads neither `.github/dependabot.yml` nor `renovate.json`, nor ADR-0011:
`automerge: patch` with `forge.gate: informative` passes it, and review
catches it.

**An empty key is not a value**: both are required. The value is
written in this file and nowhere else; whoever needs it links here. See
ADR-0001 for the check command.

**Revisions.** What changed in the convention at each revision, and what
a repository that already ruled must rule on again.

- Revision 2: with `dependabot` and `dependencies.automerge` `patch` or `minor`, the check reads in GitHub Actions that "Allow auto-merge" is on. The keys are unchanged: nothing to rule on again. Give the ADR-0018 step `GH_TOKEN`, and turn the setting on if the check fails.
