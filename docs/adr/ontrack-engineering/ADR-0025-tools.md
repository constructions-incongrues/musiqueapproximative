---
adr: ADR-0025
slug: tools
title: Tools outside the package manager
summary: >-
  Pin every tool outside the package manager, with its checksum, in one
  committed place. Recommended: a script for one tool, mise or aqua for
  several.
status: accepted
revision: 1
date: 2026-12-31
authors: [Tristan Rivoallan]
supersedes: []
check: npx --no-install ontrack-engineering-check ADR-0025
traits:
  tools:
    manager: mise
---

# Tools outside the package manager

## Status

Accepted

## Context

Several ADRs name a tool that is neither a dependency in the manifest nor a
GitHub Action. The guard of [ADR-0015](ADR-0015-secrets.md) is one, the
scanner of [ADR-0019](ADR-0019-vulnerabilities.md) when it runs locally
another, a workflow linter a third. No lockfile records such a binary.

While this key is empty, an agent that needs one **installs it the way the
place it runs in suggests**. In the repository that raised the question,
one binary was handled three ways:

- on the runner, a script pinned it by version and checksum;
- on a workstation, a hook message asked for `brew install`, with no
  version;
- in a remote agent session, it was missing, and a commit went through
  without the hook.

**The workstation and the runner can then differ without anyone
noticing**, and the guard an ADR rules does not run everywhere the ADR
applies.

**A tool manager is itself such a tool.** It is a binary fetched from the
network, and it fetches others.

**Not concerned:** dependencies in the manifest
([ADR-0020](ADR-0020-adding-dependencies.md)), actions and images
([ADR-0011](ADR-0011-forge-and-ci.md) rule 3), the language runtime
([ADR-0004](ADR-0004-languages.md)).

## Decision

**Ce que ce dépôt décide.**

| Clé | Valeur | Constat |
| --- | --- | --- |
| `tools.manager` | `mise` | installé avec cette décision : `mise.toml` et `mise.lock` épinglent les outils |

La recommandation est adoptée telle quelle : elle retient un gestionnaire dès qu'il y a
plusieurs outils.

| Outil | Rôle |
| --- | --- |
| `trufflehog` | la recherche de secrets ([ADR-0015](ADR-0015-secrets.md)) |
| `zizmor` | la sûreté des workflows ([ADR-0011](ADR-0011-forge-and-ci.md)) |
| `@trunkio/launcher` | la commande `trunk` ; il installe la version de Trunk qu'épingle `.trunk/trunk.yaml` |

**Règles.**

1. La version et l'empreinte de chaque outil vivent dans `mise.toml`, `mise.lock` et
   `.mise/locks/`, et nulle part ailleurs. Une version sans empreinte n'est pas épinglée.
2. Le poste, la CI et une session d'agent installent depuis là, avec
   `mise install --locked`. Aucun ne se rabat sur `brew install`.
3. mise lui-même s'installe à une version connue ; `min_version` dans `mise.toml` donne
   le minimum.

Les linters que Trunk lance restent épinglés dans `.trunk/trunk.yaml`. `trufflehog` y
figure aussi : les deux versions bougent ensemble.

**Qui met à jour.** Le mainteneur, à la main : il change la version dans `mise.toml`,
lance `mise lock`, et commite l'empreinte dans la même pull request. Dependabot ne lit
pas ces fichiers.

## Consequences

### Positive

- Tous les postes et les agents utilisent la même version de chaque outil.
- Une version change dans une pull request, avec son empreinte.

### Negative

- Rien ne signale qu'un outil a vieilli.
- La version de `trufflehog` est écrite à deux endroits.
- La version de mise en CI, dans `.github/actions/mise/action.yml`, se change à la main.
- Trunk et Vale passent encore en CI par leurs actions, pas par mise.

### Neutral

- Une nouvelle plateforme demande de relancer `mise lock`. Linux et macOS, Intel et ARM,
  sont couverts.

## Alternatives Considered

### `script`, whatever the number of tools

No manager to install, pin or learn, and the whole mechanism is readable
in the repository. Each tool adds a download URL and one checksum per
platform, written by hand, and nothing documented moves the checksum with
the version. It is the recommendation for one tool, and it wears out past
a few.

### `mise`

One lockfile with versions and checksums, an install that can refuse what
the lockfile does not hold, and Renovate updates both files. It costs a
manager to pin, a lockfile that only holds a checksum where the backend
gives one, and Renovate instead of ADR-0018's recommended updater. On a
self-hosted Renovate, updating `mise.lock` must also be allowed as an
unsafe execution.

### `aqua`

Tools come from a registry of declarative YAML definitions, with no shell
script to write, and checksums are committed in `aqua-checksums.json`.
Verification is off until `checksum.enabled: true`, and a missing checksum
is trusted on first download. The documented Renovate preset covers
versions, so the checksum file needs its own step.

### asdf

The widest plugin catalogue. A plugin is a Git repository of scripts that
download and install the tool, and asdf's documentation asks no checksum
of them. mise's own documentation describes them as shell scripts that run
with your permissions. That is the install-time code ADR-0020 refuses with
`install_scripts: ignored`, and nothing in it is pinned as ADR-0011 rule 3
asks. Rejected.

### `none` while a tool is named

Nothing to maintain. Each place installs the tool its own way, which is
the situation this ADR was written to end. `none` stays a value for a
repository where no accepted ADR names such a tool.

### A revision of ADR-0011 or ADR-0015

ADR-0011 is about the runner and ADR-0015 about one tool. The convention
covers the workstation and the agent session too, and every tool. A
revision would also have asked every repository to rule again on a
convention it had already ruled on.

## References

- Original to ontrack-engineering.
- [ADR-0001](ADR-0001-record-architecture-decisions.md): how ontrack-engineering ADRs are ruled on.
- [ADR-0011](ADR-0011-forge-and-ci.md): the pinning rule for actions and images.
- [ADR-0015](ADR-0015-secrets.md) and [ADR-0019](ADR-0019-vulnerabilities.md): the tools they name.
- [ADR-0018](ADR-0018-dependencies.md): updates.
- [ADR-0020](ADR-0020-adding-dependencies.md): how a dependency comes in, and install-time code.
- mise: [`mise.lock`](https://mise.jdx.dev/dev-tools/mise-lock.html), [installing mise](https://mise.jdx.dev/installing-mise.html), [`jdx/mise-action`](https://github.com/jdx/mise-action), [asdf backend](https://mise.jdx.dev/dev-tools/backends/asdf.html).
- aqua: [checksum verification](https://aquaproj.github.io/docs/reference/security/checksum/), [aqua-installer](https://aquaproj.github.io/docs/products/aqua-installer/), [aqua-renovate-config](https://aquaproj.github.io/docs/products/aqua-renovate-config).
- asdf: [creating a plugin](https://asdf-vm.com/plugins/create.html).
- Dependabot: [supported ecosystems](https://docs.github.com/en/code-security/dependabot/ecosystems-supported-by-dependabot/supported-ecosystems-and-repositories).
- Renovate: [`mise` manager](https://docs.renovatebot.com/modules/manager/mise/), [regex manager](https://docs.renovatebot.com/modules/manager/regex/).
- Read on 2026-11-15.

**The key.**

| Key | What it holds | Allowed values |
| --- | --- | --- |
| `tools.manager` | how tools outside the package manager are installed and pinned | `mise`, `aqua`, `script`, `none` |

**An empty key is not a value.** The value is written in this file and
nowhere else; whoever needs it links here. See ADR-0001 for the check
command.
