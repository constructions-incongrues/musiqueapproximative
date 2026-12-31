<?php

/**
 * postActions : l'accueil, les listes, le flux RSS et la navigation entre morceaux.
 */

require_once dirname(__FILE__).'/../../bootstrap/action.php';

$t = new lime_test(45);

sfConfig::set('app_title', 'Musique Approximative');
sfConfig::set('app_theme', 'musiqueapproximative');
sfConfig::set('app_urls_tracks', '//localhost/tracks');
sfConfig::set('app_url_root', null);
sfConfig::set('app_glitch_divisor', 1);

function slugs($posts)
{
  $slugs = array();
  foreach ($posts as $post)
  {
    $slugs[] = $post->slug;
  }

  return $slugs;
}

/** Appelle l'accueil, qui redirige toujours, et rend l'adresse visée. */
function home_target(array $parameters)
{
  $exception = catch_exception(function () use ($parameters) {
    run_action('post', 'home', $parameters);
  });

  return $exception instanceof sfStopException
    ? sfContext::getInstance()->getResponse()->getHttpHeader('Location')
    : $exception;
}

$t->diag('executeHome()');

$t->like(home_target(array()), '#/post/carol-sans-profil$#', 'l\'accueil mène au dernier morceau publié');
$t->like(home_target(array('c' => 'bob')), '#/post/acdc-a-b\?c=bob$#', 'l\'accueil d\'un contributeur mène à son dernier morceau');
$t->isa_ok(home_target(array('c' => 'personne')), 'sfError404Exception', 'un contributeur inconnu donne une page 404');

$t->diag('executeList()');

list($view, $action) = run_action('post', 'list');
$t->is(
  slugs($action->posts),
  array('carol-sans-profil', 'acdc-a-b', 'sigur-ros-rock-roll', 'sigur-ros-ancien', 'anonyme'),
  'la liste rend les morceaux publiés, du plus récent au plus ancien'
);
$t->is($action->list_title, null, 'la liste complète n\'a pas de titre');
$t->is($action->suggestion, null, 'une liste pleine ne suggère rien');
$t->is(array_keys($action->formats), array('json', 'max', 'xspf'), 'la liste annonce ses trois formats');

list($view, $action) = run_action('post', 'list', array('c' => 'alice'));
$t->is(count($action->posts), 3, 'la liste d\'un contributeur ne rend que ses morceaux');
$t->is($action->list_title, 'alice a posté 3 morceau(x) à ce jour', 'le titre donne le compte');
$t->is($action->getResponse()->getTitle(), 'La playlist de alice | Musique Approximative', 'le titre de la page nomme la playlist');

list($view, $action) = run_action('post', 'list', array('c' => 'personne'));
$t->is(count($action->posts), 0, 'un contributeur inconnu n\'a aucun morceau');
$t->isa_ok($action->suggestion, 'Post', 'une liste vide suggère un morceau');

list($view, $action) = run_action('post', 'list', array('q' => 'ancien'));
$t->is(slugs($action->posts), array('sigur-ros-ancien'), 'la recherche rend les morceaux trouvés');
$t->is($action->list_title, '1 résultat(s) pour la recherche "ancien" | Musique Approximative', 'le titre rappelle la recherche');

list($view, $action) = run_action('post', 'list', array('format' => 'xspf'));
$t->is($action->getRequest()->getParameter('sf_format'), 'xspf', 'le format demandé choisit le gabarit');
$t->is(strtok($action->getResponse()->getContentType(), ';'), 'application/xspf+xml', 'le format demandé choisit le type de contenu');

$t->diag('executeFeed()');

// strptime() est dépréciée depuis PHP 8.1 ; ce test porte sur le flux, pas sur elle.
$level = error_reporting(error_reporting() & ~E_DEPRECATED);

$webDir = sfConfig::get('sf_web_dir');
$temporary = sys_get_temp_dir().'/musiqueapproximative_flux_'.uniqid();
mkdir($temporary.'/tracks', 0777, true);
file_put_contents($temporary.'/tracks/solo.mp3', 'douze octets');
sfConfig::set('sf_web_dir', $temporary);

list($view, $action) = run_action('post', 'feed');
$items = $action->feed->getItems();
$t->is($action->feed->getTitle(), 'Musique Approximative', 'le flux porte le titre du site');
$t->is(count($items), 5, 'le flux porte les cinq morceaux publiés');
$t->is($items[0]->getTitle(), 'Carol Solo - Solo', 'un élément nomme l\'artiste et le morceau');
$t->is($items[0]->getPubDate(), mktime(12, 0, 0, 6, 20, 2024), 'un élément porte sa date de publication');
$t->is($items[0]->getEnclosure()->getLength(), 12, 'la pièce jointe donne la taille du fichier');
$t->is($items[1]->getEnclosure()->getLength(), 0, 'un fichier absent vaut zéro octet, sans erreur');
$t->is($items[1]->getEnclosure()->getUrl(), 'http://localhost/tracks/caf%C3%A9%20%26%20the%20beat.mp3', 'l\'adresse du fichier est encodée');
$t->like($items[0]->getDescription(), '#gliche\.constructions-incongrues\.net.*Contribué par carol#s', 'la description porte le logo et le contributeur');

