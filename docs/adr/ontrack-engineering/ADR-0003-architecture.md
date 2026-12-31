---
adr: ADR-0003
slug: architecture
title: Software architecture
summary: >-
  Rule the software architecture pattern. Recommended: hexagonal, so an
  agent changes and tests the domain without a running environment.
status: proposed
revision: 1
date:
authors: []
supersedes: []
traits:
  architecture:
    pattern:
---

# Software architecture

## Status

Proposed

## Context

While this key is empty, an agent adding a module to this repository invents
a structure. It invents a different one each time, because it infers from
whichever file it has open. Once the value is written, it knows
where code goes and what may depend on what.

The convention comes early because it is expensive to undo. A directory
layout and dependency boundaries change one module at a time, long after
anyone stopped thinking about them.

Where the architecture is *documented* is a separate convention, proposed by
[ADR-0010](ADR-0010-architecture-documentation.md).

## Decision

**What ontrack-engineering recommends, and why.**

| Key | Recommended value | Reason |
| --- | --- | --- |
| `architecture.pattern` | `hexagonal` | **it suits agentic work**: the domain depends on no I/O. An agent writes and tests it without a running environment, and changes an adapter without touching the domain |

The reason deserves unpacking, because it is not the usual one. A hexagonal
pattern bounds what an agent has to hold in mind to change a rule. That is
the domain alone: no database, no network, no framework. It also makes a
change checkable without standing up an environment. An agent then knows
whether it broke something, instead of assuming it did not.

**This recommendation does not bind your repository.** It holds for an
application service of moderate size. Under about 500 lines, or for a
repository that is not a service, `monolithic` is often the honest value. If
the convention has no object here, rule `rejected`.

Everything below disappears when you rule, from this sentence up to the
Consequences heading, which stays. To rule, follow the steps in
[ADR-0001](ADR-0001-record-architecture-decisions.md).

## Consequences

### Positive

- An agent knows where new code goes and which way dependencies point.
- Domain rules are tested without a database, a network or a framework.

### Negative

- Ports and adapters add indirection that a small repository does not need.
- Every external dependency needs an adapter, which is more files to write
  up front.

### Neutral

- The pattern names the structure. The directory layout, package names and
  dependency rules are still decided in this repository. This ADR's body or
  the architecture document describes them.

## Alternatives Considered

### `hexagonal`

Ports and adapters: the domain depends on no I/O.

### `layered`

Classic layers, each knowing only the next one down.

### `microservices`

Services deployed separately.

### `monolithic`

One deployable, without strong internal boundaries.

### `event-driven`

Components communicate through events.

### `soa`

Shared services, coupled through contracts.

## References

- Suggested skills: `architecture` and `system-design` from `engineering@knowledge-work-plugins`.
- [ADR-0001](ADR-0001-record-architecture-decisions.md): how ontrack-engineering ADRs are ruled on.

**The key.**

| Key | What it holds | Allowed values |
| --- | --- | --- |
| `architecture.pattern` | the pattern that structures this repository's code | `event-driven`, `hexagonal`, `layered`, `microservices`, `monolithic`, `soa` |

**One key, on purpose.** ontrack-engineering does not carry your directory layout,
package names or dependency rules: they are decided in your repository and
written in this ADR's body. The trait carries only what an agent must read
without interpreting.

**An empty key is not a value**: this one is required. The value is
written in this file and nowhere else; whoever needs it links here. See
ADR-0001 for the check command.
