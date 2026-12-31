<?php

/**
 * sfDesastreRuleEngine : ce que vaut chaque forme d'expression d'une règle.
 */

require_once dirname(__FILE__).'/../../bootstrap/unit.php';
require_once sfConfig::get('sf_plugins_dir').'/sfDesastrePlugin/lib/sfDesastreRuleEngine.class.php';

$t = new lime_test(37);

$engine = new sfDesastreRuleEngine(
  array('title' => 'Rock Around', 'n' => 5),
  array('date' => array('day' => 14, 'month' => 7))
);

$cases = array(
  'Expressions régulières' => array(
    array('query.title ~ /rock/i', true, 'le drapeau « i » ignore la casse'),
    array('query.title ~ /rock/', false, 'sans drapeau, la casse compte'),
    array('query.title ~ /(rock|jazz) around/i', true, 'les parenthèses d\'une expression régulière lui appartiennent'),
    array('query.absent ~ /.*/', false, 'une variable absente ne correspond à rien'),
  ),
  'Comparaisons' => array(
    array("context.date.day == '14'", true, 'l\'égalité accepte une valeur entre guillemets'),
    array('context.date.day == 15', false, 'l\'égalité refuse une autre valeur'),
    array('query.n != 4', true, '« != » accepte une autre valeur'),
    array('query.n != 5', false, '« != » refuse la même valeur'),
    array('query.n > 4', true, '« > » accepte une valeur plus grande'),
    array('query.n > 5', false, '« > » refuse la valeur elle-même'),
    array('query.n < 6', true, '« < » accepte une valeur plus petite'),
    array('query.n < 5', false, '« < » refuse la valeur elle-même'),
    array('query.n >= 4', true, '« >= » accepte une valeur plus grande'),
    array('query.n >= 5', true, '« >= » accepte la valeur elle-même'),
    array('query.n >= 6', false, '« >= » refuse une valeur plus petite'),
    array('query.n <= 6', true, '« <= » accepte une valeur plus petite'),
    array("query.n <= '5'", true, '« <= » accepte la valeur elle-même'),
    array('query.n <= 4', false, '« <= » refuse une valeur plus grande'),
    array('query.absent != 1', false, 'une variable absente ne se compare pas'),
  ),
  'Opérateurs logiques' => array(
    array('query.n == 1 || query.n == 5', true, '« || » se contente d\'une condition'),
    array('query.n == 1 || query.n == 2', false, '« || » en exige au moins une'),
    array('query.n == 5 && context.date.month == 7', true, '« && » exige les deux conditions'),
    array('query.n == 5 && context.date.month == 8', false, '« && » échoue dès qu\'une manque'),
    array('(query.n == 1 || query.n == 5) && context.date.day == 14', true, 'les parenthèses sont évaluées d\'abord'),
    array('(query.n == 1 || query.n == 2) && context.date.day == 14', false, 'leur échec se propage'),
    array('(query.n == 5)', true, 'des parenthèses seules ne changent rien'),
  ),
  'Valeurs littérales et expressions sans portée' => array(
    array('true', true, '« true » est toujours vrai'),
    array('false', false, '« false » est toujours faux'),
    array('  ', false, 'une expression vide est fausse'),
    array('nimporte quoi', false, 'une expression illisible est fausse'),
    array('title == 5', false, 'une variable sans préfixe est ignorée'),
    array('session.title == 5', false, 'un préfixe inconnu est ignoré'),
  ),
);

foreach ($cases as $title => $rules)
{
  $t->diag($title);

  foreach ($rules as $rule)
  {
    $t->is($engine->evaluate($rule[0]), $rule[1], sprintf('%s : %s', $rule[0], $rule[2]));
  }
}

$t->diag('Contexte');

$engine->setQuery(array('n' => 6));
$t->ok($engine->evaluate('query.n == 6'), '->setQuery() remplace les paramètres');
$engine->setContext(array('date' => array('day' => 1)));
$t->ok($engine->evaluate('context.date.day == 1'), '->setContext() remplace le contexte');
$t->ok(!$engine->evaluate('context.date.month == 7'), '->setContext() ne garde rien de l\'ancien');

$engine = new sfDesastreRuleEngine();
$t->ok($engine->evaluate('context.date.year > 2000'), 'sans contexte donné, la date du jour est utilisée');
$t->ok($engine->evaluate('context.date.weekday < 8'), 'le jour de la semaine est connu');