sfConfig::set('app_theme', 'noel');
list($view, $action) = run_action('post', 'feed', array('contributor' => 'bob', 'count' => 1));
$items = $action->feed->getItems();
$t->is($action->feed->getTitle(), 'La playlist de Bob | Musique Approximative', 'le flux d\'un contributeur porte son nom');
$t->is(count($items), 1, 'le flux d\'un contributeur ne porte que ses morceaux');
$t->like($items[0]->getDescription(), '#/theme/noel/images/logo_500\.png#', 'un autre thème garde son propre logo');
sfConfig::set('app_theme', 'musiqueapproximative');

list($view, $action) = run_action('post', 'feed', array('contributor' => '<b>'));
$t->is($action->feed->getTitle(), 'La playlist de &lt;b&gt; | Musique Approximative', 'un nom venu de la requête est échappé');

error_reporting($level);
sfConfig::set('sf_web_dir', $webDir);
unlink($temporary.'/tracks/solo.mp3');
rmdir($temporary.'/tracks');
rmdir($temporary);

$t->diag('executeRandom(), executeNext(), executePrev()');

list($view, $action) = run_action('post', 'random', array('c' => 'bob'));
$data = json_decode($action->getResponse()->getContent(), true);
$t->is($data['title'], 'AC/DC - A < B', 'le tirage respecte le contributeur demandé');
$t->like($data['url'], '#/post/acdc-a-b$#', 'le tirage donne l\'adresse du morceau');

foreach (array(
  'next' => array(1, 'acdc-a-b', 8),
  'prev' => array(1, 'sigur-ros-ancien', 9),
) as $name => $case)
{
  list($current, $expected, $last) = $case;

  list($view, $action) = run_action('post', $name, array('current' => $current));
  $data = json_decode($action->getResponse()->getContent(), true);
  $t->like($data['url'], '#/post/'.$expected.'$#', sprintf('%s : le voisin est rendu', $name));
  $t->is($action->getResponse()->getStatusCode(), 200, sprintf('%s : la réponse est un succès', $name));

  foreach (array(
    array(array(), 400, 'sans morceau courant, la demande est mal formée'),
    array(array('current' => 'abc'), 404, 'un morceau courant illisible répond 404'),
    array(array('current' => 999), 404, 'un morceau courant inconnu répond 404'),
    array(array('current' => $last), 404, 'au bout du catalogue, la réponse est 404'),
  ) as $error)
  {
    list($view, $action) = run_action('post', $name, $error[0]);
    $t->is($action->getResponse()->getStatusCode(), $error[1], $name.' : '.$error[2]);
  }
}

$t->diag('postComponents::executeContributors()');

require_once sfConfig::get('sf_app_module_dir').'/post/actions/components.class.php';

// dave n'a jamais posté ; erin n'a qu'un morceau hors ligne.
$connection = Doctrine_Manager::getInstance()->getCurrentConnection();
$connection->exec("INSERT INTO sf_guard_user (id, username, algorithm, salt, password, is_active, is_super_admin, created_at, updated_at) VALUES
  (4, 'dave', 'sha1', 'sel', 'motdepasse', 1, 0, '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
  (5, 'erin', 'sha1', 'sel', 'motdepasse', 1, 0, '2024-01-01 00:00:00', '2024-01-01 00:00:00')");
$connection->exec("INSERT INTO user_profile (id, user_id, display_name, email) VALUES (4, 4, 'Dave', 'dave@example.net'), (5, 5, 'Erin', 'erin@example.net')");
$connection->exec("INSERT INTO post (id, track_title, track_author, track_filename, track_md5, publish_on, is_online, contributor_id, slug, created_at, updated_at) VALUES
  (50, 'Brouillon', 'Erin', 'brouillon.mp3', 'iiiiiiiiiiiiiiiiiiiiiiiiiiiiiiii', '2024-06-01 12:00:00', 0, 5, 'erin-brouillon', '2024-06-01 12:00:00', '2024-06-01 12:00:00')");

$component = new postComponents(sfContext::getInstance(), 'post', 'contributors');
$component->executeContributors(prepare_request());

$names = array();
foreach ($component->contributors as $contributor)
{
  $names[] = $contributor->username;
}
$t->is($names, array('alice', 'bob'), 'seuls les contributeurs actifs qui ont un profil et un morceau en ligne sont rendus, par ordre alphabétique');

$connection->exec('UPDATE post SET is_online = 0 WHERE contributor_id = 2');
sfContext::getInstance()->getConfiguration()->loadHelpers(array('Tag', 'Url'));
$component->executeContributors(prepare_request());
$contributors = $component->contributors;
ob_start();
include sfConfig::get('sf_app_module_dir').'/post/templates/_contributors.php';
$html = ob_get_clean();
$t->like($html, '#Les 1 mélomanes#', 'le titre compte les seuls contributeurs rendus');
$t->is(substr_count($html, '<li>'), 1, 'une liste d\'un seul nom s\'affiche sans erreur');
