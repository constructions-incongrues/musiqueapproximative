<?php use_helper('Markdown') ?>

<?php slot('browse') ?>
<p>
  Parcourir :
  <a href="<?php echo url_for('@post_list') ?>">tous les morceaux</a> |
  <a href="<?php echo url_for('@post_list?c=' . $contributor->username) ?>" class="index-toggle-contributor"><?php echo $post->getContributorDisplayName() ?></a>
  <span id="loading" style="display: none;">(chargement...)</span>
</p>
<?php end_slot() ?>

<?php slot('formats_head') ?>
<?php foreach ($formats as $name => $format): ?>
  <link rel="alternate" type="<?php echo $format['contentType'] ?>" href="<?php echo url_for(sprintf('@post_show?slug=%s&format=%s', $post->slug, $name)) ?>" />
<?php endforeach; ?>
<?php end_slot() ?>

<?php slot('formats_footer') ?>
<h2>Servez-vous !</h2>
<p>Ce post est aussi disponible aux formats suivants :
  <?php foreach ($formats as $name => $format): ?>
    <?php if ($format['display']): ?>
      <a href="<?php echo url_for(sprintf('@post_show?slug=%s&format=%s', $post->slug, $name)) ?>" title="<?php echo $format['contentType'] ?> <?php if ($format['about']): ?> (<?php echo $format['about'] ?>) <?php endif ?>"><?php echo $name ?></a>
    <?php endif ?>
  <?php endforeach; ?>
</p>
<br />
<br />
<?php end_slot() ?>

<?php if (sfConfig::get('app_theme', 'musiqueapproximative') == 'musiqueapproximative' && $is_glitch_active): ?>
  <?php $glitchUrl = sprintf('https://gliche.constructions-incongrues.net/glitch?seed=%d&amount=%d&url=https://www.musiqueapproximative.net/images/logo_500.png', $post->id, rand(0, 100)) ?>
  <style>
    @keyframes glitch-flash {
      0% {
        opacity: 0;
      }

      5% {
        opacity: 1;
      }

      10% {
        opacity: 0;
      }

      15% {
        opacity: 1;
      }

      20% {
        opacity: 0;
      }

      25% {
        opacity: 1;
      }

      30% {
        opacity: 0.2;
      }

      35% {
        opacity: 1;
      }

      40% {
        opacity: 0.1;
      }

      45% {
        opacity: 0.8;
      }

      50% {
        opacity: 0;
      }

      100% {
        opacity: 0;
      }
    }

    @keyframes content-reveal {
      0% {
        background-color: #000;
      }

      45% {
        background-color: #000;
      }

      50% {
        background-color: #fff;
      }

      100% {
        background-color: #fff;
      }
    }

    html,
    body {
      height: 100%;
      margin: 0;
      padding: 0;
      background-color: #fff !important;
      overflow-x: hidden;
    }

    /* Only run animation if glitch is active */
    body.glitch-active {
      background-color: transparent !important;
    }

    body.glitch-active::after {
      content: "";
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      /* background-color: #fff; */
      z-index: -2;
      animation: content-reveal 2s linear 1s forwards;
    }

    body.glitch-active::before {
      content: "";
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-image: url('<?php echo $glitchUrl ?>');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      background-attachment: fixed;
      z-index: -1;
      opacity: 0;
      animation: glitch-flash 2s linear 1s forwards;
    }

    /* Default/Error state: plain white background */
    body.glitch-error {
      /* background-color: #fff !important; */
    }

    body.glitch-error::before,
    body.glitch-error::after {
      display: none !important;
    }

    .grid-container {
      background: transparent !important;
      overflow: visible !important;
    }

    section.content,
    section.content article,
    section.content .content-text,
    section.content .descriptif,
    section.content h1,
    section.content h2,
    section.content p,
    section.content .nav-l,
    section.content .nav-r,
    section.content #skin-loader {
      background: transparent !important;
    }

    /* Header part noir - Full width */
    header {
      position: relative;
      background-color: #000 !important;
      z-index: 100;
    }

    header::before {
      content: "";
      position: absolute;
      top: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 100vw;
      height: 100%;
      background-color: #000 !important;
      z-index: -1;
    }

    header p,
    header a,
    header input {
      color: #fff !important;
      background-color: transparent !important;
    }

    header input.search {
      border-bottom: 1px solid #fff !important;
    }

    /* Footer part noir - Full width */
    .infos {
      position: relative;
      background-color: transparent !important;
    }

    .infos::before {
      content: "";
      position: absolute;
      top: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 100vw;
      height: 5000px;
      /* High enough to cover everything below */
      background-color: #000;
      z-index: -1;
    }

    .infos,
    .contributors,
    .infos .title,
    .contributors h1,
    .contributors h2,
    .contributors p,
    .contributors a,
    .contributors li {
      color: #fff !important;
      /* background-color: transparent !important; */
    }

    .contributors a:hover {
      background-color: #fff !important;
      color: #000 !important;
    }
  </style>
<?php endif; ?>

