<?php

/**
 * L'administration des morceaux : chacun ne voit que les siens, et signe ce qu'il poste.
 */

$app = 'admin';
require_once dirname(__FILE__).'/../../bootstrap/database.php';

$t = new lime_test(6);

$context = sfContext::createInstance($configuration);

// Le contrôleur engendre la classe de base du module avant de charger ses actions.
$context->getConfigCache()->import('modules/post/config/generator.yml', false, true);
require_once sfConfig::get('sf_apps_dir').'/admin/modules/post/actions/actions.class.php';

$bob = Doctrine_Core::getTable('sfGuardUser')->findOneByUsername('bob');
$user = $context->getUser();
$user->signIn($bob);

$action = new postActions($context, 'post', 'index');
$action->preExecute();

$buildQuery = new ReflectionMethod('postActions', 'buildQuery');
$buildQuery->setAccessible(true);

function ids($posts)
{
  $ids = array();
  foreach ($posts as $post)
  {
    $ids[] = (int) $post->id;
  }

  return $ids;
}

$t->diag('La liste');

$t->is(ids($buildQuery->invoke($action)->execute()), array(2), 'un contributeur ne voit que ses morceaux');

$user->addCredential('EditOthersPosts');
$posts = ids($buildQuery->invoke($action)->execute());
$t->is(count($posts), 9, 'avec le droit « EditOthersPosts », il voit tous les morceaux');
$t->is(array($posts[0], $posts[8]), array(5, 9), 'la liste part de la date de publication la plus récente');

$context->getRequest()->setParameter('sort', 'id');
$query = $buildQuery->invoke($action)->getSqlQuery();
$t->unlike($query, '/ORDER BY.*publish_on/', 'un tri demandé remplace le tri par date');

$t->diag('L\'enregistrement');

$form = new PostForm();
$context->getRequest()->setParameter($form->getName(), array('track_title' => 'Sans fichier'));
$processForm = new ReflectionMethod('postActions', 'processForm');
$processForm->setAccessible(true);
$processForm->invoke($action, $context->getRequest(), $form);

$t->is((int) $form->getObject()->contributor_id, 2, 'le morceau est signé par la personne connectée');
$t->ok(!$form->isValid(), 'un formulaire incomplet n\'est pas enregistré');
