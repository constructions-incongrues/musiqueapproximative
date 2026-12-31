<?php

/**
 * Bootstrap des tests unitaires d'actions.
 *
 * Ouvre un contexte symfony sur l'application « frontend », puis laisse le test appeler
 * une action directement : ni routage d'entrée, ni filtres, ni gabarit. C'est ce qui
 * sépare ces tests de ceux de `test/functional/`, qui parcourent toute la chaîne.
 *
 * Usage dans un test :
 *
 *   require_once dirname(__FILE__).'/../../bootstrap/action.php';
 *
 *   list($view, $action) = run_action('post', 'show', array('slug' => 'acdc-a-b'));
 */

$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['SERVER_NAME'] = 'localhost';
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['REQUEST_URI'] = '/index.php/';
$_SERVER['SCRIPT_NAME'] = '/index.php';

require_once dirname(__FILE__).'/database.php';

sfContext::createInstance($configuration);

/**
 * Appelle une action avec une réponse neuve et les seuls paramètres donnés.
 *
 * @return array la vue rendue, l'action, puis ce qu'elle a écrit sur la sortie standard
 */
function run_action($module, $name, array $parameters = array())
{
  $context = sfContext::getInstance();
  $request = prepare_request($parameters);
  $action = create_action($module, $name);
  $method = 'execute'.ucfirst($name);

  // Comme le fait symfony : le contrôle des paramètres vit dans preExecute().
  $context->getActionStack()->addEntry($module, $name, $action);
  $action->preExecute();

  ob_start();

  try
  {
    $view = $action->$method($request);
  }
  finally
  {
    $output = ob_get_clean();
  }

  return array($view, $action, $output);
}

/** Vide la requête et la réponse du contexte, puis pose les paramètres donnés. */
function prepare_request(array $parameters = array())
{
  $context = sfContext::getInstance();
  $context->setResponse(new sfWebResponse($context->getEventDispatcher(), array('send_http_headers' => false)));

  $request = $context->getRequest();
  $request->getParameterHolder()->clear();
  $request->getParameterHolder()->add($parameters);

  return $request;
}

function create_action($module, $name)
{
  $class = $module.'Actions';
  require_once sfConfig::get('sf_app_module_dir').'/'.$module.'/actions/actions.class.php';

  $library = sfConfig::get('sf_app_module_dir').'/'.$module.'/lib';
  foreach ((array) glob($library.'/*.class.php') as $file)
  {
    require_once $file;
  }

  return new $class(sfContext::getInstance(), $module, $name);
}

/** Exécute une fonction et rend l'exception levée, ou null. */
function catch_exception($callback)
{
  try
  {
    $callback();
  }
  catch (Exception $exception)
  {
    return $exception;
  }

  return null;
}
