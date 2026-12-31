<?php use_helper('Text') ?>

<?php slot('browse') ?>
<p>
  Parcourir :
  <a href="<?php echo url_for('@post_list') ?>">tous les morceaux</a>
</p>
<?php end_slot() ?>

<?php slot('formats_head') ?>
<?php foreach ($formats as $name => $format): ?>
  <link rel="alternate" type="<?php echo $format['contentType'] ?>" href="<?php echo url_for(sprintf('@post_list?c=%s&q=%s&format=%s', $sf_request->getParameter('c'), $sf_request->getParameter('q'), $name)) ?>" />
<?php endforeach; ?>
<?php end_slot() ?>

<?php slot('formats_footer') ?>
<h2>Servez-vous !</h2>
<p>Cette playlist est aussi disponible aux formats suivants :
<?php foreach ($formats as $name => $format): ?>
  <?php if ($format['display']): ?>
  <a href="<?php echo url_for(sprintf('@post_list?c=%s&q=%s&format=%s', $sf_request->getParameter('c'), $sf_request->getParameter('q'), $name)) ?>" title="<?php echo $format['contentType'] ?> <?php if ($format['about']): ?> (<?php echo $format['about'] ?>) <?php endif ?>"><?php echo $name ?></a> 
  <?php endif ?>
<?php endforeach; ?>
  <?php if ($sf_request->getParameter('c') && !$sf_request->getParameter('q')): ?>
  <a href="<?php echo url_for('@post_feed?contributor='.urlencode($sf_request->getParameter('c'))) ?>" title="S'abonner aux morceaux de ce contributeur (application/rss+xml)">rss</a>
  <?php endif ?>
</p>
<br />
<br />
<?php end_slot() ?>

<section class="all-tracks">
    <div class="grid-100">
<?php if ($sf_request->getParameter('q')): ?>
        <?php $q = htmlspecialchars((string) $sf_request->getParameter('q'), ENT_QUOTES, 'UTF-8', false) ?>
        <h1>
<?php if (!count($posts)): ?>
          Rien trouvé pour « <?php echo $q ?> »
<?php else: ?>
          <?php echo count($posts) ?> <?php echo count($posts) > 1 ? 'morceaux' : 'morceau' ?> pour « <?php echo $q ?> »
<?php endif ?>
        </h1>
<?php elseif (!count($posts)): ?>
        <h1>Aucun morceau ici</h1>
<?php endif ?>
<?php if ($suggestion): ?>
        <p class="suggestion"><a href="<?php echo url_for('@post_show?slug='.$suggestion->slug) ?>">Écouter un morceau au hasard</a></p>
<?php endif ?>
<?php if (count($posts)): ?>
        <p class="formats">
        Autre formats : 
<?php foreach ($formats as $name => $format): ?>
  <?php if ($format['display']): ?>
          <a href="<?php echo url_for(sprintf('@post_list?c=%s&q=%s&format=%s', $sf_request->getParameter('c'), $sf_request->getParameter('q'), $name)) ?>" title="<?php echo $format['contentType'] ?> <?php if ($format['about']): ?> (<?php echo $format['about'] ?>) <?php endif ?>"><?php echo $name ?></a> 
  <?php endif ?>
<?php endforeach; ?>
  <?php if ($sf_request->getParameter('c') && !$sf_request->getParameter('q')): ?>
          <a href="<?php echo url_for('@post_feed?contributor='.urlencode($sf_request->getParameter('c'))) ?>" title="S'abonner aux morceaux de ce contributeur (application/rss+xml)">rss</a>
  <?php endif ?>
        </p>
        <div class="grid-50">
            <ul>
<?php $i = 0; ?>
<?php foreach ($posts as $post): ?>
                <li>
<?php if ($sf_request->hasParameter('c')): ?>
                    <a title="#<?php echo $post->id ?>" href="<?php echo url_for('@post_show?slug='.$post->slug) ?>?c=<?php echo $sf_request->getParameter('c') ?>" class="all-tracks-l">
<?php else: ?>
                    <a title="#<?php echo $post->id ?>" href="<?php echo url_for('@post_show?slug='.$post->slug) ?>" class="all-tracks-l">
<?php endif; ?>
                      <span><?php echo $post->track_author ?> 
                        <span>- 
                          <span><?php echo $post->track_title ?> 
                            <span>(<?php echo $post->getContributorDisplayName() ?>)</span>
                          </span>
                        </span>
                      </span>
                    </a>
                </li>
<?php $i++; ?>
<?php if ($i == count($posts) / 2): ?>
            </ul>
        </div>
        <div class="grid-50">
            <ul>
<?php endif; ?>
<?php endforeach; ?>
            </ul>
        </div>
<?php endif ?>
    </div>
</section>
