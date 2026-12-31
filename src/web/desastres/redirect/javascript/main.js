Desastres.register("redirect", function (scene) {
  console.log("[desastres/redirect] Loaded");

  // Get url parameters
  let allParams = new URLSearchParams(window.location.search);
  let params = Object.fromEntries(allParams.entries());

  // check if param "noredirect" is present
  if (params.hasOwnProperty("noredirect")) {
    console.log(
      "[desastres/redirect] noredirect parameter detected, aborting redirect",
    );
  } else {
    // Redirect to option.url after option.delay seconds
    {
      // Vérifier que les options sont présentes
      if (!scene.options.url) {
        console.error(
          "[desastres/redirect] ERROR: Options not found in window.DesastreOptions.redirect",
        );
        console.log(
          "[desastres/redirect] Available options:",
          window.DesastreOptions,
        );
        return;
      }

      const url = scene.options.url;
      const delay = parseInt(scene.options.seconds);
      console.log(
        "[desastres/redirect] Redirecting to",
        url,
        "in",
        delay,
        "seconds",
      );
      scene.after(delay * 1000, function () {
        console.log("[desastres/redirect] Redirecting now to:", url);
        window.location.href = url;
      });
    }
  }
});
