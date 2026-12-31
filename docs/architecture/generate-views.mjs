// Recopie les vues du modèle LikeC4 dans les pages arc42, entre deux repères :
//   <!-- vue:NOM --> … <!-- /vue -->
// Lancé par `mise run architecture`.
import { execFileSync } from "node:child_process";
import {
  mkdtempSync,
  readdirSync,
  readFileSync,
  rmSync,
  writeFileSync,
} from "node:fs";
import { tmpdir } from "node:os";
import { join } from "node:path";

const root = import.meta.dirname;
const pages = join(root, "arc42");
const output = mkdtempSync(join(tmpdir(), "likec4-"));

try {
  execFileSync(
    "npx",
    [
      "--no-install",
      "likec4",
      "gen",
      "mermaid",
      "-o",
      output,
      join(root, "model"),
    ],
    { stdio: ["ignore", "ignore", "inherit"] },
  );

  for (const name of readdirSync(pages)) {
    const path = join(pages, name);
    const before = readFileSync(path, "utf8");
    const after = before.replace(
      /<!-- vue:([\w-]+) -->[\s\S]*?<!-- \/vue -->/g,
      (_, view) => {
        // Le titre ferait doublon avec celui de la section. Les couleurs figées
        // empêcheraient le thème sombre de GitHub de s'appliquer, et GitHub n'a pas
        // les icônes.
        const diagram = readFileSync(join(output, `${view}.mmd`), "utf8")
          .replace(/^---\n[\s\S]*?\n---\n/, "")
          .replace(/icon: "[^"]*", /g, "")
          .replace(/^ *(classDef|class|linkStyle) .*\n?/gm, "")
          .trim();

        return `<!-- vue:${view} -->\n\n\`\`\`mermaid\n${diagram}\n\`\`\`\n\n<!-- /vue -->`;
      },
    );

    if (after !== before) {
      writeFileSync(path, after);
      console.log(`mis à jour : ${name}`);
    }
  }
} finally {
  rmSync(output, { recursive: true, force: true });
}
