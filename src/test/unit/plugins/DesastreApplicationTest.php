<?php

/**
 * sfDesastreManager : ce qu'une page reçoit quand un désastre s'applique.
 *
 * `DesastreConfigTest.php` couvre le choix des recettes. Ici, on regarde la réponse,
 * l'attribut transmis au filtre et la ligne écrite au journal.
 */

require_once dirname(__FILE__).'/../../bootstrap/action.php';
sfContext::getInstance()->getConfiguration()->loadHelpers('Desastre');

$t = new lime_test(28);

$context = sfContext::getInstance();
$user = $context->getUser();
$fixtures = dirname(__FILE__).'/../../fixtures/desastres';

$logDir = sfConfig::get('sf_log_dir');
$temporary = sys_get_temp_dir().'/musiqueapproximative_desastres_'.uniqid();
mkdir($temporary);
sfConfig::set('sf_log_dir', $temporary);
$journal = $temporary.'/'.sfDesastreManager::JOURNAL;

function last_entry($journal)
{
  $lines = file($journal, FILE_IGNORE_NEW_LINES);

  return json_decode(end($lines), true);
}

$t->diag('Un désastre s\'applique');

$config = array(
  'regles' => array(
    array('query' => 'query.artist == abba', 'recettes' => array('neige', 'eteinte', 'absente')),
    array('query' => 'false', 'recettes' => array('pluie'), 'trigger' => 'mouille'),
    array('recettes' => array('pluie')),
  ),
  'recettes' => array(
    'neige'   => array('desastre' => 'neige', 'options' => array('vitesse' => 3)),
    'pluie'   => array('desastre' => 'pluie'),
    'eteinte' => array('desastre' => 'eteinte', 'enabled' => false),
  ),
);

$manager = new sfDesastreManager($config);
$request = prepare_request();
$manager->applyToRequest($request, $context->getResponse(), array('artist' => 'abba'), '/desastres', $temporary, $context);

$t->is($context->getResponse()->getHttpHeader('X-Desastre'), 'neige', 'l\'en-tête nomme la seule recette active');
$t->like($user->getAttribute('desastre_options_js'), '#window\.DesastreOptions = \{"neige":\{"vitesse":3\}\};#', 'les options sont données au JavaScript');
$t->like($user->getAttribute('desastre_options_css'), '#--desastre-neige-vitesse: 3;#', 'les options sont données au CSS');
$t->is($user->getAttribute('desastre_warnings_js'), null, 'aucun avertissement sans import manquant');
$t->is($manager->getDernierReleve(), array(
  array('recette' => 'neige', 'mode' => 'tire', 'trigger' => null),
), 'le relevé retient que la recette a été tirée');

$entry = last_entry($journal);
$t->is($entry['recettes'], $manager->getDernierReleve(), 'le journal reprend le relevé');
$t->ok(array_key_exists('uri', $entry) && isset($entry['date']), 'le journal situe la page et l\'heure');

$t->diag('Un désastre forcé par l\'adresse');

$request = prepare_request(array('mouille' => '1'));
$manager->applyToRequest($request, $context->getResponse(), array(), '/desastres', $temporary, $context);
$releve = $manager->getDernierReleve();
$t->is($releve[0]['mode'], 'force', 'le relevé distingue une application forcée d\'un tirage');
$t->is($user->getAttribute('desastre_options_css'), '', 'sans option, aucun CSS n\'est produit');

$t->diag('Aucun désastre');

$request = prepare_request();
$manager->applyToRequest($request, $context->getResponse(), array(), '/desastres', $temporary, $context);
$t->is($context->getResponse()->getHttpHeader('X-Desastre'), 'aucun', 'l\'absence de désastre est déclarée');
$entry = last_entry($journal);
$t->is($entry['recettes'], array(), 'l\'absence de désastre est journalisée');

sfConfig::set('sf_log_dir', $temporary.'/absent');
$size = filesize($journal);
$manager->applyToRequest($request, $context->getResponse());
clearstatcache();
$t->is(filesize($journal), $size, 'sans répertoire de journaux, la page est servie sans rien écrire');
sfConfig::set('sf_log_dir', $temporary);

$t->diag('Configuration incomplète');

