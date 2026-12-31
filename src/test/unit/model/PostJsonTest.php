<?php

/**
 * Post::toJson(), et ce que fait l'enregistrement d'un morceau.
 */

require_once dirname(__FILE__).'/../../bootstrap/action.php';

$t = new lime_test(17);

sfConfig::set('app_urls_tracks', '//localhost/tracks');

$context = sfContext::getInstance();
$table = Doctrine_Core::getTable('Post');
$request = prepare_request();

$t->diag('->toJson()');

$document = json_decode($table->find(2)->toJson($request, $context, $table->find(1), $table->find(8)), true);

$t->is($document['id'], 'acdc-a-b', 'l\'identifiant public est le slug');
$t->like($document['href'], '#^http://localhost/.*post/acdc-a-b\?format=json$#', 'le morceau porte sa propre adresse');
$t->is($document['body']['markdown'], 'Deuxieme morceau de juin', 'le message est rendu tel que saisi');
$t->is(trim($document['body']['html']), '<p>Deuxieme morceau de juin</p>', 'le message est aussi rendu en HTML');
$t->is($document['track'], array(
  'href'   => 'http://localhost/tracks/caf%C3%A9%20%26%20the%20beat.mp3',
  'title'  => 'A < B',
  'author' => 'AC/DC',
  'md5'    => str_repeat('b', 32),
), 'le fichier audio est décrit à part');
$t->is($document['contributor'], array(
  'name'         => 'Bob',
  'slug'         => 'bob',
  'href_website' => 'https://bob.example.net',
), 'le contributeur est décrit à part');
$t->like($document['links']['post_previous'], '#/post/sigur-ros-rock-roll\?#', 'le morceau précédent est lié');
$t->like($document['links']['post_next'], '#/post/carol-sans-profil\?#', 'le morceau suivant est lié');
$t->like($document['links']['contributor_playlist'], '#/posts\?c=bob&format=json$#', 'la playlist du contributeur est liée');
$t->is(
  array_intersect(array('is_online', 'svn_revision', 'contributor_id', 'slug', 'track_md5', 'sfGuardUser'), array_keys($document)),
  array(),
  'les champs internes ne sortent pas'
);

$document = json_decode($table->find(2)->toJson($request, $context), true);
$t->ok(
  !isset($document['links']['post_previous']) && !isset($document['links']['post_next']),
  'sans voisin donné, aucun lien de navigation'
);

$t->diag('->save()');

$webDir = sfConfig::get('sf_web_dir');
$cacheDir = sfConfig::get('sf_cache_dir');
$temporary = sys_get_temp_dir().'/musiqueapproximative_save_'.uniqid();
$template = $temporary.'/cache/frontend/test/template';
mkdir($temporary.'/tracks', 0777, true);
mkdir($template, 0777, true);
file_put_contents($temporary.'/tracks/nouveau.mp3', 'pas un vrai mp3');
touch($template.'/page.cache');
sfConfig::set('sf_web_dir', $temporary);
sfConfig::set('sf_cache_dir', $temporary.'/cache');

$post = new Post();
$post->body = 'Un message tout neuf';
$post->track_title = 'Été';
$post->track_author = 'Zoé';
$post->track_filename = 'nouveau.mp3';
$post->publish_on = '2024-07-01 12:00:00';
$post->is_online = true;
$post->contributor_id = 1;
$post->save();

// La purge du cache est lancée sans être attendue.
for ($i = 0; $i < 50 && file_exists($template.'/page.cache'); $i++)
{
  usleep(100000);
}

$t->ok($post->id > 0, 'le morceau est enregistré');
$t->is($post->slug, 'zoe-ete', 'le slug vient de l\'artiste et du titre');
$t->is($post->track_size, 15, 'la taille du fichier est relevée avant l\'écriture');
$t->ok(!file_exists($template.'/page.cache'), 'le cache des pages est vidé');
$t->is($table->getLastPost()->slug, 'zoe-ete', 'le morceau devient le dernier publié');
$found = $table->search('neuf');
$t->is(count($found), 1, 'le message est indexé pour la recherche');

sfConfig::set('sf_web_dir', $webDir);
sfConfig::set('sf_cache_dir', $cacheDir);
unlink($temporary.'/tracks/nouveau.mp3');
rmdir($temporary.'/tracks');
rmdir($template);
rmdir($temporary.'/cache/frontend/test');
rmdir($temporary.'/cache/frontend');
rmdir($temporary.'/cache');
rmdir($temporary);
