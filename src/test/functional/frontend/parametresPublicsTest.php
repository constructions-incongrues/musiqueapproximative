<?php

/**
 * Ce que devient un paramètre mal formé sur les adresses publiques (ADR-0005, validation).
 *
 * Deux garanties :
 *   - une valeur refusée ne produit jamais d'erreur d'exécution, et la réponse est celle
 *     d'une demande sans ce paramètre ;
 *   - aucune action et aucun gabarit ne lit un paramètre sans validateur déclaré.
 */

include dirname(__FILE__).'/../../bootstrap/functional.php';
require_once dirname(__FILE__).'/../../bootstrap/database.php';

$morceau = '/post/sigur-ros-rock-roll';
$oembed  = '/oembed?url='.$morceau;

// Demande mal formée => demande équivalente, sans le paramètre refusé.
$equivalences = array(
  '/?c[]=alice'                          => '/',
  '/?c=%80'                              => '/',
  $morceau.'?format[]=json'              => $morceau,
  $morceau.'?format=inconnu'             => $morceau,
  $morceau.'?embed[]=x'                  => $morceau,
  $morceau.'?embed=inconnu'              => $morceau,
  $morceau.'?random[]=1'                 => $morceau,
  $morceau.'?random=x'                   => $morceau,
  $morceau.'?play=%00'                   => $morceau,
  $morceau.'?c[]=alice'                  => $morceau,
  '/posts?format=json&q[]=a'             => '/posts?format=json',
  '/posts?format=json&q=%80'             => '/posts?format=json',
  '/posts?format=json&q=%00'             => '/posts?format=json',
  '/posts?format=json&c[]=alice'         => '/posts?format=json',
  '/posts?format=json&artist[]=x'        => '/posts?format=json',
  '/posts?format=json&title[]=x'         => '/posts?format=json',
  '/posts/next?current=1&c[]=alice'      => '/posts/next?current=1',
  $oembed.'&format[]=xml'                => $oembed,
  $oembed.'&callback[]=f'                => $oembed,
  $oembed.'&callback=f(1)'               => $oembed,
  '/rest/ping?f[]=json'                  => '/rest/ping',
  '/rest/ping?f=json&callback[]=f'       => '/rest/ping?f=json',
  '/rest/getUser?f=json&u=%80'           => '/rest/getUser?f=json',
  '/rest/getUser?u[]=bob'                => '/rest/getUser',
  '/rest/getAlbumList2?type[]=byYear'    => '/rest/getAlbumList2',
  '/rest/getAlbumList2?size[]=1'         => '/rest/getAlbumList2',
  '/rest/getAlbumList2?offset=1x'        => '/rest/getAlbumList2',
  '/rest/getAlbum?id[]=al-2024-06'       => '/rest/getAlbum',
  '/rest/search3?query[]=a'              => '/rest/search3',
  '/rest/search3?songCount=1x'           => '/rest/search3',
);

// Désigne un morceau de travers : une ressource absente, jamais une panne.
$introuvables = array(
  '/post/%80?format=json',
  '/post/%00',
  '/post/md5/pas-une-empreinte',
  '/post/md5/%80',
  '/posts/next?current[]=1',
  '/posts/next?current=1x',
  '/posts/prev?current[]=2',
  '/posts/prev?current=99999999999999999999',
  '/oembed',
  '/oembed?url[]=x',
);

$sources = array(
  'post' => array_merge(
    glob(sfConfig::get('sf_app_module_dir').'/post/actions/*.php'),
    glob(sfConfig::get('sf_app_module_dir').'/post/templates/*.php'),
    glob(sfConfig::get('sf_app_template_dir').'/*.php')
  ),
  'rest' => glob(sfConfig::get('sf_app_module_dir').'/rest/actions/*.php'),
);

$t = new lime_test(2 * count($equivalences) + 4 + count($introuvables) + 3 + count($sources));

