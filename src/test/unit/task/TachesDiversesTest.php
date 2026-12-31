<?php

/**
 * Les autres tâches : relevé des désastres, logo abîmé, reprise de l'historique Subversion.
 */

require_once dirname(__FILE__).'/../../bootstrap/task.php';

$t = new lime_test(19);

$temporary = sys_get_temp_dir().'/musiqueapproximative_taches_'.uniqid();
mkdir($temporary.'/vide', 0777, true);

$t->diag('desastres-releve');

$config = sfConfig::get('sf_root_dir').'/apps/frontend/config/desastres.yml';
$manager = new sfDesastreManager($config);
$recipes = array_keys(array_replace(array(), $manager->getConfig()['recettes']));
list($drawn, $forced) = $recipes;

$lines = array(
  json_encode(array('recettes' => array(array('recette' => $drawn, 'mode' => 'tire')))),
  json_encode(array('recettes' => array(array('recette' => $drawn, 'mode' => 'tire'), array('recette' => $forced, 'mode' => 'force')))),
  json_encode(array('recettes' => array(array('recette' => 'recette-retiree', 'mode' => 'tire')))),
  json_encode(array('recettes' => array())),
  'une ligne illisible',
);
$journal = $temporary.'/desastres.log';
file_put_contents($journal, implode("\n", $lines)."\n");

list($code, $log) = run_task('musiqueapproximativeDesastresReleveTask', array(), array('journal' => $journal));
$t->like($log, '/4 production\(s\) de page relevee\(s\), dont 1 sans aucune recette/', 'les lignes illisibles ne comptent pas');
$t->like($log, '/^  '.preg_quote($drawn, '/').' +2$/m', 'une recette tirée deux fois est comptée deux fois');
$t->like($log, '/^  '.preg_quote($forced, '/').' +0$/m', 'une application forcée n\'est pas un tirage');
$t->like($log, sprintf('/%d recette\(s\) declaree\(s\), dont %d jamais tiree/', count($recipes), count($recipes) - 1), 'les recettes jamais tirées sont comptées');
$t->like($log, '/recette-retiree : 1 releve/', 'une recette retirée de la configuration est signalée à part');
$t->like($log, '/TIRAGES, pas des visiteurs/', 'la portée du chiffre est écrite à côté de lui');

list($code, $log) = run_task('musiqueapproximativeDesastresReleveTask', array(), array('journal' => $journal, 'forces' => true));
$t->like($log, '/^  '.preg_quote($forced, '/').' +1$/m', '« --forces » compte les applications forcées');

list($code, $log) = run_task('musiqueapproximativeDesastresReleveTask', array(), array('journal' => $temporary.'/absent.log'));
$t->like($log, '/journal introuvable ou illisible/', 'un journal absent est signalé');

list($code, $log) = run_task('musiqueapproximativeDesastresReleveTask', array(), array('journal' => $journal, 'application' => 'admin'));
$t->like($log, '/configuration introuvable/', 'une application sans désastre est signalée');

$t->diag('glitch-logo');

// Aucun appel réseau : le mandataire désigné ici refuse toute connexion.
putenv('https_proxy=http://127.0.0.1:1');
putenv('no_proxy=');
putenv('NO_PROXY=');
$logo = sfConfig::get('sf_web_dir').'/images/glitched_logo.png';
$before = file_exists($logo) ? md5_file($logo) : null;

list($code, $log) = run_task('musiqueapproximativeGlitchLogoTask', array(), array('amount' => 10, 'seed' => 7));
clearstatcache();
$t->like($log, '/glitch\?amount=10&seed=7&url=https%3A%2F%2F/', 'la force et la graine sont transmises au service');
$t->like($log, '/Error fetching glitched logo \(HTTP 0\)/', 'un service injoignable est signalé');
$t->is($code, 1, 'un service injoignable rend un code d\'échec');
$t->is(file_exists($logo) ? md5_file($logo) : null, $before, 'le logo en place est gardé');

$t->diag('import-svn-log');

$history = $temporary.'/historique.xml';
file_put_contents($history, '<log><logentry revision="1"><author>bertier</author><date>2009-01-01</date><msg>Un</msg></logentry></log>');
$broken = $temporary.'/casse.xml';
file_put_contents($broken, '<log/>');
$empty = $temporary.'/vide';
$count = 'SELECT COUNT(*) FROM post';
$connection = Doctrine_Manager::getInstance()->getCurrentConnection();
$before = $connection->fetchOne($count);

foreach (array(
  'un historique absent est refusé'    => array(array($temporary.'/absent.xml', $empty, $empty), '/^File .* is not readable$/'),
  'une source absente est refusée'     => array(array($history, $temporary.'/absent', $empty), '/^Directory .* is not readable$/'),
  'une cible absente est refusée'      => array(array($history, $empty, $temporary.'/absent'), '/^Directory .* is not readable$/'),
  'un historique vide est refusé'      => array(array($broken, $empty, $empty), '/^Impossible to parse XML/'),
) as $message => $case)
{
  $t->like(task_failure('musiqueapproximativeImportsvnlogTask', $case[0]), $case[1], $message);
}

$t->is(task_failure('musiqueapproximativeImportsvnlogTask', array($history, $empty, $empty)), null, 'un dossier vide passe sans erreur');
$t->is($connection->fetchOne($count), $before, 'et n\'importe rien');

array_map('unlink', array($journal, $history, $broken));
rmdir($empty);
rmdir($temporary);
