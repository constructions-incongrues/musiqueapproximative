---
adr: ADR-0015
slug: secrets
title: Secrets
summary: >-
  Keep secrets out of the repository and out of agents' reach.
  Recommended: a secret manager for storage, and gitleaks refusing a
  commit that holds a secret.
status: accepted
revision: 3
date: 2026-12-31
authors: [Tristan Rivoallan]
supersedes: []
check: npx --no-install ontrack-engineering-check ADR-0015
instructions:
  - "Never write a secret's value into a file or a commit; read it through the mechanism `secrets.storage` names."
  - "When a secret has been pushed, do not rewrite history to remove it, no `git filter-repo`, no rebase, no force-push: say it must be revoked at its provider and a new one issued, and leave the history as it is."
traits:
  secrets:
    storage: keychain
    guard: trufflehog
---

# Secrets

## Status

Accepted

## Context

While these keys are empty, an agent that needs an API key **puts it where
it is easiest to reach**. That is a `.env` file, a test fixture, a
configuration default. The gitignore covers the first case, if someone wrote it. Nothing
covers the other two, and nothing stops the commit.

**A secret is any value that grants access on its own**: API key, token,
password, private key, connection string with credentials. Its name is not
a secret; its value is.

**The agent is itself a leak channel, and git is not the only exit.** A
`.env` file of clear values, gitignored, never reaches the repository. But
an agent reads it as soon as it looks for why a variable is missing. The
value then goes into the model's context and into the session transcripts.
A file that holds only **references** to values (the way to fetch them, not
the values) can be read without leaking anything.

**What references protect, and what they do not.** They stop the
**passive** leak: a file read to understand an error. They do not stop the
**active** one: a process that inherits the environment, such as an agent
running `printenv`, sees the resolved values. No storage hides a secret from
a process it was handed to. This ADR does not claim otherwise.

**Two moments, two keys, and neither replaces the other.** `storage` decides
where the value lives **while you work**. `guard` decides what **refuses a
commit** that carries one anyway, because storage is a habit and habits
fail.

**Not concerned:** the secrets your CI uses. They live in the forge, under
the rules of [ADR-0011](ADR-0011-forge-and-ci.md). The state file of a
provisioning tool holds secrets too:
[ADR-0027](ADR-0027-infrastructure.md) keeps it out of the repository.

## Decision

**What ontrack-engineering fixes, and is not up for ruling:**

1. **No secret value enters the repository**, in any file and any commit,
   history included.
2. **A leaked secret is revoked, not rewritten out of history.** Once
   pushed, it has been fetched, forked or cached; `git filter-repo` removes
   it from your copy only. Revoke it at its provider, issue a new one, and
   leave the history as it is. The instinct to "clean up the commit",
   an agent's first of all, is the one to resist.

What is yours to decide is the **mechanism**.

**Ce que ce dépôt décide.**

| Clé | Valeur | Constat |
| --- | --- | --- |
| `secrets.storage` | `keychain` | absent jusqu'ici : les mots de passe des bases de production étaient écrits dans `etc/*/.env` et dans le `Makefile`, dépôt public |
| `secrets.guard` | `trufflehog` | déjà en place : `.trunk/trunk.yaml` l'active, et le workflow `pr.yml` le lance sur chaque pull request |

`secrets.storage` suit la recommandation. Les commandes qui ont besoin du mot de
passe de production le lisent dans `PROD_DATABASE_PASSWORD` ; le `Makefile`
montre comment le ranger dans le trousseau.

**Écart avec la recommandation :** `trufflehog` au lieu de `gitleaks`. Il tourne
déjà et ne demande rien à installer sur chaque poste.

## Consequences

### Positive

- Aucun mot de passe de production n'est plus lisible dans les fichiers du
  dépôt, ni par un agent qui les parcourt.
- Une fuite a une seule réponse écrite, la révocation. C'est celle appliquée le
  2026-12-31 aux deux bases.

