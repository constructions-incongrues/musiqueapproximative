/**
 * Désastre Splitouine
 *
 * Anime le texte de la page avec GSAP SplitText en synchronisation avec l'audio.
 * Le texte est découpé en caractères, mots ou lignes puis animé avec des effets
 * personnalisables (rotation, opacité, déplacement, etc.).
 *
 * Dépendances :
 * - GSAP 3.x (/frontend/assets/javascripts/gsap/gsap-3.13.0.min.js)
 * - SplitText plugin (/frontend/assets/javascripts/gsap/SplitText-3.13.0.min.js)
 *
 * Configuration via les options de la recette (`scene.options`) :
 * {
 *   split: {
 *     selector: string,           // Sélecteur CSS des éléments à animer
 *     configuration: object        // Options SplitText (type, mask, wordDelimiter, etc.)
 *   },
 *   tween: {
 *     type: string,                // Type d'éléments à animer : 'chars', 'words', 'lines'
 *     configuration: object        // Options GSAP (opacity, rotation, ease, stagger, etc.)
 *   }
 * }
 */

Desastres.register("splitouine", function (scene) {
  // Attendre que l'élément audio soit prêt pour synchroniser l'animation
  scene.whenDurationKnown(function (audioDuration) {
    console.log("[desastres/splitouine] Loaded");

    // Vérifier que les options sont présentes
    if (!scene.options.split) {
      console.error(
        "[desastres/splitouine] ERROR: Options not found in window.DesastreOptions.splitouine",
      );
      console.log(
        "[desastres/splitouine] Available options:",
        window.DesastreOptions,
      );
      return;
    }

    // Enregistrer le plugin SplitText de GSAP
    gsap.registerPlugin(SplitText);

    // Découper le texte selon la configuration
    // Crée des éléments <div> pour chaque caractère/mot/ligne
    let split = SplitText.create(
      scene.options.split.selector,
      scene.options.split.configuration,
    );
    scene.onStop(() => split.revert());
    console.log("[desastres/splitouine] Text split complete:", {
      chars: split.chars?.length || 0,
      words: split.words?.length || 0,
      lines: split.lines?.length || 0,
    });

    // Si aucune durée n'est spécifiée, synchroniser avec la durée de l'audio
    if (!scene.options.tween.configuration.duration) {
      scene.options.tween.configuration.duration = audioDuration;
      console.log(
        "[desastres/splitouine] Auto-matched duration to audio:",
        audioDuration + "s",
      );
    }

    // Créer l'animation GSAP depuis l'état initial vers l'état final
    // Le type (chars/words/lines) détermine quels éléments sont animés
    let tween = gsap.from(
      split[scene.options.tween.type],
      scene.options.tween.configuration,
    );
    scene.onStop(() => tween.kill());
    console.log(
      "[desastres/splitouine] Animation started on:",
      scene.options.tween.type,
    );
  });
});
