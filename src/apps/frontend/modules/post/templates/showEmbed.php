<?php use_helper('Markdown') ?>
<?php decorate_with(false) ?>
<?php sfConfig::set('sf_web_debug', false) ?>
<link rel="stylesheet" href="<?php echo $sf_request->getRelativeUrlRoot() ?>/frontend/assets/stylesheets/polices.css?v=<?php echo sfConfig::get('app_version', 'dev') ?>" type="text/css">
<style>
div.musiqueapproximative {width:500px;border:solid 1px black;background-color: #fff;}
.musiqueapproximative h3 {font-family:'Rambla',  sans-serif;}
.musiqueapproximative h4 {font-family:'Arvo',  sans-serif;font-size: 0.8em}
.musiqueapproximative h3, .musiqueapproximative h4 {background-color:#000;color:#fff;padding:0.3em;margin:0;text-align: center;}
.musiqueapproximative a {color:#fff;text-decoration: underline;}
.musiqueapproximative p a {color:#555050;text-decoration: underline;}
.musiqueapproximative p {padding:0.3em;font-family:'Arvo',  sans-serif;text-align: center;}
</style>
<div class="musiqueapproximative">
	<h3><a title="Voir le morceau sur le site Musique Approximative" href="<?php echo url_for('@post_show?slug='.$post->slug) ?>" target="_blank"><?php echo $post->track_author ?> - <?php echo $post->track_title ?></a></h3>
	<?php echo Markdown($post->body) ?>
	<audio controls="controls" style="width:500px;">
	  <source src="<?php echo $post->getTrackUrl() ?>" />
	</audio>
	<h4>Contribué par <a title="Écouter les autres morceaux contribués par <?php echo $post->getContributorDisplayName() ?>" href="<?php echo url_for('@homepage') ?>?c=<?php echo $post->getSfGuardUser()->username ?>" target="_blank"><?php echo $post->getContributorDisplayName() ?></a> sur <a href="http://www.musiqueapproximative.net">Musique Approximative</a></h4>
</div>
