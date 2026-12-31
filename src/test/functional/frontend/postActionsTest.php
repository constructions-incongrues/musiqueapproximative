<?php

// Remplace le stub genere par symfony, qui interrogeait /post/index — une
// route qui n'a jamais existe dans ce projet — et ne verifiait donc rien.

include(dirname(__FILE__).'/../../bootstrap/functional.php');
require_once dirname(__FILE__).'/../../bootstrap/database.php';

$browser = new sfTestFunctional(new sfBrowser(), new lime_test(24));
$t = $browser->test();

$t->diag('La home redirige vers le dernier post publie');

$browser->get('/');
$t->is($browser->getResponse()->getStatusCode(), 302, 'la home redirige');
$t->like($browser->getResponse()->getHttpHeader('Location'), '#/post/#', 'elle redirige vers un post');

$t->diag('La liste des posts');

$browser->get('/posts');
$t->is($browser->getResponse()->getStatusCode(), 200, '/posts repond');

$browser->get('/posts?format=json');
$t->is($browser->getResponse()->getStatusCode(), 200, '/posts?format=json repond');
$t->like($browser->getResponse()->getContentType(), '#^application/json#', 'la liste JSON est servie en application/json, comme la spec l exige');

$t->diag('Un post publie est servi, un post invisible ne l est pas');

$browser->get('/post/sigur-ros-rock-roll');
$t->is($browser->getResponse()->getStatusCode(), 200, 'un post visible est servi');

// Les fixtures portent quatre posts invisibles, chacun pour une raison
// differente. Aucun ne doit etre atteignable par son slug.
foreach (array('fantome-retire' => 'hors ligne', 'fantome-demain' => 'date dans le futur') as $slug => $raison)
{
  $browser->get('/post/'.$slug);
  $t->is($browser->getResponse()->getStatusCode(), 404, sprintf('post %s : 404', $raison));
}

$t->diag('Le flux RSS');

$browser->get('/posts/feed');
$t->is($browser->getResponse()->getStatusCode(), 200, 'le flux repond');

$contenu = $browser->getResponse()->getContent();
$t->ok(false !== strpos($contenu, '<enclosure'), 'le flux porte des enclosures');
$t->ok(false === strpos($contenu, '/tracks/un titre.mp3'), 'les URL de morceaux sont encodees, pas brutes');
$t->ok(false !== strpos($contenu, 'un%20titre.mp3'), 'l espace est encode en %20 et non en +');

$t->diag('Le flux RSS d un contributeur');

$browser->get('/posts/feed?contributor=alice');
$flux = simplexml_load_string($browser->getResponse()->getContent());
$t->is((string) $flux->channel->title, 'La playlist de Alice | Musique Approximative', 'le flux porte le nom d affichage du contributeur');
$t->like((string) $flux->channel->link, '#/posts\?c=alice$#', 'le flux renvoie a la liste du contributeur');
$t->is(count($flux->channel->item), 3, 'le flux ne porte que ses morceaux visibles');

$browser->get('/posts/feed?contributor=carol');
$flux = simplexml_load_string($browser->getResponse()->getContent());
$t->is((string) $flux->channel->title, 'La playlist de carol | Musique Approximative', 'sans profil, le flux porte le nom d utilisateur');

// Le nom vient de la requete quand aucun morceau ne correspond.
$browser->get('/posts/feed?contributor='.urlencode('a & <b>'));
$flux = simplexml_load_string($browser->getResponse()->getContent());
$t->ok(false !== $flux, 'un nom inconnu contenant du balisage laisse le XML valide');
$t->is((string) $flux->channel->title, 'La playlist de a & <b> | Musique Approximative', 'il est echappe, pas interprete');

$browser->get('/posts/feed');
$flux = simplexml_load_string($browser->getResponse()->getContent());
$t->is((string) $flux->channel->title, 'Musique Approximative', 'le flux general garde le titre du site');

$t->diag('Les pages d un contributeur annoncent son flux');

$lien = '/posts/feed?contributor=alice';
$browser->get('/posts?c=alice');
$contenu = $browser->getResponse()->getContent();
$t->like($contenu, '#<link type="application/rss\+xml"[^>]+'.preg_quote($lien, '#').'"#', 'la liste declare le flux en en-tete');
$t->like($contenu, '#<a href="[^"]*'.preg_quote($lien, '#').'"[^>]*>rss</a>#', 'la liste porte un lien visible');

$browser->get('/post/sigur-ros-rock-roll?c=alice');
$t->like($browser->getResponse()->getContent(), '#<link type="application/rss\+xml"[^>]+'.preg_quote($lien, '#').'"#', 'la page d un morceau ecoute dans sa playlist aussi');

$browser->get('/posts');
$t->unlike($browser->getResponse()->getContent(), '#posts/feed\?contributor=#', 'la liste generale n annonce aucun flux de contributeur');

$browser->get('/posts?c=alice&q=rock');
$t->unlike($browser->getResponse()->getContent(), '#posts/feed\?contributor=#', 'une recherche non plus');
