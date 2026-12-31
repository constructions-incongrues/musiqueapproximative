---
adr: ADR-0011
slug: forge-and-ci
title: Forge and continuous integration
summary: >-
  Rule the forge and what its pipeline enforces. Recommended: checks that
  block the merge, workflows audited by zizmor, and actions pinned by SHA.
status: accepted
revision: 7
date: 2026-12-31
authors: [Tristan Rivoallan]
supersedes: []
check: npx --no-install ontrack-engineering-check ADR-0011
instructions:
  - "Pin an action to the commit its tag points to, read from the action's repository (`git ls-remote https://github.com/<owner>/<repo> refs/tags/<tag>`, the `^{}` line for an annotated tag), never from memory; when you cannot read it, write no SHA and say which pins are missing."
traits:
  forge:
    vendor: github
    gate: blocking
    audit: zizmor
    integration: queue
---

# Forge and continuous integration

## Status

Accepted

## Context

An agent opening a pull request must know three things. Does a red
pipeline block the merge? Only if a ruleset, on the forge, requires the
check. Does a tool read the workflows it writes? Nobody else does. Is the
default branch tested as merged? Two green pull requests can leave it red
once both merge.

## Decision

**Ce que ce dépôt décide.**

| Clé | Valeur | Constat |
| --- | --- | --- |
| `forge.vendor` | `github` | en place |
| `forge.gate` | `blocking` | en place : le ruleset `main` exige « Validation du code » |
| `forge.audit` | `zizmor` | arrive avec cette décision : `.github/workflows/zizmor.yml` |
| `forge.integration` | `queue` | en place : la file de fusion du ruleset, en `ALLGREEN` et `SQUASH` |

La recommandation est adoptée telle quelle.

**Règles.**

1. La production ne part que d'une version, taguée sur `main` ([ADR-0012](ADR-0012-delivery.md)).
2. Les secrets vivent dans les secrets de GitHub, jamais dans un fichier. Un agent donne
   leur nom, une personne saisit leur valeur.
3. Les actions sont épinglées par empreinte, celles de `actions/*` comprises, et les
   images par digest.
4. Aucun job n'écrit un secret dans un journal.
5. Une contribution venue d'un fork ne reçoit aucun secret, et aucun job qui a les droits
   du dépôt n'exécute son code.
6. Tout workflow dont un contrôle est exigé, ou qui envoie des résultats d'analyse à
   GitHub, a le déclencheur `merge_group`. Scorecard ne sait analyser que `main` : son job
   y est sauté.
7. Une alerte de zizmor ne s'écarte que sur sa ligne, avec sa raison : un agent le
   propose, une personne fusionne.

Deux alertes sont écartées : `workflow_run` dans `pr_annotate.yml`, qui n'exécute pas le
code de la pull request, et l'installation d'Antora sans verrou, qui part avec Starlight.

## Consequences

### Positive

- Une action dont l'étiquette est déplacée ne change plus ce que la CI exécute.
- Les droits d'écriture ne sont donnés qu'aux jobs qui en ont besoin.

### Negative

- Le ruleset n'exige que « Validation du code ». Les tests et les contrôles ajoutés
  depuis préviennent, mais ne bloquent pas tant que le mainteneur ne les y ajoute pas.
- La version de zizmor est écrite à deux endroits, `mise.toml` et `zizmor.yml`.

### Neutral

- Dependabot met à jour les empreintes ; ces montées se fusionnent à la main
  ([ADR-0018](ADR-0018-dependencies.md)).

## Alternatives Considered

### `forge.integration: queue`, `up-to-date` or `none`

A queue costs a `merge_group` trigger per required workflow.
`up-to-date` costs about N² runs for N parallel pull requests. `none` is
cheapest, and the default branch can turn red with no pull request at
fault.

### actionlint, or CodeQL's `actions` language

Neither flagged what zizmor found.

## References

- [ADR-0001](ADR-0001-record-architecture-decisions.md): how to rule.
- [Test a workflow](https://github.com/trivoallan/ontrack-engineering/blob/main/docs/how-to/test-a-workflow.md); [what the tools catch](https://github.com/trivoallan/ontrack-engineering/blob/main/docs/evidence/forge-and-ci.md).

**Revisions.** What changed in the convention at each revision, and what
a repository that already ruled must rule on again.

- Revision 2: a new key, `forge.audit` (`zizmor`, another tool or `none`, recommended `zizmor`), three rules for `zizmor`, and an `audit` stage. Rule on `forge.audit`; nothing else to rule on again.
- Revision 3: a new key, `forge.review` (`peer`, `author` or `agent`, recommended `peer`), which says who can accept a change, and what `author` leaves beside each value of `forge.gate`. Rule on `forge.review`; nothing else to rule on again.
- Revision 4: `forge.review` moves to [ADR-0022](ADR-0022-review-and-merge.md) as `review.by`, with what it leaves beside each value of `forge.gate`. Rule on `review.by` there, then delete `forge.review` from this file: the check fails while it remains.
- Revision 5: a new key, `forge.integration` (`queue`, `up-to-date` or `none`; recommended `queue` when an organization owns the repository, `up-to-date` otherwise), and what each value fixes. Rule on `forge.integration`; nothing else to rule on again.
- Revision 6: a new key, `forge.vendor` (`github` or `gitlab`), and what each value of the other keys means on self-managed GitLab CE. An absent key reads as `github`: a repository on GitHub has nothing to rule on. A repository that ruled this ADR `rejected` because its forge is GitLab may rule it again, with `forge.vendor: gitlab`.
- Revision 7: with `forge.gate: blocking`, the check reads the forge's setting. In GitHub Actions, a ruleset must require at least one status check on the default branch. In GitLab CI with a `GITLAB_TOKEN`, "Pipelines must succeed" must be on. The keys are unchanged: nothing to rule on again. On GitHub, give the ADR-0011 step `GH_TOKEN`; on GitLab, a `GITLAB_TOKEN` variable if you want the setting read. Turn the setting on if the check fails.
