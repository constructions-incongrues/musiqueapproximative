/**
 * Le cycle de vie des désastres : début et fin de page.
 *
 * POURQUOI CE FICHIER EXISTE
 *
 * On passe d'un morceau à l'autre sans recharger le document, pour que la musique ne se
 * coupe plus (voir `frontend/assets/javascripts/lecteur.js`). Un désastre ne peut donc plus
 * compter sur `DOMContentLoaded` pour commencer, qui ne survient qu'une fois, ni sur le
 * rechargement pour s'arrêter : sans signal de fin, un poisson croisé sur une page suivrait
 * le curseur sur toutes les suivantes.
 *
 * Une recette se déclare une fois, puis elle est jouée sur chaque page qui la porte :
 *
 *   Desastres.register("mon-desastre", function (scene) {
 *     scene.append(document.body, element);
 *     scene.on(document, "mousemove", suivre);
 *     scene.after(3000, exploser);
 *     scene.onStop(function () { animation.pause(); });
 *   });
 *
 * Tout ce qui passe par `scene` est défait quand le visiteur quitte la page. Le nom est
 * celui du dossier sous `web/desastres/`. C'est toujours le serveur qui tire les désastres :
 * ce fichier n'en choisit aucun, il joue ceux que la page annonce.
 *
 * @see src/web/desastres/shared/README.adoc
 */
(function () {
  "use strict";

  const recipes = new Map();
  let scenes = [];

  class Scene {
    constructor(name, options, audio) {
      this.name = name;
      this.options = options;
      this.audio = audio;
      this.stopped = false;
      this.cleanups = [];
    }

    /** Exécute `fn` quand le visiteur quitte la page. */
    onStop(fn) {
      if (this.stopped) {
        fn();
      } else {
        this.cleanups.push(fn);
      }
    }

    /** `addEventListener`, retiré à la fin de la page. */
    on(target, type, listener, options) {
      target.addEventListener(type, listener, options);
      this.onStop(() => target.removeEventListener(type, listener, options));
    }

    /** `setTimeout`, annulé à la fin de la page. */
    after(ms, fn) {
      const id = setTimeout(fn, ms);
      this.onStop(() => clearTimeout(id));
    }

    /** Ajoute un élément, retiré à la fin de la page. */
    append(parent, element) {
      parent.appendChild(element);
      this.onStop(() => element.remove());

      return element;
    }

    /** Appelle `fn(duree)` dès que la durée du morceau, en secondes, est connue. */
    whenDurationKnown(fn) {
      let done = false;
      const check = () => {
        if (!done && Number.isFinite(this.audio.duration)) {
          done = true;
          fn(this.audio.duration);
        }
      };

      this.on(this.audio, "loadedmetadata", check);
      this.on(this.audio, "durationchange", check);
      check();
    }

    stop() {
      this.stopped = true;
      this.cleanups.splice(0).reverse().forEach(attempt(this.name));
    }
  }

  /**
   * Un désastre est un ornement : s'il échoue, le morceau et les autres désastres
   * continuent. L'erreur est dite dans la console plutôt qu'avalée.
   */
  function attempt(name) {
    return function (fn) {
      try {
        fn();
      } catch (error) {
        console.error("[desastres/" + name + "]", error);
      }
    };
  }

  window.Desastres = {
    /** Déclare une recette. Un même script évalué deux fois ne la déclare qu'une. */
    register(name, play) {
      recipes.set(name, play);
    },

    /** Arrête les désastres de la page quittée. */
    stop() {
      scenes.splice(0).forEach((scene) => scene.stop());
    },

    /**
     * Joue les désastres annoncés par la page.
     *
     * Un nom sans recette n'est pas une erreur : `bleu`, `danse` et `kraftwerk` ne sont
     * faits que de styles.
     */
    start(names, options, audio) {
      this.stop();

      names.forEach((name) => {
        const play = recipes.get(name);

        if (!play) {
          return;
        }

        // Copie : une recette qui complète ses options ne doit pas les changer pour la
        // page suivante.
        const own = JSON.parse(
          JSON.stringify((options && options[name]) || {}),
        );
        const scene = new Scene(name, own, audio);

        scenes.push(scene);
        attempt(name)(() => play(scene));
      });
    },

    /** Noms des désastres en cours, pour diagnostiquer depuis la console. */
    active() {
      return scenes.map((scene) => scene.name);
    },
  };
})();
