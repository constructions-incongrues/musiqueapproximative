// Site de documentation (ADR-0008). `npm run docs:dev` pour l'écrire, `npm run docs:build`
// pour le construire.
import { readFileSync, readdirSync } from "node:fs";
import { fileURLToPath } from "node:url";
import starlight from "@astrojs/starlight";
import { defineConfig, passthroughImageService } from "astro/config";
import starlightLinksValidator from "starlight-links-validator";

const base = "/musiqueapproximative";
const pages = fileURLToPath(new URL("./src/content/docs/", import.meta.url));

// Le nom affiché de chaque dossier. Un dossier absent d'ici garde son nom de fichier : il
// entre quand même dans la navigation, aucune page ne peut en être oubliée.
const noms = {
  tutoriels: "Tutoriels",
  guides: "Guides",
  "guides/developper": "Développer",
  "guides/desastres": "Désastres",
  "guides/exploiter": "Exploiter",
  "guides/contribuer": "Contribuer",
  reference: "Référence",
  "reference/desastres": "Désastres",
  "reference/morceaux-alteres": "Morceaux altérés",
  explications: "Explications",
  "explications/desastres": "Désastres",
  "explications/exploitation": "Exploitation",
  "explications/encodage": "Encodage",
  "explications/php-8": "PHP 8",
};
const ordre = Object.keys(noms);
const rang = (dossier) =>
  ordre.includes(dossier) ? ordre.indexOf(dossier) : ordre.length;

function sousDossiers(parent) {
  return readdirSync(pages + parent, { withFileTypes: true })
    .filter((entree) => entree.isDirectory())
    .map((entree) => (parent ? `${parent}/${entree.name}` : entree.name))
    .sort((a, b) => rang(a) - rang(b) || a.localeCompare(b));
}

function groupe(dossier) {
  const enfants = sousDossiers(dossier);
  return {
    label: noms[dossier] ?? dossier.split("/").pop(),
    collapsed: dossier.includes("/"),
    items:
      enfants.length > 0
        ? [...feuilles(dossier), ...enfants.map(groupe)]
        : [{ autogenerate: { directory: dossier } }],
  };
}

// Les pages posées à côté de sous-dossiers : `autogenerate` prendrait aussi ces derniers,
// sans leur nom affiché. Même tri que lui : la ligne `order` de l'en-tête, puis le nom.
function feuilles(dossier) {
  const rangPage = (nom) =>
    Number(
      /^---\n[\s\S]*?\n {2}order: (\d+)\n[\s\S]*?---/.exec(
        readFileSync(`${pages}${dossier}/${nom}`, "utf8"),
      )?.[1] ?? Infinity,
    );
  return readdirSync(pages + dossier)
    .filter((nom) => /^[^_].*\.mdx?$/.test(nom))
    .sort((a, b) =>
      rangPage(a) === rangPage(b)
        ? a.localeCompare(b)
        : rangPage(a) - rangPage(b),
    )
    .map((nom) => ({ slug: `${dossier}/${nom.replace(/\.mdx?$/, "")}` }));
}

// Les adresses du site Antora, en service jusqu'au 2026-12-31.
const anciennes = {
  index: "",
  "guide-demarrage": "tutoriels/demarrer",
  architecture: "reference/architecture",
  "developpement/environnement": "guides/developper/installer-l-environnement",
  "developpement/commandes": "reference/commandes",
  "developpement/tests": "guides/developper/lancer-les-tests",
  "developpement/compatibilite-php-8": "explications/php-8/verdict",
  docker: "reference/environnement-local",
  deploiement: "guides/exploiter/mettre-en-ligne",
  "fichiers-de-configuration": "reference/fichiers-de-configuration",
  "migration-utf8mb4": "guides/exploiter/migrer-en-utf8mb4",
  "reconstruction-index-recherche":
    "guides/exploiter/reconstruire-l-index-de-recherche",
  "api-subsonic": "reference/api-subsonic",
  "morceaux-alteres": "reference/morceaux-alteres/releve",
  "cicd/github-actions": "reference/github-actions",
  "cicd/release-please": "guides/contribuer/publier-une-version",
  inscription: "guides/contribuer/rejoindre-le-conventicule",
  desastres: "explications/desastres/fonctionnement",
  "desastres-releve": "guides/desastres/lire-le-releve",
  "dependances-tierces": "reference/dependances-tierces",
  contribution: "guides/contribuer/proposer-une-modification",
  README: "guides/contribuer/ecrire-la-documentation",
};

export default defineConfig({
  site: "https://constructions-incongrues.github.io",
  base,
  trailingSlash: "always",
  image: { service: passthroughImageService() },
  redirects: Object.fromEntries(
    Object.entries(anciennes).map(([ancienne, page]) => [
      `/main/${ancienne}.html`,
      `${base}/${page ? `${page}/` : ""}`,
    ]),
  ),
  integrations: [
    starlight({
      title: "Musique Approximative",
      locales: { root: { label: "Français", lang: "fr" } },
      social: [
        {
          icon: "github",
          label: "GitHub",
          href: "https://github.com/constructions-incongrues/musiqueapproximative",
        },
      ],
      editLink: {
        baseUrl:
          "https://github.com/constructions-incongrues/musiqueapproximative/edit/main/docs/",
      },
      sidebar: sousDossiers("").map(groupe),
      plugins: [starlightLinksValidator({ errorOnLocalLinks: false })],
    }),
  ],
});
