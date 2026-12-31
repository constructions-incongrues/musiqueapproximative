<?php

/**
 * restActions : chaque méthode Subsonic appelée directement, sans routage ni filtres.
 *
 * `restActionsTest.php`, côté fonctionnel, vérifie la même API à travers HTTP. Ici, on
 * vérifie ce que rend chaque méthode, cas d'erreur compris.
 */

require_once dirname(__FILE__).'/../../bootstrap/action.php';

$t = new lime_test(59);

sfConfig::set('app_theme', 'musiqueapproximative');
sfConfig::set('app_urls_tracks', '//localhost/tracks');

/** Appelle une méthode Subsonic en JSON et rend le contenu de l'enveloppe. */
function subsonic($method, array $parameters = array())
{
  list($view, $action) = run_action('rest', 'index', $parameters + array('method' => $method, 'f' => 'json'));
  $body = json_decode($action->getResponse()->getContent(), true);

  return $body['subsonic-response'];
}

/** Rend le code d'erreur Subsonic, ou null si la méthode a réussi. */
function subsonic_error($method, array $parameters = array())
{
  $body = subsonic($method, $parameters);

  return 'failed' === $body['status'] ? $body['error']['code'] : null;
}

/** Appelle une méthode qui redirige et rend l'adresse visée. */
function subsonic_location($method, array $parameters)
{
  list($view, $action) = run_action('rest', 'index', $parameters + array('method' => $method));
  $response = $action->getResponse();

  return array($view, $response->getStatusCode(), $response->getHttpHeader('Location'));
}

function pluck(array $rows, $key)
{
  $values = array();
  foreach ($rows as $row)
  {
    $values[] = $row[$key];
  }

  return $values;
}

$t->diag('Formats de réponse');

list($view, $action) = run_action('rest', 'index', array('method' => 'ping'));
$xml = simplexml_load_string($action->getResponse()->getContent());
$t->is((string) $xml['status'], 'ok', 'sans format, la réponse est en XML');
$t->is($action->getResponse()->getHttpHeader('Cache-Control'), 'no-store', 'aucune réponse n\'est mise en cache');

list($view, $action) = run_action('rest', 'index', array('method' => 'ping', 'f' => 'json', 'callback' => 'suite'));
$t->like($action->getResponse()->getContent(), '/^suite\(\{.*\}\);$/', 'un « callback » bascule le JSON en JSONP');

list($view, $action) = run_action('rest', 'index', array('method' => 'ping', 'f' => 'jsonp', 'callback' => 'alert(1)//'));
$t->like($action->getResponse()->getContent(), '/^callback\(/', 'un « callback » qui n\'est pas un nom est remplacé');

$t->is(subsonic_error('methodeInconnue'), 70, 'une méthode inconnue répond l\'erreur 70');

$t->diag('Méthodes fixes');

$body = subsonic('getLicense');
$t->is($body['license']['valid'], true, 'la licence est valide');
$body = subsonic('getMusicFolders');
$t->is($body['musicFolders']['musicFolder'][0]['name'], 'Musique Approximative', 'il y a un seul dossier');
$body = subsonic('getUser', array('u' => 'zoe'));
$t->is(array($body['user']['username'], $body['user']['adminRole']), array('zoe', false), 'l\'utilisateur n\'est jamais administrateur');

foreach (array(
  'getStarred' => 'starred', 'getStarred2' => 'starred2', 'getGenres' => 'genres',
  'getNowPlaying' => 'nowPlaying', 'getVideos' => 'videos',
) as $method => $container)
{
  $body = subsonic($method);
  $t->ok('ok' === $body['status'] && empty($body[$container]), sprintf('%s répond vide, sans erreur', $method));
}
$t->is(subsonic_error('scrobble'), null, 'scrobble est accepté sans effet');

foreach (array('star', 'unstar', 'createPlaylist', 'updatePlaylist', 'deletePlaylist') as $method)
{
  $t->is(subsonic_error($method), 50, sprintf('%s est refusé : le serveur est en lecture seule', $method));
}

