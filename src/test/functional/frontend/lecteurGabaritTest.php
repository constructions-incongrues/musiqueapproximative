<?php

/**
 * Ce que le lecteur attend du gabarit.
 *
 * `lecteur.js` remplace `#page` et garde l'element audio, qui doit donc vivre dehors. Rien
 * en PHP ne l'execute : ce fichier verifie les points d'accroche, dont l'absence couperait
 * la musique sans qu'aucune page ne tombe en erreur.
 *
 * @see openspec/specs/ecoute-continue/spec.md
 */

include dirname(__FILE__).'/../../bootstrap/functional.php';
require_once dirname(__FILE__).'/../../bootstrap/database.php';

$browser = new sfTestFunctional(new sfBrowser(), new lime_test(24));
$t = $browser->test();

subsonic_load_fixtures();

$corps = function ($adresse) use ($browser) {
  $browser->get($adresse);

  return $browser->getResponse()->getContent();
};

$t->diag('Page de morceau');
$morceau = $corps('/post/sigur-ros-rock-roll');

$t->like($morceau, '#<div id="page"[^>]*>.*<section class="content".*<audio id="lecteur-audio"#s', 'l element audio suit la zone remplacee');
$zone = substr($morceau, strpos($morceau, '<div id="page"'), strpos($morceau, '<section class="contributors"') - strpos($morceau, '<div id="page"'));
$t->unlike($zone, '#<audio#', 'et ne s y trouve pas');
$t->like($morceau, '#data-track-url="[^"]*/tracks/un%20titre\.mp3"#', 'la piste est annoncee');
$t->like($morceau, '#data-track-label="[^"]*Rock &amp; Roll"#', 'le libelle est echappe une seule fois');
$t->like($morceau, '#data-nav="prev"#', 'le lien precedent est nomme');
$t->like($morceau, '#<div id="formats">#', 'les liens de format sont remplacables');
$t->like($morceau, '#<p id="ecoute-en-cours" hidden>#', 'le bandeau est cache au depart');
$t->unlike($morceau, '#jquery|jplayer\.min#i', 'ni jQuery ni jPlayer');
$t->ok(strpos($morceau, 'shared/desastres.js') < strpos($morceau, 'javascripts/lecteur.js'), 'les desastres sont charges avant le lecteur');

$t->like($morceau, '#<input type="range" class="jp-volume-bar" aria-label="Volume"#', 'le volume est un curseur, nomme sans libelle visible');
$t->like($morceau, '#<input type="range" class="jp-pitch-bar" aria-label="Vitesse"#', 'la vitesse aussi');
$t->like($morceau, '#class="jp-progress" role="slider" tabindex="0" aria-label="#', 'la barre de progression s atteint au clavier');
$t->like($morceau, '#aria-pressed="false" id="random"#', 'le mode aleatoire annonce son etat');
$t->like($morceau, '#lecteur\.js\?v=[^"]*-\d+"#', 'l adresse du lecteur change avec le fichier');

$t->diag('Liste');
$liste = $corps('/posts');
$t->like($liste, '#<div id="page".*<audio id="lecteur-audio"#s', 'la liste porte les memes accroches');
$t->unlike($liste, '#data-track-url#', 'et n annonce aucune piste');

$accueil = '#<p class="site"><a href="/[^"]*">#';
$t->like($morceau, $accueil, 'le nom du site ramene a l accueil depuis un morceau');
$t->like($liste, $accueil, 'et depuis la liste');

$t->diag('Recherche sans resultat');
$vide = $corps('/posts?q='.rawurlencode('zzqqxx<b>'));
$t->like($vide, '#Rien trouvé pour « zzqqxx&lt;b&gt; »#', 'la page le dit, terme echappe une seule fois');
$t->like($vide, '#class="suggestion"><a href="[^"]*/post/[^"]+"#', 'et propose un morceau');
$t->unlike($liste, '#class="suggestion"#', 'une liste garnie ne propose rien');

$t->diag('Les parametres de l adresse ne deviennent pas du script');
$hostile = $corps('/post/sigur-ros-rock-roll?random=1;alert(1)&play=1;alert(2)&c=%22%3E%3Cb%3E');
$t->like($hostile, '#data-autoplay="0"\s+data-random="0"\s+data-contributor="&quot;&gt;&lt;b&gt;"#', 'nombres mal formes ignores, texte echappe');
$scripts = implode('', preg_match_all('#<script[^>]*>(.*?)</script>#s', $hostile, $m) ? $m[1] : array());
$t->unlike($scripts, '#alert\(#', 'aucun parametre dans un script');
$t->unlike($hostile, '#window\.random#', 'les variables globales ont disparu');
