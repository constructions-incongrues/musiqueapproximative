Desastres.register("mangelettres", function (scene) {
  scene.whenDurationKnown(function (audioDuration) {
    console.log("[desastres/mangelettres] Loaded");

    // Vérifier que les options sont présentes
    if (!scene.options.target) {
      console.error(
        "[desastres/mangelettres] ERROR: Options not found in window.DesastreOptions.mangelettres",
      );
      console.log(
        "[desastres/mangelettres] Available options:",
        window.DesastreOptions,
      );
      return;
    }

    gsap.registerPlugin(SplitText);
    let split = SplitText.create(scene.options.selector || "section.content", {
      type: "chars",
      mask: "chars",
      autoSplit: true,
      charsClass: "char++",
    });

    scene.onStop(() => split.revert());

    // Animer la disparition progressive
    const target = scene.options.target;
    const rate = scene.options.rate || 1.0;
    const caseSensitive = scene.options.case === "sensitive";

    console.log(
      "[desastres/mangelettres] Analyzing",
      split.chars.length,
      "characters",
    );

    // Identifier les lettres à faire disparaître
    const charsToRemove = split.chars.filter((charEl) => {
      const char = charEl.textContent;
      const charToCompare = caseSensitive ? char : char.toLowerCase();
      const isInTarget = target.includes(charToCompare);

      // Si la lettre est dans target, on la marque pour disparition avec une probabilité de "rate"
      if (isInTarget) {
        return Math.random() < rate;
      }
      return false;
    });

    const duration = scene.options.duration || audioDuration.toFixed(0);
    const stagger = scene.options.stagger || 0.02;
    const speed = scene.options.speed || 1;

    console.log(
      "[desastres/mangelettres] Will remove",
      charsToRemove.length,
      "characters in",
      audioDuration,
      "seconds",
    );

    const tween = gsap.to(charsToRemove, {
      opacity: 0,
      duration: duration / speed,
      stagger: stagger,
      ease: "power2.in",
      onComplete: () => {
        console.log("[desastres/mangelettres] Disappearance complete");
      },
    });
    scene.onStop(() => tween.kill());
  });

  console.log(
    "[desastres/mangelettres] SplitText initialized with progressive disappearance",
  );
});