/**
 * Rend array(statut, corps).
 *
 * Une page HTML porte des tirages au sort (désastres, logo) et sa propre adresse. On n'en
 * garde que ce qui dépend des paramètres : les réglages du lecteur et la navigation.
 */
function parametres_demander($adresse)
{
  $browser = new sfBrowser();

  // sfBrowser laisse remonter les Error de PHP au lieu d'en faire une réponse 500.
  try
  {
    $browser->get($adresse);
  }
  catch (Throwable $erreur)
  {
    return array(500, get_class($erreur).' : '.$erreur->getMessage());
  }

  $corps = $browser->getResponse()->getContent();

  if (false !== strpos($corps, 'data-nav='))
  {
    preg_match_all('/data-(?:autoplay|random|contributor)="[^"]*"|<a data-nav=[^>]*>/', $corps, $reperes);
    $corps = implode("\n", $reperes[0]);
  }

  return array($browser->getResponse()->getStatusCode(), $corps);
}

// Le premier rendu Markdown d'un processus émet des avertissements dans le corps : voir
// l'en-tête de representationJsonTest.php.
parametres_demander('/posts');
parametres_demander($morceau);

$t->diag('Une valeur mal formée est ignorée');

foreach ($equivalences as $malFormee => $equivalente)
{
  list($statut, $corps) = parametres_demander($malFormee);
  list($statutAttendu, $corpsAttendu) = parametres_demander($equivalente);

  $t->is($statut, $statutAttendu, sprintf('%s : même statut que %s', $malFormee, $equivalente));
  $t->ok($corps === $corpsAttendu, sprintf('%s : même corps que %s', $malFormee, $equivalente));
}

foreach (array('0', '-1', 'x', '2x') as $count)
{
  list($statut, $corps) = parametres_demander('/posts/feed?count='.$count);
  $t->is(array($statut, substr_count($corps, '<item>')), array(200, 5),
    sprintf('/posts/feed?count=%s : le volume par défaut est servi', $count));
}

$t->diag('Un morceau désigné de travers est absent');

foreach ($introuvables as $adresse)
{
  list($statut) = parametres_demander($adresse);
  $t->is($statut, 404, sprintf('%s : 404', $adresse));
}

$t->diag('Une valeur bien formée passe');

list(, $corps) = parametres_demander($oembed.'&callback=jQuery.cb_1');
$t->is(strpos(ltrim($corps), 'jQuery.cb_1('), 0, 'callback pointé : conservé');

list(, $corps) = parametres_demander('/posts/feed?count=2');
$t->is(substr_count($corps, '<item>'), 2, 'count=2 : deux morceaux');

list(, $corps) = parametres_demander($morceau.'?embed=');
$t->like($corps, '/<div class="musiqueapproximative">/', "?embed : le gabarit d'embarquement est servi");

$t->diag('Tout paramètre lu a son validateur');

foreach ($sources as $module => $fichiers)
{
  $browser = new sfBrowser();
  $browser->get('post' === $module ? '/posts' : '/rest/ping');
  $action = $browser->getContext()->getActionStack()->getLastEntry()->getActionInstance();
  $methode = new ReflectionMethod($action, 'getParameterValidators');
  $methode->setAccessible(true);
  $declares = array_keys($methode->invoke($action));

  $lus = array();
  foreach ($fichiers as $fichier)
  {
    $source = file_get_contents($fichier);
    // Accès directs, puis lectures par les aides du module rest, qui reçoivent le nom.
    preg_match_all('/(?:get|has)(?:Request)?Parameter\(\s*\'(\w+)\'/', $source, $directs);
    preg_match_all('/(?:requireParameter|boundedSize|offset)\(\$request, \'(\w+)\'/', $source, $aides);
    $lus = array_merge($lus, $directs[1], $aides[1]);
  }

  $t->is(array_values(array_diff(array_unique($lus), $declares)), array(),
    sprintf('module %s : aucun paramètre lu sans validateur', $module));
}
