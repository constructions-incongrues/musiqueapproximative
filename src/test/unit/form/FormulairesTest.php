<?php

/**
 * Formulaires de l'administration : ce qu'ils demandent, et le nom des fichiers reçus.
 */

require_once dirname(__FILE__).'/../../bootstrap/database.php';

$t = new lime_test(17);

$t->diag('PostForm');

$form = new PostForm();

foreach (array('created_at', 'updated_at', 'slug', 'contributor_id') as $field)
{
  $t->ok(!isset($form[$field]), sprintf('« %s » est rempli par le site, pas par le formulaire', $field));
}

$validators = $form->getValidatorSchema();
$t->isa_ok($validators['track_filename'], 'sfValidatorFile', 'le morceau est un fichier envoyé');
$t->is($validators['track_filename']->getOption('mime_types'), array('audio/mpeg', 'application/octet-stream'), 'seuls des types audio sont acceptés');
$t->is($validators['track_filename']->getOption('path'), sfConfig::get('sf_web_dir').'/tracks', 'le fichier est rangé dans web/tracks');
$t->ok($validators['track_filename']->getOption('required'), 'un nouveau morceau exige un fichier');
$t->ok($validators['is_unique']->getOption('required'), 'un nouveau morceau exige la vérification d\'unicité');

$form = new PostForm(Doctrine_Core::getTable('Post')->find(1));
$validators = $form->getValidatorSchema();
$t->ok(!$validators['track_filename']->getOption('required'), 'modifier un morceau n\'exige pas de renvoyer le fichier');
$t->ok(!$validators['is_unique']->getOption('required'), 'modifier un morceau n\'exige pas la vérification d\'unicité');

$t->diag('maGuardUserAdminForm');

$user = Doctrine_Core::getTable('sfGuardUser')->findOneByUsername('alice');
$form = new maGuardUserAdminForm($user);
$defaults = $form->getDefaults();
$t->is($defaults['profile']['display_name'], 'Alice', 'le profil se modifie avec le compte');
$t->isa_ok(UserProfileTable::getInstance(), 'UserProfileTable', 'la table des profils est accessible');

$t->diag('maValidatedFile');

// FILTER_SANITIZE_STRING est dépréciée depuis PHP 8.1 ; ce test porte sur le nom rendu.
$level = error_reporting(error_reporting() & ~E_DEPRECATED);

foreach (array(
  'simple.mp3'          => 'simple.mp3',
  "l'été & moi.mp3"     => 'l t - moi.mp3',
  'dossier\\a.mp3'      => 'dossier a.mp3',
  '<b>gras</b>.mp3'     => 'gras.mp3',
) as $original => $expected)
{
  $file = new maValidatedFile($original, 'audio/mpeg', '/tmp/inexistant', 0);
  $t->is($file->generateFilename(), $expected, sprintf('« %s » devient « %s »', $original, $expected));
}

error_reporting($level);
