---
adr: ADR-0005
slug: validation
title: Validation
summary: >-
  Validate every input at the boundary against a schema. Recommended:
  pydantic or zod at run time, and JSON Schema for data files.
status: accepted
revision: 1
date: 2026-12-31
authors: [Tristan Rivoallan]
supersedes: []
traits:
  validation:
    boundary: symfony-validators
    data_files: json-schema
---

# Validation

## Status

Accepted

## Context

Take an agent writing an entry point: an HTTP route, a command, a
configuration reader. While these keys are empty, it does not know **what to
describe the shape of incoming data with**. It writes a hand-made check, different at
every boundary, or none at all, and lets a missing field become a default
nobody wanted.

**A boundary is any point where data enters without the running code
having produced it**: request body, configuration file, queue message,
environment variable, command-line argument. Two less obvious cases count
too. **A row read from a database**, which an older version of the code may
have written. And **a semi-structured column** (`jsonb`, a blob), even
inside an otherwise validated row.

**Why declare rather than check by hand.** Three reasons, in the order they
bite:

1. **A hand-written check is opt-in, and its coverage decays on its own.**
   Adding a field adds an unvalidated field, silently. The argument holds
   fully for `boundary`, where the model *is* the type. It holds only half
   for `data_files`. Adding a key to a file without adding it to the schema
   is still possible. But the omission **shows**, because the schema sits
   next to the file.
2. **A schema can be read without running anything.** A check buried in a
   function only says what it accepts to someone who reads and runs it.
3. **A schema is a machine-readable contract.** An agent that must produce
   conforming data reads the schema. Without one it guesses from an example.
   **An example never says what is required**, only what was present that
   day.

**Two moments, two guarantees, and neither replaces the other.** `boundary`
validates **when the program reads** the data: the only protection at run
time, including against a file edited later. `data_files` validates
**statically**, when the file is written. It is the only one that shows the
error in the editor of whoever makes it. It is the only one a reviewer can
exercise without running the program. A repository that holds data files needs both.

**Not concerned:** internal structures that your own code produces and
consumes. They crossed no boundary, and the language already checks them.

## Decision

**What ontrack-engineering fixes:** data is validated at every boundary. What is
yours to decide is the **mechanism**. Some repositories cannot use any of
the recommended mechanisms: a performance-critical path, a zero-dependency
constraint. Such a repository names another and says why. It departs from
the means, never from the requirement.

**Ce que ce dépôt décide.**

| Clé | Valeur | Constat |
| --- | --- | --- |
| `validation.boundary` | `symfony-validators` | en place dans l'admin (`src/lib/form/`) ; absent des adresses publiques, dont les actions lisent `getParameter()` directement |
| `validation.data_files` | `json-schema` | trois schémas décrivent les désastres (`src/apps/frontend/config/desastres/schemas/`) ; la suite de tests les vérifie en CI (`DesastreSchemasTest.php`) |

**Écart avec la recommandation :** elle nomme pydantic et zod, qui ne visent pas PHP. Les
classes `sfValidator*` sont livrées avec Symfony 1.5 : rien à installer. Elles n'exportent
pas de schéma ; `src/web/openapi.yaml` décrit ce que le site répond.

**Règles.**

1. Un paramètre nouveau, ou une action publique que l'on modifie, passe par un validateur.
2. Un fichier de données nouveau, écrit à la main, vient avec son schéma.

## Consequences

### Positive

- Un seul outil pour l'admin et le site public, déjà connu du dépôt.

### Negative

- Les adresses publiques existantes restent à reprendre : `c`, `q`, `format`, `random`,
  `current`, `md5sum`, `contributor`, `embed`, `url`.
- Le vérificateur de schémas est écrit à la main (`src/test/lib/`) : un mot-clé nouveau dans un
  schéma demande de l'y ajouter.

### Neutral

- Les requêtes Doctrine lient déjà leurs paramètres : la validation s'y ajoute, elle ne
  les remplace pas.

## Alternatives Considered

### A declared schema, validated automatically

The shape is written once, and validation follows from it. Recommended.

### A hand-written check at each boundary

No new dependency, and coverage that depends on everyone's discipline,
boundary by boundary, field by field.

### Nothing

Trust what comes in. Tenable only for a repository with no boundary; rule
`rejected` then, not an empty key.

## References

- [ADR-0001](ADR-0001-record-architecture-decisions.md): how ontrack-engineering ADRs are ruled on.
- [ADR-0004](ADR-0004-languages.md): the main language, which picks the `boundary` library.

**The keys.**

| Key | What it holds | Allowed values |
| --- | --- | --- |
| `validation.boundary` | what describes and validates data **when the program reads it** | a library name such as `pydantic` or `zod`, or `none` (see below) |
| `validation.data_files` | what validates a data file **statically**, without running the program that reads it | `json-schema`, another named mechanism, or `none` |

**`boundary: none` exists, and does not mean "we do not validate".** It
means this repository **reads no data at run time**. It holds files, and
nothing runs to consume them. A configuration, schema or text repository is
one, and it still needs `data_files`. A repository that runs code and
chooses not to validate does not write `none`: it is not compliant, and
review has to say so.

**The schema must be attached to the file, or it guards nothing.** Attach
it with `$schema` in the file when the encoding allows it, or else through
the naming convention of the tool you use.

**The model lives next to the boundary it guards**, not in a shared types
module: the entry point decides what it accepts.

**Neither key is checked against a list.** Validation libraries are not a
closed set, and freezing one would refuse the departure this file allows.
The schema checks that you gave a value, never that the value is right.

**`rejected` means this repository has no data boundary at all**, which is
rare but real. It is not the same as "we validate by hand": that is a value,
and it is written.

**Both keys are required**: an empty key is not a value. The value is
written in this file and nowhere else; whoever needs it links here. See
ADR-0001 for the check command.
