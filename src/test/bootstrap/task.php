<?php

/**
 * Bootstrap des tests unitaires de tâches.
 *
 * La tâche reçoit la configuration de test déjà ouverte par `database.php`. Elle ne lit
 * donc jamais l'option `--env`, dont le défaut est « dev » ou « prod » selon la tâche.
 *
 * Usage dans un test :
 *
 *   require_once dirname(__FILE__).'/../../bootstrap/task.php';
 *
 *   list($code, $log) = run_task('musiqueapproximativeScanTracksTask', array(), array('limit' => 1));
 */

require_once dirname(__FILE__).'/database.php';

/**
 * @return array le code de sortie, puis tout ce que la tâche a écrit
 */
function run_task($class, array $arguments = array(), array $options = array())
{
  $dispatcher = new sfEventDispatcher();
  $log = array();

  $dispatcher->connect('command.log', function (sfEvent $event) use (&$log) {
    foreach ($event->getParameters() as $key => $message)
    {
      if (is_int($key))
      {
        $log[] = $message;
      }
    }
  });

  $task = new $class($dispatcher, new sfFormatter(500));
  $task->setConfiguration(ProjectConfiguration::getActive());

  ob_start();

  try
  {
    $code = $task->run($arguments, $options);
  }
  finally
  {
    $log[] = ob_get_clean();
  }

  return array($code, implode("\n", $log));
}

/** Exécute une tâche et rend le message de l'exception levée, ou null. */
function task_failure($class, array $arguments = array(), array $options = array())
{
  try
  {
    run_task($class, $arguments, $options);
  }
  catch (Exception $exception)
  {
    return $exception->getMessage();
  }

  return null;
}