$t->diag('Albums : un album est un mois de publication');

$body = subsonic('getAlbumList2');
$t->is(pluck($body['albumList2']['album'], 'year'), array(2024, 2024, 2024), 'chaque mois publié donne un album');
$ids = pluck($body['albumList2']['album'], 'id');

$body = subsonic('getAlbumList2', array('type' => 'byYear'));
$t->is(pluck($body['albumList2']['album'], 'id'), array_reverse($ids), 'le tri par année part du plus ancien');

$body = subsonic('getAlbumList2', array('type' => 'newest', 'size' => 1, 'offset' => 1));
$t->is(pluck($body['albumList2']['album'], 'id'), array($ids[1]), 'la taille et le décalage sont respectés');

$body = subsonic('getAlbumList2', array('size' => 0));
$t->is(count($body['albumList2']['album']), 3, 'une taille nulle retombe sur la taille par défaut');

$body = subsonic('getAlbumList2', array('type' => 'random'));
$drawn = pluck($body['albumList2']['album'], 'id');
sort($drawn);
$sorted = $ids;
sort($sorted);
$t->is($drawn, $sorted, 'le tirage rend les mêmes albums, dans un autre ordre');

$body = subsonic('getAlbumList');
$t->ok(isset($body['albumList']) && !isset($body['albumList2']), 'l\'ancien nom change seulement le conteneur');

$body = subsonic('getAlbum', array('id' => SubsonicId::forAlbum('2024-06')));
$t->is(pluck($body['album']['song'], 'track'), array(1, 2, 3), 'les morceaux d\'un album sont numérotés');
$t->is($body['album']['song'][0]['title'], 'Rock & Roll', 'ils suivent l\'ordre de publication');
$t->is($body['album']['duration'], 485, 'la durée de l\'album est la somme des morceaux');

$t->is(subsonic_error('getAlbum'), 10, 'getAlbum sans identifiant répond l\'erreur 10');
$t->is(subsonic_error('getAlbum', array('id' => 'nimporte')), 70, 'un identifiant illisible répond l\'erreur 70');
$t->is(subsonic_error('getAlbum', array('id' => SubsonicId::forAlbum('1999-01'))), 70, 'un mois sans morceau répond l\'erreur 70');

$t->diag('Artistes');

$body = subsonic('getArtists');
$index = $body['artists']['index'];
$t->is(pluck($index, 'name'), array('A', 'C', 'S'), 'les artistes sont rangés par initiale');
$t->is($index[2]['artist'][0]['albumCount'], 2, 'un artiste présent sur deux mois a deux albums');

$body = subsonic('getArtist', array('id' => SubsonicId::forArtist('Sigur Rós')));
$t->is($body['artist']['name'], 'Sigur Rós', 'l\'artiste est retrouvé, accents compris');
$t->is(count($body['artist']['album']), 2, 'l\'artiste porte ses deux albums');
$t->is(subsonic_error('getArtist', array('id' => 'nimporte')), 70, 'un identifiant illisible répond l\'erreur 70');
$t->is(subsonic_error('getArtist', array('id' => SubsonicId::forArtist('Fantôme'))), 70, 'un artiste sans morceau publié répond l\'erreur 70');

$t->diag('Morceaux');

$body = subsonic('getSong', array('id' => SubsonicId::forSong(2)));
$t->is($body['song']['title'], 'A < B', 'getSong rend le morceau demandé');
$t->is(subsonic_error('getSong', array('id' => 'nimporte')), 70, 'un identifiant illisible répond l\'erreur 70');
$t->is(subsonic_error('getSong', array('id' => SubsonicId::forSong(4))), 70, 'un morceau retiré répond l\'erreur 70');

$body = subsonic('getRandomSongs', array('size' => 2));
$t->is(count($body['randomSongs']['song']), 2, 'le tirage respecte la taille demandée');

$t->diag('Fichiers et pochettes');

