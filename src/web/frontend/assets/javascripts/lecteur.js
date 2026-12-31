/**
 * Le lecteur, et la navigation qui ne le coupe pas.
 *
 * L'élément `<audio>` vit hors de `#page` et n'est jamais remplacé. Quand on suit un lien
 * vers un morceau ou une liste, seuls l'en-tête, `#page` et `#formats` changent : la musique
 * continue sur les listes, et passe au nouveau morceau sur les pages de morceau.
 *
 * Le serveur rend toujours des pages complètes. Sans JavaScript, ou dès que quelque chose
 * échoue ici, un lien reste un lien ordinaire.
 *
 * Aucune dépendance. Ce fichier a remplacé jQuery 1.9.1, jquery.hotkeys et jPlayer ; les
 * classes `jp-*` sont restées parce que l'habillage et les thèmes s'appuient dessus.
 */
(function () {
  "use strict";

  const audio = document.getElementById("lecteur-audio");
  const banner = document.getElementById("ecoute-en-cours");
  const root = document.querySelector(".grid-container");

  if (!audio || !root) {
    return;
  }

  const $ = (selector, parent = document) => parent.querySelector(selector);
  const $$ = (selector, parent = document) => [
    ...parent.querySelectorAll(selector),
  ];

  /** Morceau chargé dans le lecteur, qui n'est pas forcément celui de la page. */
  let current = null;
  let random = root.dataset.random === "1";
  /** Numéro de la dernière navigation : une réponse en retard est ignorée. */
  let navigation = 0;

  // ------------------------------------------------------------------ le morceau

  /** Le morceau décrit par une page, ou `null` sur une liste. */
  function trackOf(doc, url) {
    const section = $("section[data-track-url]", doc);

    if (!section) {
      return null;
    }

    return {
      id: section.dataset.postId,
      src: new URL(section.dataset.trackUrl, url).href,
      title: section.dataset.trackLabel,
      page: url,
      next: linkOf(doc, "prev", url),
    };
  }

  /** « Précédent » mène au morceau plus ancien : c'est lui qu'on enchaîne. */
  function linkOf(doc, direction, base) {
    const link = $(`a[data-nav="${direction}"]`, doc);

    return link ? new URL(link.getAttribute("href"), base).href : null;
  }

  const isPageTrack = () => {
    const track = trackOf(document, location.href);

    return Boolean(track && current && track.src === current.src);
  };

  function load(track, play) {
    const same = current && current.src === track.src;

    current = track;

    if (!same) {
      audio.src = track.src;
    }

    if (play) {
      start();
    }
  }

  function start() {
    // Un navigateur peut refuser de jouer avant le premier geste du visiteur. Ce n'est pas
    // une panne : le bouton « play » reste là.
    audio.play().catch((error) => {
      if (error.name !== "NotAllowedError" && error.name !== "AbortError") {
        console.warn("[lecteur]", error);
      }
    });
  }

  function toggle() {
    if (!current) {
      return;
    }

    if (audio.paused) {
      start();
    } else {
      audio.pause();
    }
  }

  /** Fin du morceau : on enchaîne, sans arracher le visiteur à la liste qu'il parcourt. */
  async function playNext() {
    const ended = current;

    if (!ended || !ended.next) {
      return;
    }

    if (isPageTrack()) {
      visit(ended.next, { play: true });
      return;
    }

    try {
      const { doc, url } = await fetchPage(ended.next);
      const track = trackOf(doc, url);

      if (track && current === ended && audio.ended) {
        load(track, true);
        render();
      }
    } catch (error) {
      console.warn("[lecteur] morceau suivant introuvable", error);
    }
  }

  // ----------------------------------------------------------------- l'affichage

  const clock = (seconds) => {
    const total = Number.isFinite(seconds) ? Math.floor(seconds) : 0;
    const pad = (n) => String(n).padStart(2, "0");
    const hours = Math.floor(total / 3600);

    return (
      (hours ? pad(hours) + ":" : "") +
      pad(Math.floor(total / 60) % 60) +
      ":" +
      pad(total % 60)
    );
  };

  function setText(element, text) {
    if (element && element.textContent !== text) {
      element.textContent = text;
    }
  }

  function render() {
    const mine = isPageTrack();
    const playing = !audio.paused;

    // Le morceau joué n'est pas celui de la page : il faut pouvoir l'arrêter d'ici.
    banner.hidden = !current || mine || trackOf(document, location.href);

    if (!banner.hidden) {
      const link = $("a", banner);

      setText(link, current.title);
      link.href = current.page;
      setText($("button", banner), playing ? "pause" : "play");
    }

    const player = $("#jp_container_1");

    if (!player || !mine) {
      return;
    }

    const played = audio.duration ? audio.currentTime / audio.duration : 0;

    $(".jp-play", player).style.display = playing ? "none" : "";
    $(".jp-pause", player).style.display = playing ? "" : "none";
    $(".jp-seek-bar", player).style.width = "100%";
    $(".jp-play-bar", player).style.width = played * 100 + "%";

    const progress = $(".jp-progress", player);

    progress.setAttribute("aria-valuemax", Math.floor(audio.duration) || 0);
    progress.setAttribute("aria-valuenow", Math.floor(audio.currentTime));
    progress.setAttribute(
      "aria-valuetext",
      `${clock(audio.currentTime)} sur ${clock(audio.duration)}`,
    );

    const volume = $(".jp-volume-bar", player);
    const pitch = $(".jp-pitch-bar", player);

    volume.value = audio.volume;
    volume.style.setProperty("--rempli", audio.volume * 100 + "%");
    volume.setAttribute(
      "aria-valuetext",
      Math.round(audio.volume * 100) + " %",
    );
    pitch.value = audio.playbackRate;
    pitch.setAttribute("aria-valuetext", "x" + audio.playbackRate.toFixed(2));

    setText($(".jp-pitch-value", player), "x" + audio.playbackRate.toFixed(2));
    setText($(".jp-current-time", player), clock(audio.currentTime));
    setText($(".jp-duration", player), clock(audio.duration));
  }

  /** Aligne les flèches sur la barre de progression. */
  function alignArrows() {
    const progress = $(".jp-progress");
    const wrapper = $(".content > .wrapper");

    if (!progress || !wrapper) {
      return;
    }

    const bar = progress.getBoundingClientRect();
    const middle =
      bar.top + bar.height / 2 - wrapper.getBoundingClientRect().top;

    $$(".nav-l, .nav-r", wrapper).forEach((arrow) => {
      arrow.style.position = "relative";
      arrow.style.top = middle + "px";
      arrow.style.transform = "translateY(-50%)";
    });
  }

  /** Une fois sur dix, le serveur fait passer le logo abîmé derrière la page. */
  function glitch() {
    document.body.classList.remove("glitch-active", "glitch-error");

    const section = $("section[data-glitch-url]");

    if (!section) {
      return;
    }

    const image = new Image();
    const mark = (name) => () => {
      if (section.isConnected) {
        document.body.classList.add(name);
      }
    };

    image.onload = mark("glitch-active");
    image.onerror = mark("glitch-error");
    image.src = section.dataset.glitchUrl;
  }

  // ------------------------------------------------------------------ le hasard

  /** Met à jour les deux flèches après un changement du mode aléatoire. */
  async function refreshLinks() {
    const section = $("section[data-track-url]");

    if (!section) {
      return;
    }

    const query = new URLSearchParams({ random: random ? 1 : 0 });

    if (root.dataset.contributor) {
      query.set("c", root.dataset.contributor);
    }

    await Promise.all(
      ["prev", "next"].map(async (direction) => {
        const route = random ? "random" : direction;
        const response = await fetch(
          `${root.dataset.script}/posts/${route}?current=${section.dataset.postId}&${query}`,
        );

        if (!response.ok || !section.isConnected) {
          return;
        }

        const post = await response.json();

        $$(`a[data-nav="${direction}"]`, section).forEach((link) => {
          link.href = `${post.url}?${query}`;
          link.title = post.title;
        });
      }),
    ).catch((error) => console.warn("[lecteur] mode aléatoire", error));

    if (isPageTrack()) {
      current.next = linkOf(document, "prev", location.href);
    }
  }

  function toggleRandom() {
    const button = $("#random");

    if (!button) {
      return;
    }

    random = !random;
    button.classList.toggle("not", !random);
    button.setAttribute("aria-pressed", String(random));
    refreshLinks();
  }

  // -------------------------------------------------------------- la navigation

  /** Une page de morceau, une liste ou l'accueil. Tout le reste est un lien ordinaire. */
  function isInternal(url) {
    if (url.origin !== location.origin) {
      return false;
    }

    const path = url.pathname.replace(/^\/[\w-]+\.php/, "") || "/";

    return (
      /^\/(post\/[^/]+|posts)?$/.test(path) &&
      !url.searchParams.has("format") &&
      !url.searchParams.has("embed")
    );
  }

  async function fetchPage(url) {
    // `Accept` décide de la stratégie du service worker : sans lui, il servirait
    // d'abord sa copie.
    const response = await fetch(url, { headers: { Accept: "text/html" } });
    const doc = new DOMParser().parseFromString(
      await response.text(),
      "text/html",
    );

    if (!response.ok || !$("#page", doc)) {
      throw new Error("page inattendue : " + url);
    }

    return { doc, url: response.url || url };
  }

  const versionOf = (doc) =>
    $('script[src*="/javascripts/lecteur.js"]', doc)?.getAttribute("src");

  async function visit(target, { play = false, push = true, scroll = 0 } = {}) {
    const turn = ++navigation;

    root.setAttribute("aria-busy", "true");

    let page;

    try {
      page = await fetchPage(target);
    } catch (error) {
      if (turn === navigation) {
        // Le navigateur saura mieux que nous montrer l'erreur, ou la page.
        location.assign(target);
      }
      return;
    }

    if (turn !== navigation) {
      return;
    }

    // Le site a été mis à jour pendant la visite : une vieille version de ce fichier ne
    // doit pas manipuler une page écrite pour la nouvelle.
    if (versionOf(page.doc) !== versionOf(document)) {
      location.assign(page.url);
      return;
    }

    const wasPlaying = play || !audio.paused;

    if (push) {
      history.replaceState({ scroll: scrollY }, "");
      history.pushState({ scroll: 0 }, "", page.url);
    }

    window.Desastres.stop();
    swap(page.doc);
    settle(wasPlaying);
    window.scrollTo(0, scroll);
    $("#page").focus({ preventScroll: true });

    await playDesastres(page.doc, turn);
  }

  function swap(doc) {
    const source = $(".grid-container", doc);

    document.title = doc.title;
    root.dataset.random = source.dataset.random;
    root.dataset.contributor = source.dataset.contributor;

    ["header", "#page", "#formats"].forEach((selector) => {
      $(selector).innerHTML = $(selector, doc).innerHTML;
    });
    root.removeAttribute("aria-busy");
  }

  /** À faire sur toute page, qu'elle vienne du serveur ou d'une navigation. */
  function settle(play) {
    const track = trackOf(document, location.href);

    random = root.dataset.random === "1";

    if (track) {
      load(track, play);
    }

    render();
    alignArrows();
    glitch();

    if (random) {
      refreshLinks();
    }
  }

  // --------------------------------------------------------------- les désastres

  const DESASTRE_NAME = /\/desastres\/([\w-]+)\/javascript\//;
  const loadedScripts = new Map(
    $$("script[src]").map((script) => [script.src, Promise.resolve()]),
  );

  /** Une bibliothèque ou une recette n'est évaluée qu'une fois par visite. */
  function loadScript(src) {
    if (!loadedScripts.has(src)) {
      loadedScripts.set(
        src,
        new Promise((resolve, reject) => {
          const script = document.createElement("script");

          script.src = src;
          script.onload = resolve;
          script.onerror = () => {
            loadedScripts.delete(src);
            reject(new Error("script introuvable : " + src));
          };
          document.body.appendChild(script);
        }),
      );
    }

    return loadedScripts.get(src);
  }

  const isDesastreHead = (element) =>
    element.matches("link")
      ? /\/desastres\//.test(element.getAttribute("href"))
      : element.textContent.includes("Desastre Options");

  const desastreHead = (doc) =>
    $$('link[rel="stylesheet"], style', doc.head).filter(isDesastreHead);

  /**
   * Les options sont posées par le serveur dans un script en ligne, que `DOMParser`
   * n'exécute pas. On les lit.
   */
  function optionsOf(doc) {
    for (const script of $$("script:not([src])", doc)) {
      const found = /window\.DesastreOptions = (.*);\n/.exec(
        script.textContent,
      );

      if (found) {
        return JSON.parse(found[1]);
      }
    }

    return {};
  }

  const namesIn = (sources) => [
    ...new Set(
      sources.map((src) => (DESASTRE_NAME.exec(src) || [])[1]).filter(Boolean),
    ),
  ];

  async function playDesastres(doc, turn) {
    desastreHead(document).forEach((element) => element.remove());
    desastreHead(doc).forEach((element) =>
      document.head.appendChild(document.importNode(element, true)),
    );

    // Les scripts communs à toutes les pages sont déjà là ; ne restent que ceux du tirage.
    const sources = $$("script[src]", doc.body)
      .map((script) => new URL(script.getAttribute("src"), location.href).href)
      .filter((src) => new URL(src).origin === location.origin)
      .filter((src) => !src.includes("/cdn-cgi/"));

    try {
      for (const src of sources) {
        await loadScript(src);
      }
    } catch (error) {
      console.warn("[lecteur] désastre incomplet", error);
    }

    // Le visiteur a pu repartir pendant le chargement.
    if (turn === navigation) {
      window.DesastreOptions = optionsOf(doc);
      window.Desastres.start(namesIn(sources), window.DesastreOptions, audio);
    }
  }

  // ------------------------------------------------------------------ les gestes

  document.addEventListener("click", (event) => {
    const link = event.target.closest("a[href]");

    if (!link || event.defaultPrevented) {
      return;
    }

    if (link.matches(".jp-play, .jp-pause")) {
      event.preventDefault();
      toggle();
      return;
    }

    if (link.id === "random") {
      event.preventDefault();
      toggleRandom();
      return;
    }

    const plain =
      event.button === 0 &&
      !(event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) &&
      !link.target &&
      !link.hasAttribute("download");

    if (
      plain &&
      link.protocol.startsWith("http") &&
      isInternal(new URL(link.href))
    ) {
      event.preventDefault();
      visit(link.href);
    }
  });

  document.addEventListener("submit", (event) => {
    if (event.target.id === "search") {
      const url = new URL(event.target.action);

      event.preventDefault();
      url.search = new URLSearchParams(new FormData(event.target));
      visit(url.href);
    }
  });

  addEventListener("popstate", (event) => {
    if (event.state && isInternal(new URL(location.href))) {
      visit(location.href, { push: false, scroll: event.state.scroll || 0 });
    }
  });

  $("button", banner).addEventListener("click", toggle);

  /** Barre de progression : cliquer, ou glisser. */
  document.addEventListener("pointerdown", (event) => {
    const bar = event.target.closest(".jp-progress");

    if (!bar || event.button !== 0) {
      return;
    }

    const move = ({ clientX }) => {
      const { left, width } = bar.getBoundingClientRect();

      if (audio.duration) {
        audio.currentTime =
          Math.min(1, Math.max(0, (clientX - left) / width)) * audio.duration;
      }
      render();
    };
    const stop = () => {
      document.removeEventListener("pointermove", move);
      document.removeEventListener("pointerup", stop);
      document.removeEventListener("pointercancel", stop);
    };

    event.preventDefault();
    document.addEventListener("pointermove", move);
    document.addEventListener("pointerup", stop);
    document.addEventListener("pointercancel", stop);
    move(event);
  });

  /** La même barre au clavier : cinq secondes, trente secondes, début, fin. */
  const seekKeys = {
    ArrowRight: (time) => time + 5,
    ArrowUp: (time) => time + 5,
    ArrowLeft: (time) => time - 5,
    ArrowDown: (time) => time - 5,
    PageUp: (time) => time + 30,
    PageDown: (time) => time - 30,
    Home: () => 0,
    End: () => audio.duration,
  };

  document.addEventListener("keydown", (event) => {
    const seek = seekKeys[event.key];

    if (
      !seek ||
      !event.target.closest(".jp-progress") ||
      event.ctrlKey ||
      event.metaKey ||
      event.altKey
    ) {
      return;
    }

    event.preventDefault();

    if (audio.duration) {
      audio.currentTime = Math.min(
        audio.duration,
        Math.max(0, seek(audio.currentTime)),
      );
      render();
    }
  });

  /** Volume et vitesse : le navigateur gère la souris, le doigt et le clavier. */
  document.addEventListener("input", (event) => {
    if (event.target.matches(".jp-volume-bar")) {
      audio.volume = event.target.valueAsNumber;
    } else if (event.target.matches(".jp-pitch-bar")) {
      audio.playbackRate = event.target.valueAsNumber;
    }
  });

  // Double-clic sur la vitesse : retour à la normale.
  document.addEventListener("dblclick", (event) => {
    if (event.target.closest(".jp-pitch-bar")) {
      audio.playbackRate = 1;
      render();
    }
  });

  const follow = (direction) => () => {
    const link = $(`a[data-nav="${direction}"]`);

    if (link) {
      visit(link.href);
    }
  };

  const shortcuts = {
    " ": toggle,
    r: toggleRandom,
    s: () => $(".search").focus(),
    j: follow("prev"),
    k: follow("next"),
  };

  document.addEventListener("keydown", (event) => {
    const shortcut = shortcuts[event.key.toLowerCase()];
    // Après un réglage de volume ou de vitesse, les raccourcis doivent encore répondre.
    const typing = event.target.closest(
      'input:not([type="range"]), textarea, select, button, [contenteditable]',
    );

    if (
      shortcut &&
      !typing &&
      !(event.ctrlKey || event.metaKey || event.altKey)
    ) {
      event.preventDefault();
      shortcut();
    }
  });

  [
    "play",
    "pause",
    "timeupdate",
    "durationchange",
    "volumechange",
    "ratechange",
    "emptied",
  ].forEach((type) => audio.addEventListener(type, render));

  audio.addEventListener("ended", playNext);
  addEventListener("resize", alignArrows);
  // Les polices déplacent la barre de progression en arrivant.
  addEventListener("load", alignArrows);

  // --------------------------------------------------------------- le démarrage

  audio.volume = 0.8;
  history.scrollRestoration = "manual";
  history.replaceState({ scroll: scrollY }, "");

  // Les scripts des désastres suivent celui-ci dans la page : on attend qu'ils se soient
  // déclarés.
  document.addEventListener("DOMContentLoaded", () => {
    $$("script[src]").forEach((script) =>
      loadedScripts.set(script.src, Promise.resolve()),
    );
    settle(root.dataset.autoplay === "1");
    window.Desastres.start(
      namesIn($$("script[src]").map((script) => script.src)),
      window.DesastreOptions,
      audio,
    );
  });
})();
