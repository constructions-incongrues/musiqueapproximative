<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="fr" lang="fr" prefix="og: http://ogp.me/ns#">

<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <?php
  $chk = sfConfig::get('app_version', 'dev');
  // Les habillages et le lecteur marchent avec le gabarit : une copie gardée par le
  // navigateur ou le service worker ne doit pas survivre à leur modification, même entre
  // deux versions. Même procédé que les désastres (sfDesastreManager).
  $actif = function ($chemin) use ($chk, $sf_request) {
    $date = @filemtime(sfConfig::get('sf_web_dir').$chemin);

    return $sf_request->getRelativeUrlRoot().$chemin.'?v='.$chk.($date ? '-'.$date : '');
  };
  ?>
  <!-- favicon and other icons -->
  <meta name="msapplication-TileColor" content="#ffffff">
  <meta name="msapplication-TileImage" content="pinned-icon.png">
  <meta name="application-name" content="<?php echo sfConfig::get('app_title') ?>">
  <link rel="shortcut icon" type="image/png" href="<?php echo $sf_request->getRelativeUrlRoot() ?>/theme/<?php echo sfConfig::get('app_theme') ?>/images/favicon.png?v=<?php echo $chk ?>" />
  <link rel="apple-touch-icon" href="<?php echo $sf_request->getRelativeUrlRoot() ?>/theme/<?php echo sfConfig::get('app_theme') ?>/images/apple-touch-icon-72x72-precomposed.png?v=<?php echo $chk ?>" />
  <link rel="apple-touch-icon" sizes="72x72" href="<?php echo $sf_request->getRelativeUrlRoot() ?>/theme/<?php echo sfConfig::get('app_theme') ?>/images/apple-touch-icon-72x72-precomposed.png?v=<?php echo $chk ?>" />
  <link rel="apple-touch-icon" sizes="114x114" href="<?php echo $sf_request->getRelativeUrlRoot() ?>/theme/<?php echo sfConfig::get('app_theme') ?>/images/apple-touch-icon-114x114-precomposed.png?v=<?php echo $chk ?>" />
  <link rel="manifest" href="<?php echo $sf_request->getRelativeUrlRoot() ?>/manifest.json?v=<?php echo $chk ?>">
  <meta name="theme-color" content="#000000">

  <!-- Stylesheets -->
  <!--[if lt IE 9]>
    <script src="<?php echo $sf_request->getRelativeUrlRoot() ?>/frontend/assets/javascripts/html5.js?v=<?php echo $chk ?>"></script>
    <![endif]-->
  <link rel="stylesheet" href="<?php echo $actif('/frontend/assets/stylesheets/polices.css') ?>" type="text/css">
  <link rel="stylesheet" href="<?php echo $actif('/frontend/assets/stylesheets/main.css') ?>" type="text/css">
  <link rel="stylesheet" href="<?php echo $sf_request->getRelativeUrlRoot() ?>/frontend/assets/stylesheets/reset.css?v=<?php echo $chk ?>" type="text/css"><!--[if (gt IE 8) | (IEMobile)]><!-->
  <link rel="stylesheet" href="<?php echo $actif('/frontend/assets/stylesheets/layout.css') ?>" type="text/css"><!--<![endif]-->
  <!--[if (lt IE 9) & (!IEMobile)]>
    <link rel="stylesheet" href="<?php echo $sf_request->getRelativeUrlRoot() ?>/frontend/assets/stylesheets/ie.css?v=<?php echo $chk ?>" />
    <![endif]-->
  <link type="text/css" href="<?php echo $actif('/frontend/assets/player/skin/ma2/ma.css') ?>" rel="stylesheet">

  <link type="text/css" href="<?php echo sprintf('%s/theme/%s/main.css?v=%s', $sf_request->getRelativeUrlRoot(), sfConfig::get('app_theme', 'musiqueapproximative'), $chk) ?>" rel="stylesheet">

  <?php include_http_metas() ?>
  <?php foreach ($sf_context->getResponse()->getMetas() as $name => $content): ?>
    <meta property="<?php echo $name ?>" content="<?php echo html_entity_decode(html_entity_decode($content)) ?>" />
  <?php endforeach ?>

  <!-- Opengraph -->
  <meta property="og:site_name" content="<?php echo sfConfig::get('app_title') ?>" />

  <?php include_title() ?>

  <!-- oEmbed -->
  <link rel="alternate" type="application/json+oembed" href="<?php echo url_for(sprintf('@post_oembed?format=json&url=http://%s%s', sfConfig::get('app_domain'), $_SERVER['REQUEST_URI'], true)) ?>" />
  <link rel="alternate" type="text/xml+oembed" href="<?php echo url_for(sprintf('@post_oembed?format=xml&url=http://%s%s', sfConfig::get('app_domain'), $_SERVER['REQUEST_URI'], true)) ?>" />

  <!-- Formats -->
  <?php include_slot('formats_head') ?>

  <!-- RSS -->
  <?php if ($sf_request->getParameter('c') && !$sf_request->getParameter('q')): ?>
  <link type="application/rss+xml" title="<?php echo htmlspecialchars(sprintf('La playlist de %s | %s', $sf_request->getParameter('c'), sfConfig::get('app_title')), ENT_QUOTES, 'UTF-8') ?>" rel="alternate" href="<?php echo url_for('@post_feed?contributor='.urlencode($sf_request->getParameter('c'))) ?>" />
  <?php endif ?>
  <!--
    <link type="application/rss+xml" title="<?php echo sfConfig::get('app_title') ?>" rel="alternate" href="<?php echo url_for('@post_feed') ?>"/>
    -->
  <link type="application/rss+xml" title="<?php echo sfConfig::get('app_title') ?>" rel="alternate" href="http://feeds.feedburner.com/musique-approximative" />

  <!-- Désastres -->
  <?php foreach (sfContext::getInstance()->getResponse()->getStylesheets() as $file => $options): ?>
    <?php echo stylesheet_tag($file.'?v='.$chk, $options) ?>
  <?php endforeach ?>