$t->is(
  subsonic_location('stream', array('id' => SubsonicId::forSong(1))),
  array(sfView::NONE, 302, 'http://localhost/tracks/un%20titre.mp3'),
  'stream redirige vers le fichier'
);
$t->is(
  subsonic_location('download', array('id' => SubsonicId::forSong(1))),
  subsonic_location('stream', array('id' => SubsonicId::forSong(1))),
  'download fait la même chose que stream'
);

$webDir = sfConfig::get('sf_web_dir');
$temporary = sys_get_temp_dir().'/musiqueapproximative_pochettes_'.uniqid();
mkdir($temporary.'/avatars', 0777, true);
touch($temporary.'/avatars/1.png');
sfConfig::set('sf_web_dir', $temporary);

foreach (array(
  'la pochette d\'un morceau est son avatar' => array(SubsonicId::forSongCover(1), '#/avatars/1\.png$#'),
  'sans avatar, la pochette est le logo du thème' => array(SubsonicId::forSongCover(2), '#/theme/musiqueapproximative/images/logo_500\.png$#'),
  'la pochette d\'un album est l\'avatar d\'un de ses morceaux' => array(SubsonicId::forAlbumCover('2024-06'), '#/avatars/1\.png$#'),
  'un mois sans morceau retombe sur le logo' => array(SubsonicId::forAlbumCover('1999-01'), '#/logo_500\.png$#'),
) as $message => $case)
{
  list($view, $code, $location) = subsonic_location('getCoverArt', array('id' => $case[0]));
  $t->like($location, $case[1], $message);
}

sfConfig::set('sf_web_dir', $webDir);
unlink($temporary.'/avatars/1.png');
rmdir($temporary.'/avatars');
rmdir($temporary);

$t->is(subsonic_error('getCoverArt', array('id' => 'nimporte')), 70, 'un identifiant illisible répond l\'erreur 70');
$t->is(subsonic_error('getCoverArt', array('id' => SubsonicId::forSongCover(4))), 70, 'la pochette d\'un morceau retiré ne se devine pas');

$t->diag('Recherche');

$body = subsonic('search3', array('query' => 'sigur'));
$t->is(pluck($body['searchResult3']['artist'], 'name'), array('Sigur Rós'), 'la recherche trouve l\'artiste');
$t->is(pluck($body['searchResult3']['song'], 'title'), array('Rock & Roll', 'Ancien'), 'la recherche trouve ses morceaux, du plus récent au plus ancien');
$t->ok(empty($body['searchResult3']['album']), 'la recherche ne rend jamais d\'album');

$body = subsonic('search3', array('songCount' => 1, 'songOffset' => 1, 'artistCount' => 1, 'artistOffset' => 1));
$t->is(pluck($body['searchResult3']['song'], 'title'), array('A < B'), 'une recherche vide parcourt les morceaux par pages');
$t->is(pluck($body['searchResult3']['artist'], 'name'), array('Carol Solo'), 'elle parcourt aussi les artistes par pages');

$body = subsonic('search2', array('query' => 'sigur'));
$t->ok(isset($body['searchResult2']) && !isset($body['searchResult3']), 'l\'ancien nom change seulement le conteneur');

$t->diag('Playlists : une playlist est un contributeur');

$body = subsonic('getPlaylists');
$t->is(pluck($body['playlists']['playlist'], 'songCount'), array(3, 1, 1), 'chaque contributeur a sa playlist');

$body = subsonic('getPlaylist', array('id' => SubsonicId::forPlaylist('bob')));
$t->is(pluck($body['playlist']['entry'], 'title'), array('A < B'), 'une playlist porte les morceaux du contributeur');
$t->is(subsonic_error('getPlaylist', array('id' => 'nimporte')), 70, 'un identifiant illisible répond l\'erreur 70');
$t->is(subsonic_error('getPlaylist', array('id' => SubsonicId::forPlaylist('personne'))), 70, 'un contributeur inconnu répond l\'erreur 70');
