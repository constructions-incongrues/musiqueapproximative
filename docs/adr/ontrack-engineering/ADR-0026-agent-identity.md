---
adr: ADR-0026
slug: agent-identity
title: Agent identity
summary: >-
  Rule whether a coding agent acts under the maintainer's account or its
  own. Recommended: the maintainer's on GitHub, its own on GitLab.
status: accepted
revision: 2
date: 2026-12-31
authors: [Tristan Rivoallan]
supersedes: []
traits:
  agent:
    identity: maintainer
---

# Agent identity

## Status

Accepted

## Context

This ADR is written for a repository kept by **one person** who works with
a coding agent. While this key is empty, the agent uses **whatever GitHub
credentials it finds** on the maintainer's machine: their `gh` session,
their SSH key.

**Everything the agent does is then recorded under the maintainer's name.**
Its commits, pushes, pull requests and comments cannot be told from the
maintainer's afterwards, as [ADR-0022](ADR-0022-review-and-merge.md) says
of its merges and approvals.

**And the review stays a merge nobody enforces.** GitHub does not let a
pull request's author approve it. When the agent opens pull requests as the
maintainer, the maintainer is their author. So ADR-0022 can only be ruled
`review.by: maintainer`: the review is the maintainer's merge. What holds
the agent back from merging is a deny entry in the agent host's settings.
Its documentation says that is not a security boundary.

**An identity of its own changes both.** The agent's work is recorded under
its name. Its pull requests have an author other than the maintainer. So the
maintainer's approval is a `peer` review in ADR-0022's sense, and GitHub
refuses the merge until it is given.

**An identity is only its own if the agent cannot reach the other one.** An
agent that runs on the maintainer's machine, with the maintainer's `gh`
session readable, has two identities and picks one. Keeping its credentials
apart is part of the answer, not a detail of it.

**Not concerned:** repositories with several maintainers, ownership
(`CODEOWNERS`) and the assignment of reviewers. Where the review happens
stays ADR-0022's convention; this ADR decides who the agent is when it
proposes.

## Decision

**Ce que ce dépôt décide.**

| Clé | Valeur | Constat |
| --- | --- | --- |
| `agent.identity` | `maintainer` | observé : les agents ouvrent leurs pull requests avec l'accès GitHub du mainteneur |

La recommandation pour GitHub est adoptée telle quelle.

**Règles.**

1. Un commit écrit avec un agent porte une ligne `Co-Authored-By` qui le nomme.
2. Une pull request ou un commentaire écrit par un agent le dit dans son texte.
3. Passer à un compte séparé demande de trancher à nouveau, avec
   [ADR-0001 locale](../local/ADR-0001-fusion-sur-demande.md) : l'approbation deviendrait
   alors exigible par GitHub.

## Consequences

### Positive

- Aucun compte ni jeton de plus à créer et à garder.

### Negative

- GitHub ne distingue pas l'agent de la personne : seules les lignes de commit et le texte
  des pull requests le font, et rien ne les vérifie.
- Un agent a les mêmes droits que le mainteneur : ses consignes et le ruleset sont les
  seules barrières.

### Neutral

- Certains commits d'agent portent « Claude » comme auteur : c'est la fusion en un seul
  commit qui les rattache au mainteneur.

## Alternatives Considered

### `maintainer`

The agent acts under the maintainer's name. No setup, and no way to tell
its work apart afterwards; the deny entries protect against a mistake, not
a workaround. The recommendation for one person, for the cost reason above.

### The agent approves the maintainer's pull requests

Instead of a bypass, the agent's identity gives the approval the
maintainer's own pull requests need. ADR-0022 forbids it: the agent never
approves, under any account, and an agent's approval would make its advice
the gate.

### Every change goes through the agent

No bypass: the maintainer never opens a pull request themselves. A rule
the maintainer breaks the first time they fix a typo.

### A `Co-Authored-By` trailer alone

Free, and already common. It labels commits, enforces nothing, and does
not reach merges, pushes or comments.

### `CODEOWNERS` with a required code owner review

Routes each path to its owner, and can require that owner's approval. While
the maintainer is the only account that approves, it names the same person
the approval already comes from. It belongs to a repository with several
maintainers, as ADR-0022 says.

## References

- Original to ontrack-engineering.
- [ADR-0001](ADR-0001-record-architecture-decisions.md): how ontrack-engineering ADRs are ruled on.
- [ADR-0015](ADR-0015-secrets.md): where the agent's token is stored.
- [ADR-0017](ADR-0017-agent-tooling.md): `agent.hosts`, which decides how the credentials are kept apart.
- [ADR-0018](ADR-0018-dependencies.md): Dependabot, the other bypass actor under `peer`.
- [ADR-0022](ADR-0022-review-and-merge.md): where the review happens, which `own` lets be an approval.
- GitHub: [approving a pull request](https://docs.github.com/en/pull-requests/collaborating-with-pull-requests/reviewing-changes-in-pull-requests/approving-a-pull-request-with-required-reviews), [creating rulesets](https://docs.github.com/en/repositories/configuring-branches-and-merges-in-your-repository/managing-rulesets/creating-rulesets-for-a-repository), [rules API](https://docs.github.com/en/rest/repos/rules), [installation tokens](https://docs.github.com/en/apps/creating-github-apps/authenticating-with-a-github-app/generating-an-installation-access-token-for-a-github-app), [commit signature verification](https://docs.github.com/en/authentication/managing-commit-signature-verification/about-commit-signature-verification), [terms of service](https://docs.github.com/en/site-policy/github-terms/github-terms-of-service). Claude Code: [sandboxing](https://code.claude.com/docs/en/sandboxing), [settings](https://code.claude.com/docs/en/settings-reference). Read on 2026-11-15.

**The key.**

| Key | What it holds | Allowed values |
| --- | --- | --- |
| `agent.identity` | under whose forge identity the agent commits, pushes and opens pull requests | `maintainer`, `own` (then ADR-0022 `review.by: peer` on GitHub, `maintainer` on GitLab) |

**An empty key is not a value.** The value is written in this file and
nowhere else; whoever needs it links here. See ADR-0001 for the check
command.

**Revisions.** What changed in the convention at each revision, and what
a repository that already ruled must rule on again.

- Revision 2: with ADR-0011's `forge.vendor: gitlab`, the recommended value is `own` with ADR-0022 `review.by: maintainer`, and its rules are the three above. A repository on GitHub has nothing to rule on. A repository on GitLab that ruled `maintainer` rules again, or keeps it and says that nothing on the forge keeps the agent from merging.