// Le gestionnaire signale l'import manquant par error_log().
ini_set('error_log', $temporary.'/php.log');
$manager = new sfDesastreManager($fixtures.'/import-casse/desastres.yml');
$manager->applyToRequest($request, $context->getResponse(), array(), '/desastres', $temporary, $context);
$t->like($user->getAttribute('desastre_warnings_js'), '#console\.warn\(.*1 import#', 'un import manquant est signalé dans la console');

$manager = new sfDesastreManager(array('recettes' => array()));
$t->is($manager->findRecettes($request), array(), 'sans règle, aucune recette n\'est retenue');
$t->isa_ok($manager->getRuleEngine(), 'sfDesastreRuleEngine', 'le moteur de règles est accessible');
$exception = catch_exception(function () use ($manager) {
  $manager->loadConfig('/nulle/part.yml');
});
$t->isa_ok($exception, 'sfException', 'charger un fichier absent est une erreur');

$response = new sfWebResponse($context->getEventDispatcher(), array('send_http_headers' => false));
$manager->applyRecettesToResponse($response, array(array('name' => 'sans-desastre')), '/desastres', $temporary);
$t->is($response->getJavascripts(), array(), 'une recette qui ne nomme pas de désastre est ignorée');

$t->diag('Le filtre qui écrit dans la page');

class FakeFilterChain
{
  public $calls = 0;

  public function execute()
  {
    $this->calls++;
  }
}

/** Passe un contenu dans le filtre et rend ce qui en sort. */
function filtered($content, $type = 'text/html')
{
  $context = sfContext::getInstance();
  $response = new sfWebResponse($context->getEventDispatcher(), array('send_http_headers' => false));
  $response->setContentType($type);
  $response->setContent($content);
  $context->setResponse($response);

  $filter = new sfDesastreFilter($context);
  $filter->execute(new FakeFilterChain());

  return $response->getContent();
}

$page = '<html><head></head><body></body></html>';
$user->setAttribute('desastre_options_js', '<script>options</script>');
$user->setAttribute('desastre_options_css', '<style>options</style>');
$user->setAttribute('desastre_warnings_js', '<script>alerte</script>');

$t->is(
  filtered($page),
  "<html><head><style>options</style>\n<script>options</script>\n<script>alerte</script>\n</head><body></body></html>",
  'CSS, options et avertissements sont écrits avant </head>'
);
$t->is(filtered('{"a":"</head>"}', 'application/json'), '{"a":"</head>"}', 'une réponse JSON n\'est pas touchée');
$t->is(filtered(''), '', 'une réponse vide reste vide');
$t->is(filtered('<p>fragment</p>'), '<p>fragment</p>', 'un fragment sans </head> n\'est pas touché');

$user->getAttributeHolder()->clear();
$t->is(filtered($page), $page, 'sans désastre, la page n\'est pas touchée');

$t->diag('Les raccourcis du greffon');

$t->ok(desastre_rule_matches('query.a == 1', array('a' => 1)), 'desastre_rule_matches() évalue une règle');
$recettes = get_desastre_recettes(array('marqueur' => 'oui'), $fixtures.'/complet/desastres.yml');
$t->is(count($recettes), 2, 'get_desastre_recettes() lit la configuration donnée');
$t->is(get_desastre_recettes(array(), '/nulle/part.yml'), array(), 'get_desastre_recettes() rend une liste vide sans configuration');
$t->ok(is_array(get_desastre_recettes()), 'get_desastre_recettes() lit la configuration du site par défaut');

$request = prepare_request(array('marqueur' => 'oui'));
apply_desastre($request, $context->getResponse(), array(), $fixtures.'/complet/desastres.yml');
$t->is($context->getResponse()->getHttpHeader('X-Desastre'), 'premiere,seconde', 'apply_desastre() applique la configuration donnée');

$request = prepare_request();
apply_desastre($request, $context->getResponse(), array(), '/nulle/part.yml');
$t->is($context->getResponse()->getHttpHeader('X-Desastre'), null, 'apply_desastre() ne fait rien sans configuration');

sfConfig::set('sf_log_dir', $logDir);
array_map('unlink', glob($temporary.'/*'));
rmdir($temporary);
