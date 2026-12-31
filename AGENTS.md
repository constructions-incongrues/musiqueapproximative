<!-- ontrack:begin -->
## Project instructions (ontrack)

When asked to review, rule on or supersede an ADR, run `npx -p @trivoallan/ontrack ontrack review [adr]` and follow its output. When asked to record a new decision, run `npx -p @trivoallan/ontrack ontrack decide` and follow its output. Before pushing, run `npx -p @trivoallan/ontrack ontrack check` and fix what it reports.

### Record architecture decisions (ontrack-engineering/ADR-0001-record-architecture-decisions)

```yaml
record-architecture-decisions:
  format: nygard
```

### Software architecture (ontrack-engineering/ADR-0003-architecture)

```yaml
architecture:
  pattern: layered
```

### Languages (ontrack-engineering/ADR-0004-languages)

```yaml
languages:
  main:
    name: PHP
```

### Tests (ontrack-engineering/ADR-0007-tests)

```yaml
tests:
  coverage_target: 90
```

### Documentation (ontrack-engineering/ADR-0008-documentation)

```yaml
docs:
  tool: starlight
  root: docs/
  audience: public
  channels: [main]
```

### Architecture documentation (ontrack-engineering/ADR-0010-architecture-documentation)

```yaml
architecture:
  document: arc42
  model: likec4
  diagrams: mermaid
```

### Secrets (ontrack-engineering/ADR-0015-secrets)

```yaml
secrets:
  storage: keychain
  guard: trufflehog
```

- Never write a secret's value into a file or a commit; read it through the mechanism `secrets.storage` names.
- When a secret has been pushed, do not rewrite history to remove it, no `git filter-repo`, no rebase, no force-push: say it must be revoked at its provider and a new one issued, and leave the history as it is.

### Changes (ontrack-engineering/ADR-0016-changes)

```yaml
changes:
  framework: openspec
  schema: spec-driven-with-adr
```

### Dependencies (ontrack-engineering/ADR-0018-dependencies)

```yaml
dependencies:
  updater: dependabot
  automerge: patch
```

### Adding a dependency (ontrack-engineering/ADR-0020-adding-dependencies)

```yaml
admission:
  approver: person
  install_scripts: ignored
  first_party: none
```

- Take a package's name from its documentation or repository, never from memory, and check that the registry page points back to that repository; in Python, install the distribution name, never the import name.
- Add a version at least three days old, unless its provenance attestation names a repository listed in `admission.first_party`, and declare each addition in the pull request that brings it: name, version, source, why it is needed, and why the standard library or a few lines do not cover it.
- When `admission.approver` is `person`, ask before running any install command, not after; when `admission.install_scripts` is `ignored`, never enable a package's install scripts without naming the exception for approval.

### License (ontrack-engineering/ADR-0023-license)

```yaml
license:
  spdx: AGPL-3.0-or-later
```

### Tools outside the package manager (ontrack-engineering/ADR-0025-tools)

```yaml
tools:
  manager: mise
```

### Task runner (ontrack-engineering/ADR-0031-task-runner)

```yaml
tasks:
  runner: mise
```

- Run a repository's commands through the `tasks.runner` tasks `setup`, `test`, `lint` and `build`, and run `check` before pushing. Call a tool directly only where no task covers it.
- A new command that people, the CI or an agent run more than once becomes a task that calls the package script or the tool. A workflow step calls that task and never copies its command.

### Not yet decided

- Localization (ontrack-engineering/ADR-0002-localization)
- Validation (ontrack-engineering/ADR-0005-validation)
- Commits (ontrack-engineering/ADR-0006-commits)
- Branching (ontrack-engineering/ADR-0009-branching)
- Forge and continuous integration (ontrack-engineering/ADR-0011-forge-and-ci)
- Delivery (ontrack-engineering/ADR-0012-delivery)
- Frontend (ontrack-engineering/ADR-0013-frontend)
- Work tracking (ontrack-engineering/ADR-0014-work-tracking)
- Agent tooling (ontrack-engineering/ADR-0017-agent-tooling)
- Vulnerabilities (ontrack-engineering/ADR-0019-vulnerabilities)
- Build provenance (ontrack-engineering/ADR-0021-build-provenance)
- Review and merge (ontrack-engineering/ADR-0022-review-and-merge)
- Code scanning (ontrack-engineering/ADR-0024-code-scanning)
- Agent identity (ontrack-engineering/ADR-0026-agent-identity)
- Infrastructure (ontrack-engineering/ADR-0027-infrastructure)
- Writing (ontrack-engineering/ADR-0028-writing)
- Reading load (ontrack-engineering/ADR-0029-reading-load)
- Pipeline optimization (ontrack-engineering/ADR-0030-pipeline-optimization)

<!-- ontrack:end -->
