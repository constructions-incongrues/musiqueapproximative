Desastres.register("tts", function (scene) {
  console.log("[desastres/tts] Loaded");

  // Verifier que les options TTS sont presentes
  if (Object.keys(scene.options).length === 0) {
    console.error("[desastres/tts] ERROR: Options not found in scene.options");
    console.log("[desastres/tts] Available options:", window.DesastreOptions);
  } else {
    console.log("[desastres/tts] Options loaded:", scene.options);

    // Fonction pour construire le contexte de declenchement
    function buildContext() {
      const now = new Date();
      const context = {
        // Contexte temporel
        date: {
          day: now.getDate(),
          month: now.getMonth() + 1,
          year: now.getFullYear(),
          hour: now.getHours(),
          minute: now.getMinutes(),
          weekday: now.getDay() === 0 ? 7 : now.getDay(), // 1=lundi, 7=dimanche
          timestamp: now.getTime(),
        },
        // Parametres de requete (similaires a ceux utilises cote backend)
        query: {},
        // Options de la recette TTS
        options: scene.options || {},
        // Toutes les options des desastres actifs
        allDesastreOptions: window.DesastreOptions || {},
        // Informations de la page
        page: {
          url: window.location.href,
          pathname: window.location.pathname,
          title: document.title,
        },
      };

      // Extraire les informations du morceau depuis le DOM
      // Chercher le titre du morceau (h2)
      const titleElement = document.querySelector("h2");
      if (titleElement) {
        context.query.title = titleElement.textContent.trim();
      }

      // Chercher l'artiste (h1)
      const artistElement = document.querySelector("h1");
      if (artistElement) {
        context.query.artist = artistElement.textContent.trim();
      }

      // Chercher le contributor (lien avec rel="author")
      const contributorElement = document.querySelector('a[rel="author"]');
      if (contributorElement) {
        context.query.contributor = contributorElement.textContent.trim();
      }

      // Ajouter les metadonnees audio si disponibles
      if (Number.isFinite(scene.audio.duration)) {
        context.audio = {
          duration: scene.audio.duration,
          currentTime: scene.audio.currentTime,
        };
      }

      return context;
    }

    // Fonction pour recuperer le texte a lire
    async function getText() {
      // Priorite 1 : Texte depuis une URL
      if (scene.options.url) {
        console.log(
          "[desastres/tts] Fetching text from URL:",
          scene.options.url,
        );
        try {
          // Construire le contexte complet
          const context = buildContext();
          console.log("[desastres/tts] Sending context to URL:", context);

          const response = await fetch(scene.options.url, {
            method: "POST",
            headers: {
              "Content-Type": "application/json",
            },
            body: JSON.stringify(context),
          });

          if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
          }
          const data = await response.json();

          if (Array.isArray(data) && data.length > 0) {
            const randomText = data[Math.floor(Math.random() * data.length)];
            console.log(
              "[desastres/tts] Text selected from URL (",
              data.length,
              "options):",
              randomText.substring(0, 100) +
                (randomText.length > 100 ? "..." : ""),
            );
            return randomText;
          } else {
            console.error(
              "[desastres/tts] ERROR: URL did not return a valid array of texts",
            );
          }
        } catch (error) {
          console.error(
            "[desastres/tts] ERROR: Failed to fetch text from URL:",
            error,
          );
        }
      }

      // Priorite 2 : Texte depuis une liste configuree
      if (
        scene.options.texts &&
        Array.isArray(scene.options.texts) &&
        scene.options.texts.length > 0
      ) {
        const texts = scene.options.texts;
        const randomText = texts[Math.floor(Math.random() * texts.length)];
        console.log(
          "[desastres/tts] Text selected from configured list (",
          texts.length,
          "options):",
          randomText.substring(0, 100) + (randomText.length > 100 ? "..." : ""),
        );
        return randomText;
      }

      // Priorite 3 : Texte depuis un selecteur CSS
      const selector = scene.options.selector || "div.descriptif p";
      console.log("[desastres/tts] Using CSS selector:", selector);

      const element = document.querySelector(selector);

      if (!element) {
        console.error(
          "[desastres/tts] ERROR: Element not found with selector:",
          selector,
        );
        return null;
      }

      const text = element.textContent.trim();
      console.log(
        "[desastres/tts] Text found from selector (length:",
        text.length + " chars):",
        text.substring(0, 100) + (text.length > 100 ? "..." : ""),
      );
      return text;
    }

    // Fonction helper pour obtenir une valeur depuis une config qui peut etre un nombre ou un tableau [min, max]
    function getValueOrRandom(configValue, defaultMin, defaultMax) {
      if (configValue === undefined) {
        // Pas de config : utiliser les valeurs par defaut
        return defaultMin + Math.random() * (defaultMax - defaultMin);
      } else if (Array.isArray(configValue) && configValue.length >= 2) {
        // Config est un tableau [min, max] : valeur aleatoire dans cette plage
        const min = configValue[0];
        const max = configValue[configValue.length - 1];
        return min + Math.random() * (max - min);
      } else if (typeof configValue === "number") {
        // Config est un nombre : utiliser cette valeur exacte
        return configValue;
      } else {
        // Config invalide : utiliser les valeurs par defaut
        console.warn(
          "[desastres/tts] WARNING: Invalid config value, using default random range",
        );
        return defaultMin + Math.random() * (defaultMax - defaultMin);
      }
    }

    // Fonction pour lancer la synthese vocale
    async function speakText() {
      const text = await getText();

      // Le visiteur a pu changer de page pendant la requete.
      if (scene.stopped) {
        return;
      }

      if (!text || text.length === 0) {
        console.warn("[desastres/tts] WARNING: No text to speak");
        return;
      }

      console.log("[desastres/tts] Preparing speech synthesis...");
      const utterance = new SpeechSynthesisUtterance(text);

      // Configuration optionnelle
      // Lang: utiliser la valeur configuree ou choisir aleatoirement parmi les langues francaises
      if (scene.options.lang !== undefined) {
        utterance.lang = scene.options.lang;
        console.log("[desastres/tts] Using configured lang:", utterance.lang);
      } else {
        const frenchLangs = ["fr-FR", "fr-CA", "fr-BE", "fr-CH"];
        utterance.lang =
          frenchLangs[Math.floor(Math.random() * frenchLangs.length)];
        console.log("[desastres/tts] Using random lang:", utterance.lang);
      }

      // Rate: nombre fixe ou plage [min, max]
      utterance.rate = getValueOrRandom(scene.options.rate, 0.5, 2);
      if (Array.isArray(scene.options.rate)) {
        console.log(
          "[desastres/tts] Using random rate from range",
          scene.options.rate,
          ":",
          utterance.rate.toFixed(2),
        );
      } else if (scene.options.rate !== undefined) {
        console.log("[desastres/tts] Using configured rate:", utterance.rate);
      } else {
        console.log(
          "[desastres/tts] Using default random rate:",
          utterance.rate.toFixed(2),
        );
      }

      // Pitch: nombre fixe ou plage [min, max]
      utterance.pitch = getValueOrRandom(scene.options.pitch, 0, 2);
      if (Array.isArray(scene.options.pitch)) {
        console.log(
          "[desastres/tts] Using random pitch from range",
          scene.options.pitch,
          ":",
          utterance.pitch.toFixed(2),
        );
      } else if (scene.options.pitch !== undefined) {
        console.log("[desastres/tts] Using configured pitch:", utterance.pitch);
      } else {
        console.log(
          "[desastres/tts] Using default random pitch:",
          utterance.pitch.toFixed(2),
        );
      }

      // Volume: nombre fixe ou plage [min, max]
      utterance.volume = getValueOrRandom(scene.options.volume, 0.3, 1);
      if (Array.isArray(scene.options.volume)) {
        console.log(
          "[desastres/tts] Using random volume from range",
          scene.options.volume,
          ":",
          utterance.volume.toFixed(2),
        );
      } else if (scene.options.volume !== undefined) {
        console.log(
          "[desastres/tts] Using configured volume:",
          utterance.volume,
        );
      } else {
        console.log(
          "[desastres/tts] Using default random volume:",
          utterance.volume.toFixed(2),
        );
      }

      // Selection d'une voix aleatoire
      // Si options.voices est defini, on choisit parmi cette liste
      // Sinon, on choisit parmi toutes les voix disponibles
      const setVoice = () => {
        const availableVoices = speechSynthesis.getVoices();
        console.log(
          "[desastres/tts] Available voices count:",
          availableVoices.length,
        );

        let selectedVoice = null;

        if (
          scene.options.voices &&
          Array.isArray(scene.options.voices) &&
          scene.options.voices.length > 0
        ) {
          // Cas 1: options.voices est defini -> choisir parmi cette liste
          const voiceNames = scene.options.voices;
          const randomVoiceName =
            voiceNames[Math.floor(Math.random() * voiceNames.length)];
          console.log(
            "[desastres/tts] Selecting random voice from configured list (",
            voiceNames.length,
            "options):",
            randomVoiceName,
          );

          selectedVoice = availableVoices.find(
            (voice) => voice.name === randomVoiceName,
          );

          if (selectedVoice) {
            console.log(
              "[desastres/tts] Voice set:",
              selectedVoice.name,
              "(lang:",
              selectedVoice.lang + ")",
            );
          } else {
            console.warn(
              "[desastres/tts] WARNING: Configured voice not found:",
              randomVoiceName,
            );
            console.log(
              "[desastres/tts] Available voices:",
              availableVoices.map((v) => v.name).join(", "),
            );
          }
        } else {
          // Cas 2: options.voices n'est pas defini -> choisir parmi toutes les voix disponibles
          console.log(
            "[desastres/tts] No voice list configured, selecting random voice from all available voices",
          );

          if (availableVoices.length > 0) {
            selectedVoice =
              availableVoices[
                Math.floor(Math.random() * availableVoices.length)
              ];
            console.log(
              "[desastres/tts] Random voice selected:",
              selectedVoice.name,
              "(lang:",
              selectedVoice.lang + ")",
            );
          } else {
            console.warn(
              "[desastres/tts] WARNING: No voices available, using default voice",
            );
          }
        }

        if (selectedVoice) {
          utterance.voice = selectedVoice;
        }
      };

      // Les voix peuvent ne pas etre immediatement disponibles
      if (speechSynthesis.getVoices().length > 0) {
        console.log("[desastres/tts] Voices already loaded");
        setVoice();
      } else {
        console.log("[desastres/tts] Waiting for voices to load...");
        speechSynthesis.addEventListener("voiceschanged", setVoice, {
          once: true,
        });
      }

      utterance.onstart = () => {
        console.log("[desastres/tts] ▶ Speech STARTED");
      };

      utterance.onend = () => {
        console.log("[desastres/tts] ■ Speech ENDED");
      };

      utterance.onerror = (event) => {
        console.error(
          "[desastres/tts] ✖ Speech ERROR:",
          event.error,
          "-",
          event,
        );
      };

      speechSynthesis.speak(utterance);
      console.log("[desastres/tts] Speech synthesis queued");
    }

    scene.onStop(() => speechSynthesis.cancel());

    // Tenter de parler automatiquement
    console.log("[desastres/tts] Attempting autoplay...");
    try {
      speakText();
    } catch (error) {
      console.warn("[desastres/tts] WARNING: Autoplay failed:", error);
    }

    // Fallback: attendre une interaction utilisateur
    const speakOnInteraction = () => {
      console.log(
        "[desastres/tts] 👆 User interaction detected, triggering speech",
      );
      speakText();

      // Retirer les listeners
      document.removeEventListener("click", speakOnInteraction);
      document.removeEventListener("keydown", speakOnInteraction);
      document.removeEventListener("touchstart", speakOnInteraction);
    };

    // Ecouter les interactions utilisateur
    scene.on(document, "click", speakOnInteraction, { once: true });
    scene.on(document, "keydown", speakOnInteraction, { once: true });
    scene.on(document, "touchstart", speakOnInteraction, { once: true });

    console.log(
      "[desastres/tts] Listeners registered for user interaction fallback",
    );
  }
});
