<?php

/**
 * Les tâches qui relisent le catalogue : durées et tailles, empreintes, index de recherche.
 */

require_once dirname(__FILE__).'/../../bootstrap/task.php';

$t = new lime_test(18);

$connection = Doctrine_Manager::getInstance()->getCurrentConnection();
$table = Doctrine_Core::getTable('Post');

$t->diag('scan-tracks');

$webDir = sfConfig::get('sf_web_dir');
$temporary = sys_get_temp_dir().'/musiqueapproximative_taches_'.uniqid();
mkdir($temporary.'/tracks', 0777, true);
sfConfig::set('sf_web_dir', $temporary);

list($code, $log) = run_task('musiqueapproximativeScanTracksTask');
$t->like($log, '/1 post\(s\) a traiter/', 'seul le morceau sans durée est relu');
$t->like($log, '/fichier introuvable : .*ancien\.mp3/', 'un fichier absent est nommé');
$t->like($log, '/0 renseigne\(s\), 0 inchange\(s\), 1 fichier\(s\) manquant\(s\), 0 erreur\(s\) \(sur 1\)/', 'un fichier absent n\'interrompt pas la tâche');

file_put_contents($temporary.'/tracks/ancien.mp3', 'pas un vrai mp3');
list($code, $log) = run_task('musiqueapproximativeScanTracksTask');
$t->like($log, '/1 renseigne\(s\)/', 'un fichier arrivé après coup est rattrapé');
$t->is((int) $connection->fetchOne('SELECT track_size FROM post WHERE id = 3'), 15, 'la taille est enregistrée');

run_task('musiqueapproximativeScanTracksTask');
$t->is((int) $connection->fetchOne('SELECT track_size FROM post WHERE id = 3'), 15, 'une seconde passe garde la même taille');

list($code, $log) = run_task('musiqueapproximativeScanTracksTask', array(), array('force' => true, 'limit' => 2));
$t->like($log, '/2 post\(s\) a traiter/', '« --force » relit tout, « --limit » borne le nombre');

sfConfig::set('sf_web_dir', $webDir);
unlink($temporary.'/tracks/ancien.mp3');
rmdir($temporary.'/tracks');
rmdir($temporary);

$t->diag('rebuild-md5');

list($code, $log) = run_task('musiqueapproximativeRebuildMd5Task');
$t->like($log, '/int\(0\)/', 'aucune empreinte ne manque dans les fixtures');

// La tâche lit web/tracks sans passer par sf_web_dir : le fichier de test va donc là.
$tracks = sfConfig::get('sf_root_dir').'/web/tracks';
$created = !is_dir($tracks);
if ($created)
{
  mkdir($tracks);
}
$filename = 'test-'.uniqid().'.mp3';
file_put_contents($tracks.'/'.$filename, 'contenu');
$connection->execute('UPDATE post SET track_md5 = "", track_filename = ? WHERE id = 3', array($filename));

list($code, $log) = run_task('musiqueapproximativeRebuildMd5Task');
$t->like($log, '/Ancien/', 'le morceau sans empreinte est annoncé');
$t->is($connection->fetchOne('SELECT track_md5 FROM post WHERE id = 3'), md5('contenu'), 'l\'empreinte est celle du contenu du fichier');

unlink($tracks.'/'.$filename);
if ($created)
{
  rmdir($tracks);
}

$t->diag('reconstruire-index-recherche');

$count = 'SELECT COUNT(*) FROM post_index';
$connection->execute('DELETE FROM post_index');

list($code, $log) = run_task('musiqueapproximativeReconstruireIndexRechercheTask', array(), array('mesurer-seulement' => true));
$t->is($code, 0, 'mesurer réussit');
$t->is((int) $connection->fetchOne($count), 0, '« --mesurer-seulement » n\'écrit rien');

$t->is(count($table->search('juin')), 0, 'sans index, la recherche ne trouve rien');
list($code, $log) = run_task('musiqueapproximativeReconstruireIndexRechercheTask', array(), array('lot' => 2));
$first = (int) $connection->fetchOne($count);
$t->is($code, 0, 'la reconstruction réussit');
$t->ok($first > 0, 'l\'index est rempli');
$t->like($log, '/2 \/ 9 .*4 \/ 9 .*9 \/ 9 /s', 'le catalogue est traité par lots');
$t->is(count($table->search('juin')), 2, 'la recherche retrouve les morceaux par leur message');

run_task('musiqueapproximativeReconstruireIndexRechercheTask');
$t->is((int) $connection->fetchOne($count), $first, 'relancer la tâche donne le même index');
