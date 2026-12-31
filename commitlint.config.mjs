// ADR-0006. Les portées autorisées ne vivent que dans l'ADR : on les y lit.
import { readFileSync } from "node:fs";

const adr = readFileSync(
  new URL("docs/adr/ontrack-engineering/ADR-0006-commits.md", import.meta.url),
  "utf8",
);
const portees = adr
  .match(/^ +scopes: \[(.*)\]$/m)[1]
  .split(",")
  .map((portee) => portee.trim());

export default {
  extends: ["@commitlint/config-conventional"],
  rules: {
    "scope-enum": [2, "always", portees],
    // Dependabot recopie des liens plus longs que 100 caractères.
    "body-max-line-length": [0],
    "footer-max-line-length": [0],
  },
};
