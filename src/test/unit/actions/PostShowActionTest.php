<?php

/**
 * postActions : la page d'un morceau, sa version par empreinte et sa fiche oEmbed.
 */

require_once dirname(__FILE__).'/../../bootstrap/action.php';

$t = new lime_test(45);

sfConfig::set('app_title', 'Musique Approximative');
sfConfig::set('app_theme', 'musiqueapproximative');
sfConfig::set('app_urls_tracks', '//localhost/tracks');
sfConfig::set('app_url_root', 'https://www.musiqueapproximative.net');

// 1 sur 1 : le logo abîmé sort à coup sûr.
sfConfig::set('app_glitch_divisor', 1);

$t->diag('executeShow() : un morceau publié');

list($view, $action) = run_action('post', 'show', array('slug' => 'acdc-a-b'));
$response = $action->getResponse();
$metas = $response->getMetas();

$t->is($view, sfView::SUCCESS, 'la page rend le gabarit habituel');
$t->is($action->post->slug, 'acdc-a-b', 'le morceau demandé est passé au gabarit');
$t->is($action->posts_count, 5, 'seuls les cinq morceaux publiés sont comptés');
$t->is($action->post_previous->slug, 'sigur-ros-rock-roll', 'le morceau précédent est le plus proche dans le temps');
$t->is($action->post_next->slug, 'carol-sans-profil', 'le morceau suivant est le plus proche dans le temps');
$t->is($action->contributor->username, 'bob', 'le contributeur est passé au gabarit');
$t->is($action->common_query_string, 'random=0', 'les liens gardent le réglage « random »');
$t->is(array_keys($action->formats), array('json'), 'la page n\'annonce que le format JSON');
$t->is(html_entity_decode($response->getTitle()), 'AC/DC - A < B | Musique Approximative', 'le titre nomme l\'artiste, le morceau et le site');
$t->is(html_entity_decode($metas['og:description']), 'Deuxieme morceau de juin', 'la description vient du message, sans balise');
$t->is($metas['og:audio'], 'https://localhost/tracks/caf%C3%A9%20%26%20the%20beat.mp3', 'l\'adresse audio est absolue et encodée');
$t->is($metas['og:audio:type'], 'audio/mpeg', 'le type audio suit l\'extension du fichier');
$t->like($metas['og:video'], '#^https://.*/post/acdc-a-b\?embed$#', 'le lecteur embarqué est annoncé en HTTPS');
$t->like($metas['og:image'], '#^https://gliche\.constructions-incongrues\.net/glitch\?seed=2&#', 'le logo abîmé est tiré avec l\'identifiant du morceau');

$t->diag('executeShow() : les variantes de la page');

sfConfig::set('app_theme', 'noel');
list($view, $action) = run_action('post', 'show', array('slug' => 'acdc-a-b', 'c' => 'bob', 'embed' => '', 'random' => 1));
$metas = $action->getResponse()->getMetas();

$t->is($view, 'Embed', '« embed » choisit le gabarit du lecteur');
$t->is($action->common_query_string, 'random=1&c=bob', 'les liens gardent aussi le contributeur');
$t->like($action->getResponse()->getTitle(), '#\| Playlist de Bob \|#', 'le titre nomme la playlist du contributeur');
$t->like($metas['og:image'], '#/theme/noel/images/logo_500\.png$#', 'un autre thème garde son propre logo');
$t->ok(!$action->post_next, 'Bob n\'a pas d\'autre morceau après celui-ci');
sfConfig::set('app_theme', 'musiqueapproximative');

$t->diag('Type MIME et adresses');

$mime = new ReflectionMethod('postActions', 'getTrackMimeType');
$mime->setAccessible(true);
$t->is($mime->invoke($action, 'a.FLAC'), 'audio/flac', 'l\'extension est lue sans tenir compte de la casse');
$t->is($mime->invoke($action, 'a.inconnu'), 'audio/mpeg', 'une extension inconnue passe pour du MP3');

$t->diag('executeShow() : un morceau absent ou non publié');

$exception = catch_exception(function () {
  run_action('post', 'show', array('slug' => 'fantome-retire'));
});
$t->isa_ok($exception, 'sfError404Exception', 'un morceau retiré donne la page 404 habituelle');