</head>

<body>
  <?php
  /**
   * Ce que le lecteur a besoin de savoir de la requête. Les valeurs viennent de l'adresse :
   * elles sont converties ou échappées ici, jamais recopiées telles quelles dans un script.
   */
  $attribut = function ($valeur) {
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8', false);
  };
  ?>
  <p id="ecoute-en-cours" hidden>
    En cours : <a href=""></a> <button type="button">pause</button>
  </p>

  <div class="grid-container"
    data-script="<?php echo $attribut($sf_request->getScriptName()) ?>"
    data-autoplay="<?php echo (int) $sf_request->getParameter('play', sfConfig::get('app_autoplay', 0)) ?>"
    data-random="<?php echo (int) $sf_request->getParameter('random', 0) ?>"
    data-contributor="<?php echo $attribut($sf_request->getParameter('c')) ?>">
    <header>
      <?php include_slot('browse') ?>
      <div class="search-container">
        <form id="search" method="get" action="<?php echo url_for('post_list') ?>">
          <input type="text" class="search" name="q" aria-label="Chercher un artiste ou un titre" placeholder="un artiste, un titre" value="<?php echo $sf_request->getParameter('q') ?>"> <input type="submit" class="submit" value="Chercher !">
        </form>
      </div>
      <!-- posts list -->
      <div id="index" style="display: none;"></div>

    </header>

    <!-- Remplacé quand on change de page sans recharger : voir lecteur.js -->
    <div id="page" tabindex="-1">
      <?php echo $sf_content ?>
    </div>


    <?php if (sfConfig::get('app_theme') == 'quickos'): ?>
      <div class="grid-90 prefix-5 suffix-5" style="text-align: center;">
        <img src="<?php echo sprintf('%s/quickos/quickos_recto.png', $sf_request->getRelativeUrlRoot()) ?>" style="width:20%" />
      </div>
    <?php endif ?>
    
    <section class="contributors">
    <p class="title">
      <a href="<?php echo url_for('@homepage') ?>">Musique Approximative</a>
    </p>
      <div class="wrapper">

        <div class="about">
          <h1>
            À propos
          </h1>
          <p>
            C'est l'exutoire anarchique d'une bande de mélomanes fêlé⋅e⋅s. C’est une playlist infernale alimentée chaque jour par les obsessions et les découvertes de chacun⋅e. L’arbitraire y est roi et on s’y amuse bien : c’est Musique Approximative.
          </p>

          <h2>
            Écouter
          </h2>
          <p>
            <a href="http://feeds.feedburner.com/musique-approximative">S'abonner au flux RSS</a>
          </p>
          <div class="clavier">
            <p>Au clavier :</p>
            <ul class="shortcuts" id="shortcuts">
              <li>espace : play / pause</li>
              <li>j : morceau précédent</li>
              <li>k : morceau suivant</li>
              <li>r : aléatoire</li>
              <li>s : recherche</li>
            </ul>
          </div>

          <h2>
            Participer
          </h2>
          <p>
            Le fonctionnement de ce site demande du temps et de l'argent. Vous pouvez nous aider :
            <a href="https://www.helloasso.com/associations/constructions-incongrues">faire un don</a>.
          </p>
          <p>
            Nous écrire : <a href="mailto:bertier@musiqueapproximative.net">bertier@musiqueapproximative.net</a>
          </p>
          <p>
            Contributeurs : <a href="https://www.musiqueapproximative.net/login">se connecter</a>
          </p>

          <!-- Ouvert dans le HTML, replié sur petit écran par le script : sans JavaScript, rien n'est caché -->
          <details id="bidouiller" open>
            <summary>
              <h2>Bidouiller</h2>
            </summary>
            <div id="formats">
              <?php include_slot('formats_footer') ?>
            </div>
            <p>
              Les morceaux sont aussi servis en JSON, XSPF, RSS et Max/MSP. Le
              <a href="<?php echo $sf_request->getRelativeUrlRoot() ?>/api.html">contrat OpenAPI</a>
              décrit chaque route et chaque format.
            </p>
            <p>
              Le <a href="https://github.com/constructions-incongrues/musiqueapproximative">code source</a> du projet est distribué sous licence <a href="http://www.gnu.org/licenses/agpl-3.0.html">GNU AGPLv3</a>.
            </p>
            <p class="version">
              <?php $v = sfConfig::get('app_version', 'dev') ?>
              <?php if ($v === 'dev'): ?>
                Version de développement —
                <a href="https://github.com/constructions-incongrues/musiqueapproximative/releases">notes de version</a>
              <?php else: ?>
                Version <?php echo $v ?> —
                <a href="https://github.com/constructions-incongrues/musiqueapproximative/releases/tag/v<?php echo $v ?>">notes de version</a>
              <?php endif ?>
            </p>
            <p>
              Musique Approximative est développé par <a href="http://www.constructions-incongrues.net">Constructions Incongrues</a> et hébergé par <a href="http://www.pastis-hosting.net">Pastis Hosting</a>.
              Le <a href="<?php echo $sf_request->getRelativeUrlRoot() ?>/images/logo.png">logo</a> a été créé par <a href="http://iris.ledrome.com/">Iris Veverka</a>.
            </p>
          </details>
          <script>
            if (window.matchMedia('(max-width: 768px)').matches) {
              document.getElementById('bidouiller').open = false;
            } else {
              // Un simple titre sur grand écran : la tabulation ne s'y arrête pas
              document.querySelector('#bidouiller summary').tabIndex = -1;
            }
          </script>

          <h2>
            Appendices
          </h2>
          <p>
            <a href="http://radio.musiqueapproximative.net">Radio Approximative</a> est un projet musical et informatique où chaque émission est générée aléatoirement à partir du corpus de morceaux disponibles et de génériques et jingles créés par les contributeurs du site.
          </p>
          <p>
            <a href="https://monpoteledj.musiqueapproximative.net/">Mon pote le DJ</a>, pour les tourne-tablistes.
          </p>
          <p>
            <a href="https://sos.musiqueapproximative.net/">SOS</a>, pour les urgences téléphoniques.
          </p>
          <p>
            <a href="https://constructions-incongrues.github.io/musiqueapproximative/explications/desastres/fonctionnement/">Désastres</a> : le site s'abîme parfois tout seul, les pages se déforment, le son
            fatigue. C'est voulu. Ajoutez
            <code>?sans-desastre</code>
            à l'adresse pour les couper, son compris.
          </p>
        </div>
        <div class="contributors_ul">
          <?php include_component('post', 'contributors') ?>
        </div>
      </div><!-- .grid-90 -->
    </section>

  </div><!-- grid-container -->
  <!-- Hors de #page, et jamais remplacé : c'est ce qui permet à la musique de continuer -->
  <audio id="lecteur-audio" preload="metadata"></audio>
  <script src="<?php echo $sf_request->getRelativeUrlRoot() ?>/desastres/shared/desastres.js?v=<?php echo $chk ?>"></script>
  <script src="<?php echo $actif('/frontend/assets/javascripts/lecteur.js') ?>"></script>
  <!-- Désastres -->
  <?php include_javascripts(); ?>
  <script>
    if ('serviceWorker' in navigator) {
      window.addEventListener('load', function() {
        navigator.serviceWorker.register('<?php echo $sf_request->getRelativeUrlRoot() ?>/sw.js').then(function(registration) {
          console.log('ServiceWorker registration successful with scope: ', registration.scope);
        }, function(err) {
          console.log('ServiceWorker registration failed: ', err);
        });
      });
    }
  </script>
</body>

</html>