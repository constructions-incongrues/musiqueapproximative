<?php

/**
 * Les fichiers de configuration des desastres respectent leurs schemas JSON.
 *
 * Seul l'editeur lisait ces schemas (ADR-0005, validation) : une cle mal ecrite passait
 * la CI. Ce test les applique a chaque fichier, lu par `sfYaml`, le parseur du site.
 *
 * La seconde moitie prouve que le controle sait refuser. Sans elle, un verificateur
 * casse rendrait tout vert.
 */

require_once dirname(__FILE__).'/../../bootstrap/unit.php';
require_once dirname(__FILE__).'/../../lib/JsonSchemaChecker.class.php';

$config = realpath(dirname(__FILE__).'/../../../apps/frontend/config');

$checker = function ($name) use ($config) {
  $schema = json_decode(file_get_contents($config.'/desastres/schemas/'.$name.'.schema.json'), true);
  if (!is_array($schema))
  {
    throw new RuntimeException(sprintf('schema illisible : %s', $name));
  }

  return new JsonSchemaChecker($schema);
};

// `.yaml` compris : un fichier a l'extension inattendue ne doit pas echapper au controle.
$files = array(
  'desastres-main' => array($config.'/desastres.yml'),
  'regles'         => glob($config.'/desastres/regles/*.{yml,yaml}', GLOB_BRACE),
  'recettes'       => glob($config.'/desastres/recettes/*.{yml,yaml}', GLOB_BRACE),
);

$refused = array(
  'regle sans `trigger`' => array('regles', "regles:\n  - query: query.title == 'a'\n    recettes: [bleu]"),
  'regle portant une cle inconnue' => array('regles', "regles:\n  - {query: a, recettes: [bleu], trigger: bleu, probabilite: 0.5}"),
  'probabilite superieure a 1' => array('regles', "regles:\n  - {query: a, recettes: [bleu], trigger: bleu, probability: 7}"),
  'declencheur hors du motif' => array('regles', "regles:\n  - {query: a, recettes: [bleu], trigger: Mon-Bleu}"),
  'regle sans aucune recette' => array('regles', "regles:\n  - {query: a, recettes: [], trigger: bleu}"),
  'recette sans `enabled`' => array('recettes', "recettes:\n  bleu: {desastre: bleu}"),
  '`enabled` ecrit entre guillemets' => array('recettes', "recettes:\n  bleu: {desastre: bleu, enabled: 'true'}"),
  'plage de vitesse a trois bornes' => array('recettes', "recettes:\n  voix: {desastre: tts, enabled: true, options: {rate: [0.5, 1, 2]}}"),
  'extension d image inconnue' => array('recettes', "recettes:\n  sale: {desastre: sale, enabled: true, options: {imageExtension: bmp}}"),
  'adresse de redirection relative' => array('recettes', "recettes:\n  spooky: {desastre: redirect, enabled: true, options: {url: /ici}}"),
  'import hors du dossier des regles' => array('desastres-main', "imports:\n  regles: [ailleurs/regles.yml]"),
  'fichier principal vide de sens' => array('desastres-main', "autre: {}"),
);

$t = new lime_test(count($files, COUNT_RECURSIVE) + count($refused) + 1);

$t->diag('Chaque fichier respecte son schema');

foreach ($files as $name => $paths)
{
  // Une assertion par famille : un dossier vide ou deplace rendrait le reste vert a vide.
  $t->ok(count($paths) > 0, sprintf('%s : %d fichier(s) trouve(s)', $name, count($paths)));

  foreach ($paths as $path)
  {
    try
    {
      $errors = $checker($name)->check(sfYaml::load($path));
    }
    catch (InvalidArgumentException $e)
    {
      // YAML illisible, ou schema employant un mot-cle que le verificateur ignore.
      $errors = array($e->getMessage());
    }

    $t->is_deeply($errors, array(), substr($path, strlen($config) + 1).' est conforme'.($errors ? ' — '.implode(' ; ', $errors) : ''));
  }
}

$t->diag('Un fichier non conforme est refuse');

foreach ($refused as $label => $case)
{
  $errors = $checker($case[0])->check(sfYaml::load($case[1]));
  $t->is(count($errors), 1, $label.' — '.implode(' ; ', $errors));
}

$t->diag('Un schema que le verificateur ne sait pas lire est refuse');

try
{
  $unsupported = new JsonSchemaChecker(array('type' => 'string', 'maxLength' => 3));
  $unsupported->check('abcd');
  $t->fail('un mot-cle non pris en charge leve une exception');
}
catch (InvalidArgumentException $e)
{
  $t->pass('un mot-cle non pris en charge leve une exception');
}