foreach (array('json' => 'application/json', 'xspf' => 'application/xspf+xml', 'max' => 'application/maxmsp+text') as $format => $type)
{
  list($view, $action) = run_action('post', 'show', array('slug' => 'nulle-part', 'format' => $format));
  $t->is(
    array($view, $action->getResponse()->getStatusCode(), strtok($action->getResponse()->getContentType(), ';')),
    array(sfView::NONE, 404, $type),
    sprintf('au format %s, l\'erreur 404 garde le type demandé', $format)
  );
}

$body = json_decode($action->getResponse()->getContent(), true);
$t->like($body['errors'][0]['detail'], '/nulle-part/', 'le corps de l\'erreur nomme le morceau demandé');

$t->diag('executeMd5()');

list($view, $action, $output) = run_action('post', 'md5', array('md5sum' => str_repeat('a', 32)));
$document = json_decode($output, true);
$t->is($view, sfView::NONE, 'aucun gabarit n\'est rendu');
$t->is($document['posts'][0]['id'], 'sigur-ros-rock-roll', 'l\'empreinte retrouve son morceau');
$t->is($action->getResponse()->getContentType(), 'application/json', 'la réponse est du JSON');

list($view, $action, $output) = run_action('post', 'md5', array('md5sum' => str_repeat('d', 32)));
$t->is($action->getResponse()->getStatusCode(), 404, 'l\'empreinte d\'un morceau retiré ne répond pas');
$t->is($output, '', 'rien d\'autre que l\'erreur n\'est écrit');

list($view, $action) = run_action('post', 'md5', array('md5sum' => 'pas une empreinte'));
$t->like($action->getResponse()->getContent(), '/ne porte pas une empreinte MD5/', 'une empreinte mal formée est expliquée');

$t->diag('executeOembed()');

list($view, $action) = run_action('post', 'oembed', array('url' => 'http://localhost/post/sigur-ros-rock-roll'));
$data = json_decode($action->data, true);
$t->is($view, sfView::SUCCESS, 'le format par défaut est servi');
$t->is($action->getResponse()->getContentType(), 'application/json+oembed', 'le format par défaut est le JSON');
$t->is($data['title'], 'Sigur Rós - Rock & Roll', 'le titre nomme l\'artiste et le morceau');
$t->is(array($data['width'], $data['height']), array(510, 220), 'les dimensions sont celles du lecteur');
$t->like($data['html'], '#src="[^"]+/post/sigur-ros-rock-roll\?embed"#', 'le cadre pointe le lecteur embarqué');

list($view, $action) = run_action('post', 'oembed', array('url' => 'http://localhost/post/sigur-ros-rock-roll', 'format' => 'xml'));
$xml = simplexml_load_string($action->data);
$t->is(strtok($action->getResponse()->getContentType(), ';'), 'text/xml+oembed', 'le format XML est servi sur demande');
$t->is($xml ? array((string) $xml->type, (string) $xml->title, (string) $xml->html) : null, array('rich', $data['title'], $data['html']), 'le XML porte les mêmes champs, accents et esperluette compris');

list($view, $action) = run_action('post', 'oembed', array('url' => 'http://localhost/post/sigur-ros-rock-roll', 'format' => 'yaml'));
$t->is(array($view, $action->getResponse()->getStatusCode()), array(sfView::NONE, 501), 'un format inconnu répond 501');

list($view, $action) = run_action('post', 'oembed', array('url' => 'http://localhost/post/nulle-part', 'format' => 'json'));
$t->is(array($view, $action->getResponse()->getStatusCode()), array(sfView::NONE, 404), 'un morceau absent répond 404 en JSON');

$exception = catch_exception(function () {
  run_action('post', 'oembed', array('url' => 'http://localhost/post/nulle-part'));
});
$t->isa_ok($exception, 'sfError404Exception', 'sans format, un morceau absent donne la page 404 habituelle');

$t->diag('executeEncodage()');

list($view, $action, $output) = run_action('post', 'encodage');
$verdict = json_decode($output, true);
$t->is($verdict['encodage_constate'], 'utf8mb4', 'la connexion de test est en utf8mb4');
$t->is($verdict['verdict'], 'conforme', 'le verdict suit l\'encodage constaté');
$t->like($action->getResponse()->getHttpHeader('Cache-Control'), '/no-store/', 'la vérification n\'est jamais mise en cache');
