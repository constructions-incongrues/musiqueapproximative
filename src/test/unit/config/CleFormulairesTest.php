<?php

/**
 * La clé des formulaires (csrf_secret) n'est jamais écrite dans le dépôt : chaque machine
 * tire la sienne et la garde.
 */

require_once dirname(__FILE__).'/../../bootstrap/unit.php';

$t = new lime_test(9, new lime_output_color());

$dossier = sys_get_temp_dir().'/cle-formulaires-'.getmypid();
mkdir($dossier);
$fichier = $dossier.'/csrf_secret';

$cle = ProjectConfiguration::cleFormulaires($fichier);
$t->like($cle, '/^[0-9a-f]{64}$/', 'la clé compte 32 octets tirés au hasard');
$t->is(ProjectConfiguration::cleFormulaires($fichier), $cle, 'un second appel rend la même clé');
$t->is(fileperms($fichier) & 0777, 0600, 'le fichier n\'est lisible que par son propriétaire');
$t->is(count(glob($dossier.'/*')), 1, 'aucun fichier provisoire ne reste');

unlink($fichier);
$t->isnt(ProjectConfiguration::cleFormulaires($fichier), $cle, 'fichier supprimé : une autre clé est tirée');

file_put_contents($fichier, '');
try
{
  ProjectConfiguration::cleFormulaires($fichier);
  $t->fail('un fichier vide est refusé');
}
catch (sfConfigurationException $e)
{
  $t->pass('un fichier vide est refusé');
}

unlink($fichier);
rmdir($dossier);

$attendue = ProjectConfiguration::cleFormulaires();
$reglages = array();
foreach (array('admin', 'frontend') as $app)
{
  $source = sfConfig::get('sf_root_dir').'/apps/'.$app.'/config/settings.yml';
  $handler = new sfDefineEnvironmentConfigHandler();
  $handler->initialize(array('prefix' => 'sf_'));
  $t->ok(false !== strpos($handler->execute(array($source)), "'sf_csrf_secret' => '".$attendue."'"), $app.' : le réglage prend la clé de la machine');
  $reglages[] = file_get_contents($source);
}
$t->unlike(implode($reglages), '/[0-9a-f]{32}/i', 'aucun settings.yml ne contient de clé');
