---
adr: ADR-0017
slug: agent-tooling
title: Agent tooling
summary: >-
  Pin every agent skill and plugin to a commit, from a marketplace in the
  repository. Recommended: Claude Code as the agent host.
status: accepted
revision: 4
date: 2026-12-31
authors: [Tristan Rivoallan]
supersedes: []
check: npx --no-install ontrack-engineering-check ADR-0017
traits:
  agent:
    hosts: [claude-code]
---

# Agent tooling

## Status

Accepted

## Context

Once this repository rules an ADR, an agent knows *what* was decided, not
*how* to carry it out. ADR-0006 says `commitlint`; nothing says how to set
it up. Skills package that know-how: instructions, sometimes scripts, that
an agent loads when the task calls for them. Several ontrack-engineering ADRs name
the skills that fit them in a `Suggested skills` line in their References.

Skills are also a way in for content nobody reviewed. A skill fetched from
the network on each run can change between two sessions. A skill committed
to the repository can pre-approve tools through its `allowed-tools` field.
What reaches the repository, from where, and pinned how, is the question.

ontrack-engineering targets **Claude Code** first, and covers **opencode** and
**GitHub Copilot CLI** too: one repository can be worked on with several,
by different contributors.
While this key is empty, an agent does not know which hosts' project
settings the repository expects. It installs skills however the last guide
it read suggested. All three read `AGENTS.md`, where ontrack writes
the rules this repository accepted; opencode does not read `CLAUDE.md`.

## Decision

**Ce que ce dépôt décide.**

| Clé | Valeur | Constat |
| --- | --- | --- |
| `agent.hosts` | `[claude-code]` | observé : les commandes `opsx` et les compétences OpenSpec visent Claude Code ; `.claude/settings.json` arrive avec cette décision |

La recommandation est adoptée telle quelle.

**Règles.**

1. `.claude/settings.json` interdit `gh pr review` : un agent n'approuve rien. La fusion
   reste possible sur demande, voir [ADR-0001 locale](../local/ADR-0001-fusion-sur-demande.md).
2. Le dépôt n'active aucun module aujourd'hui. Le premier passera par un catalogue du
   dépôt, `marketplace/.claude-plugin/marketplace.json`, figé à un commit.
3. Aucun module tiers n'est activé directement, et aucune compétence ne passe par `npx -y`.
4. Les compétences OpenSpec sont régénérées par `openspec update`, à la version de
   `package.json`, jamais retouchées à la main.

## Consequences

### Positive

- Les réglages voyagent avec le dépôt : chaque session d'agent part des mêmes interdits.

### Negative

- L'interdit porte sur la commande `gh pr review`, pas sur l'API de GitHub : les consignes
  d'`AGENTS.md` couvrent le reste.

### Neutral

- `AGENTS.md` remplace `CLAUDE.md` depuis le 2026-12-31, à la demande du mainteneur. Claude
  Code le lit seul si aucun `CLAUDE.md` n'existe dans le dépôt ou au-dessus.
- `AGENTS.md` cite des compétences (`/qa`, `/ship`…) que le dépôt ne fournit pas : elles
  viennent du poste de chacun.
- `skills-lock.json` liste des compétences tierces installées sur le poste, avec leur
  empreinte mais sans commit. Il précède cette décision : les compétences encore utiles
  passeront par le catalogue, les autres en sortiront.
- `.gitignore` écarte `.claude/skills/`, sauf les compétences OpenSpec déjà suivies par git.

## Alternatives Considered

### The repository's own marketplace, vendoring as a last resort

Recommended, for the reasons above.

### Upstream marketplaces, pinned by `ref`

Less to maintain: declare each upstream marketplace with a commit SHA as
its `ref`. But an upstream entry that points at another repository without a
`sha` still follows that repository's head. The consuming repository cannot
fix someone else's marketplace file.

### One ADR per agent host

Keeps each host's rules apart, but `AGENTS.md` and `.claude/skills/` are
shared by both, and ADR-0022 would have to read one ADR per host to find
the deny.

### Vendor every skill

Everything under review and available offline, but each update is a manual
copy, and the repository carries the content of every skill it uses.

### A trait per ADR listing its skills

Puts the skill next to the decision, but copies what
`.claude/settings.json` already holds, and couples every ADR's ruling to
plugin names that change.

### No policy

Each contributor installs what they like. Nothing to maintain, and no two
sessions are guaranteed the same tools.

## References

- Suggested skills: `plugin-structure` and `skill-development` from `plugin-dev@claude-plugins-official`; `check` from `skill-quality@melodic-software`, before vendoring a skill.
- Original
  to ontrack-engineering.
- [ADR-0001](ADR-0001-record-architecture-decisions.md): how ontrack-engineering ADRs are ruled on, and why `Suggested skills` lines change no `revision`.
- [ADR-0016](ADR-0016-changes.md): skills listed by an OpenSpec schema.
- Claude Code documentation: [plugins for a team](https://code.claude.com/docs/en/plugins/org.md), [marketplace reference](https://code.claude.com/docs/en/plugins/marketplace-reference.md) and [skills](https://code.claude.com/docs/en/skills.md), read on 2026-11-14.
- opencode documentation: [config](https://opencode.ai/docs/config/), [plugins](https://opencode.ai/docs/plugins/), [skills](https://opencode.ai/docs/skills/) and [instructions](https://opencode.ai/docs/instructions/), read on 2026-11-15.
- GitHub Copilot CLI documentation: [plugins](https://docs.github.com/en/copilot/concepts/agents/copilot-cli/about-cli-plugins), [plugin reference](https://docs.github.com/en/copilot/reference/copilot-cli-reference/cli-plugin-reference) and [configuration directory](https://docs.github.com/en/copilot/reference/copilot-cli-reference/cli-config-dir-reference), read on 2026-11-15, and tests with Copilot CLI 1.0.112 the same day.

**The key.**

| Key | What it holds | Allowed values |
| --- | --- | --- |
| `agent.hosts` | the agents whose project settings this repository uses | a list of `claude-code`, `opencode`, `copilot`; `[]` for none |

**What the check does not see.** It refuses an empty key, a value that is
not a list, and an unknown host. It reads neither the settings files nor the
marketplace file: an entry with no `sha` or no exact version passes it, and
review catches it.

**An empty key is not a value**: this one is required. The value is
written in this file and nowhere else; whoever needs it links here. See
ADR-0001 for the check command.

**Revisions.** What changed in the convention at each revision, and what
a repository that already ruled must rule on again.

- Revision 2: `agent.host` (one value) became `agent.hosts`, a list of `claude-code` and `opencode`, with rules for `opencode`. Rule again: write your former value as a one-item list (`agent.hosts: [claude-code]`), or `agent.hosts: []` for `none`; add `opencode` if contributors use it.
- Revision 3: `copilot` (GitHub Copilot CLI) joins `agent.hosts`, with its rules. Nothing to rule on again unless contributors use Copilot CLI: then add `copilot`, and the `PreToolUse` hooks ADR-0022 shows.
- Revision 4: rule 6 for skills a pinned tool generates, written for OpenSpec 2.x. One copy sits in `.agents/skills/`, linked from `.claude/skills/`, in project scope. Nothing to rule on again: run `openspec update` once the OpenSpec pin reaches 2.x.
