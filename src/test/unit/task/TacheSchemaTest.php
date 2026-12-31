<?php

/**
 * build-test-schema : la tâche reconstruit la base de test, et ne ment pas sur le résultat.
 *
 * Ce test efface les tables de la base de test, puis les reconstruit par la tâche. Le
 * chargement des fixtures, juste avant, a déjà refusé toute base dont le nom ne se
 * termine pas par « _test ».
 */

require_once dirname(__FILE__).'/../../bootstrap/task.php';

$t = new lime_test(5);

$connection = Doctrine_Manager::getInstance()->getCurrentConnection();

/** La même tâche, face à une base où une table manque. */
class IncompleteSchemaTask extends musiqueapproximativeBuildTestSchemaTask
{
  protected function tablesManquantes()
  {
    return array('post_index');
  }
}

$connection->execute('SET FOREIGN_KEY_CHECKS = 0');
foreach ($connection->fetchColumn('SHOW TABLES') as $table)
{
  $connection->execute(sprintf('DROP TABLE `%s`', $table));
}
$connection->execute('SET FOREIGN_KEY_CHECKS = 1');

$missing = new ReflectionMethod('musiqueapproximativeBuildTestSchemaTask', 'tablesManquantes');
$missing->setAccessible(true);
$task = new musiqueapproximativeBuildTestSchemaTask(new sfEventDispatcher(), new sfFormatter());
$t->is(count($missing->invoke($task)), 5, 'sur une base vide, les cinq tables attendues manquent');

list($code, $log) = run_task('musiqueapproximativeBuildTestSchemaTask', array(), array('env' => 'test'));
$t->is($code, 0, 'la tâche reconstruit le schéma et rend 0');
$t->is($missing->invoke($task), array(), 'aucune table attendue ne manque');

$t->like(
  task_failure('IncompleteSchemaTask', array(), array('env' => 'test')),
  '/schema incomplet.* post_index$/',
  'une table absente fait échouer la tâche, et elle est nommée'
);
$t->like(
  task_failure('musiqueapproximativeBuildTestSchemaTask', array(), array('env' => 'test')),
  '/SQLSTATE/',
  'une erreur inconnue n\'est pas avalée, même si les tables sont là'
);