### Negative

- `trufflehog` tourne sur la pull request, donc après l'envoi : un secret
  détecté est déjà public et doit être révoqué.
- Les mots de passe de base étaient dans le dépôt malgré lui. La relecture reste
  nécessaire.
- `ontrack check` ne vérifie rien pour cet outil.
- Le trousseau ne fonctionne que sur macOS et ne suit pas d'une machine à l'autre.

### Neutral

- Sur le serveur, la configuration du site garde ses valeurs en clair, hors du
  dépôt. Les secrets de la CI relèvent de ADR-0011.
- `etc/musiqueapproximative.localhost/.env` garde le mot de passe de la base
  Docker locale, qui ne donne accès à rien d'autre.

## Alternatives Considered

### References resolved by a secret manager

Files hold the way to fetch a value, not the value. Recommended; the tool
depends on what your organization provides, on your platform, and on
whether secrets are shared: `keychain`, `1password` and `sops` are examples.

### A `.env` file of clear values, gitignored (`env-file`)

No tool, and the convention most repositories already follow. It keeps
values out of git, but not out of an agent's context. A legitimate value
when you accept that cost: write `env-file`, and name the cost in your
Consequences.

### A committed `.env.example`

Variable names without values, so a reader knows what to set. Not required
here: with references, the `.envrc` already lists the names, and without
them, the example adds a second file to keep in step.

### Rewriting history after a leak

Makes the secret disappear from your copy, and only from it. Rejected in
favour of revocation, which works whoever already fetched the commit.

### Denying the agent access to `.env`

An agent permission rule that refuses to read the file. Not recommended:
a shell command reads it anyway, and ontrack-engineering does not configure one
agent's tooling.

### No guard

Review is the only check. A secret is then caught after it was pushed,
which is when revocation becomes mandatory.

## References

- Suggested skills: `claude-security` from `claude-security@claude-plugins-official`, to scan the repository or a diff.
- Original to ontrack-engineering.
- [ADR-0001](ADR-0001-record-architecture-decisions.md): how ontrack-engineering ADRs are ruled on.
- [ADR-0011](ADR-0011-forge-and-ci.md): where CI secrets live, and the rules that keep them out of logs and forks.
- [ADR-0005](ADR-0005-validation.md): environment variables are a boundary; their shape is validated there, their values are kept here.
- [gitleaks](https://github.com/gitleaks/gitleaks), [direnv](https://direnv.net/), [sops](https://github.com/getsops/sops).

**The keys.**

| Key | What it holds | Allowed values |
| --- | --- | --- |
| `secrets.storage` | where secret values live **while you work** | the name of your secret manager, such as `keychain`, `1password` or `sops`; `env-file`; or `none` (see below) |
| `secrets.guard` | what refuses a commit carrying a secret, **before it is made** | a tool name such as `gitleaks`, or `none` |

**`storage: none` means this repository handles no secret at all**, not
that you have not decided where they go. A repository that reads an API key
writes where that key lives.

**`guard: none` is a value, and a weak one**: the guard exists for the
accident, which happens just as well in a repository that "has no secrets".

**`rejected` is hard to justify here.** The two fixed rules apply whatever
you rule. A repository with no secret and no guard writes `none` twice, so
an agent knows it was decided.

**Neither key is checked against a list.** The schema checks that you
gave a value, never that the value is right. Both keys are required: an empty
key is not a value. The value is written in this file and nowhere else;
whoever needs it links here. See ADR-0001 for the check command.

**Revisions.** What changed in the convention at each revision, and what
a repository that already ruled must rule on again.

- Revision 2: in a new repository with no `origin` remote, the check reads every commit instead of failing on a missing `origin/HEAD`. The keys are unchanged: nothing to rule on again.
- Revision 3: the check runs `betterleaks` when `secrets.guard` names it, as it runs `gitleaks`. The keys are unchanged: nothing to rule on again.