<section class="content"
  data-post-id="<?php echo $post->id ?>"
  data-track-url="<?php echo htmlspecialchars($post->getTrackUrl(), ENT_QUOTES, 'UTF-8', false) ?>"
  data-track-label="<?php echo htmlspecialchars(sprintf('%s - %s', $post->track_author, $post->track_title), ENT_QUOTES, 'UTF-8', false) ?>"
  <?php if (isset($glitchUrl)): ?>data-glitch-url="<?php echo htmlspecialchars($glitchUrl, ENT_QUOTES, 'UTF-8') ?>"<?php endif ?>>
  <?php
    /**
     * La date de publication, sous forme normalisee.
     *
     * Elle ne figurait NULLE PART dans la page, ce qui est notable pour un catalogue
     * qui couvre dix-huit ans : la date existe en base et dans les representations
     * machine, mais la page HTML n'en disait rien.
     *
     * Le desastre `bande-usee` s'en sert pour doser l'usure — un morceau de 2008
     * sonne comme ce qui a attendu longtemps — mais elle ne lui est pas reservee :
     * elle decrit le morceau, et quiconque lit la page doit pouvoir la retrouver.
     */
  ?>
  <meta name="musiqueapproximative:publie-le" content="<?php echo date(DATE_ATOM, strtotime($post->publish_on)) ?>">

  <article class="wrapper">
    <div class="nav-l">
      <p>
        <?php if ($post_previous): ?>
          <a data-nav="prev" title="<?php echo sprintf('%s - %s', $post_previous->track_author, $post_previous->track_title) ?>" href="<?php echo url_for(sprintf('@post_show?slug=%s&%s', $post_previous->slug, $sf_data->getRaw('common_query_string'))) ?>"><img src="<?php echo $sf_request->getRelativeUrlRoot() ?>/theme/<?php echo sfConfig::get('app_theme', 'musiqueapproximative') ?>/images/left4.svg"></a>
        <?php endif; ?>
      </p>
    </div>



    <div class="content-text">
      <h1>
        <?php echo $post->track_author ?>
      </h1>

      <h2>
        <?php echo $post->track_title ?>
      </h2>

      <div class="descriptif">
        <?php echo Markdown($post->body) ?>
      </div>

      <div id="skin-loader"></div>
      <div id="skin-wrapper">
        <div id="jp_container_1" class="jp-audio">
          <div class="jp-gui jp-interface">
            <div class="jp-progress" role="slider" tabindex="0" aria-label="Position dans le morceau" aria-valuemin="0" aria-valuemax="0" aria-valuenow="0" aria-valuetext="00:00">
              <div class="jp-seek-bar">
                <div class="jp-play-bar"></div>
              </div>
            </div>
            <ul class="jp-controls">
              <li>
                <a href="#" role="button" class="jp-play" tabindex="1">play</a>
              </li>
              <li>
                <a href="#" role="button" class="jp-pause" tabindex="1">pause</a>
              </li>
              <li>
                <?php if ($sf_request->getParameter('random') == '1'): ?>
                  <a href="#" role="button" aria-pressed="true" id="random">random</a>
                <?php else: ?>
                  <a href="#" role="button" aria-pressed="false" id="random" class="not">random</a>
                <?php endif; ?>
              </li>
            </ul>
            <p class="enchainer mobile">
              <?php if ($post_previous): ?>
                <a data-nav="prev" title="<?php echo sprintf('%s - %s', $post_previous->track_author, $post_previous->track_title) ?>" href="<?php echo url_for(sprintf('@post_show?slug=%s&%s', $post_previous->slug, $sf_data->getRaw('common_query_string'))) ?>">Précédent</a>
              <?php endif; ?>
              <?php if ($post_next): ?>
                <a data-nav="next" title="<?php echo sprintf('%s - %s', $post_next->track_author, $post_next->track_title) ?>" href="<?php echo url_for(sprintf('@post_show?slug=%s&%s', $post_next->slug, $sf_data->getRaw('common_query_string'))) ?>">Suivant</a>
              <?php endif; ?>
            </p>
            <div class="jp-controls-wrapper">
              <?php // Pas de libellé visible, par choix : le nom n'existe que pour les lecteurs d'écran. ?>
              <div class="jp-reglage">
                <input type="range" class="jp-volume-bar" aria-label="Volume" min="0" max="1" step="0.01" value="0.8">
              </div>
              <div class="jp-reglage">
                <input type="range" class="jp-pitch-bar" aria-label="Vitesse" min="0.5" max="1.5" step="0.01" value="1">
                <div class="jp-pitch-value">x1.00</div>
              </div>
              <div class="jp-time-holder">
                <div class="jp-duration"></div>
                <div class="jp-current-time"></div>
              </div>
            </div>
          </div>
        </div><!-- .jp-audio -->
      </div><!-- .wrapper -->

      <p class="author">
        <span title="Posté le <?php echo strftime('%d/%m/%Y', $post->getDateTimeObject('created_at')->getTimestamp()) ?> à <?php echo $post->getDateTimeObject('created_at')->format('H:i') ?>">Contribué par</span> : <a rel="author" href="<?php echo url_for('@homepage?c=' . $post->getSfGuardUser()->username) ?>" title="Écouter la playlist de <?php echo $post->getContributorDisplayName() ?>"><?php echo $post->getContributorDisplayName() ?></a><br />
        <a id="download" href="<?php echo $post->getTrackUrl() ?>" data-postid="<?php echo $post->id ?>">Télécharger</a>
        <?php if ($post->buy_url): ?>
          / <a href="<?php echo $post->buy_url ?>" title="Soutenez l'artiste !">Acheter</a>
        <?php endif ?>
      </p>
    </div>
    <!-- grid-70 -->

    <div class="nav-r">
      <p>
        <?php if ($post_next): ?>
          <a data-nav="next" title="<?php echo sprintf('%s - %s', $post_next->track_author, $post_next->track_title) ?>" href="<?php echo url_for(sprintf('@post_show?slug=%s&%s', $post_next->slug, $sf_data->getRaw('common_query_string'))) ?>">
            <img src="<?php echo $sf_request->getRelativeUrlRoot() ?>/theme/<?php echo sfConfig::get('app_theme', 'musiqueapproximative') ?>/images/right4.svg">
          </a>
        <?php endif; ?>
      </p>
    </div>
  </article>
</section>