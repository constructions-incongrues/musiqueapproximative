<?php

/**
 * maRequestParameters : une valeur refusée disparaît de la requête.
 */

require_once dirname(__FILE__).'/../../bootstrap/action.php';

$t = new lime_test(23);

/**
 * Contrôle une valeur et rend les refus, puis la valeur gardée (« absent » si retirée).
 */
function clean_value($validator, $value)
{
  $request = prepare_request(array('p' => $value));
  $rejected = maRequestParameters::clean(sfContext::getInstance(), array('p' => $validator));

  return array($rejected, $request->getParameter('p', 'absent'));
}

$refused = array(array('p'), 'absent');

foreach (array(
  'text()' => array(maRequestParameters::text(), array(
    array('Sigur Rós', 'Sigur Rós', 'un texte accentué est gardé'),
    array(' bords ', ' bords ', 'les espaces du bord sont gardés'),
    array('', '', 'une chaîne vide reste une chaîne vide'),
    array("a\x00", null, 'un octet nul est refusé, même au bord'),
    array("\xE9", null, 'un texte qui n\'est pas en UTF-8 est refusé'),
    array(array('x'), null, 'un tableau est refusé'),
  )),
  'integer()' => array(maRequestParameters::integer(array('min' => 1)), array(
    array('12', 12, 'un nombre est converti en entier'),
    array('0', null, 'une valeur sous le minimum est refusée'),
    array('abc', null, 'un texte est refusé'),
    array('', 'absent', 'une valeur vide est retirée sans être un refus'),
  )),
  'choice()' => array(maRequestParameters::choice(array('json', 'xspf')), array(
    array('json', 'json', 'une valeur prévue est gardée'),
    array('exe', null, 'une valeur imprévue est refusée'),
  )),
  'pattern()' => array(maRequestParameters::pattern('/\A[a-z]+\z/'), array(
    array('abc', 'abc', 'une valeur conforme est gardée'),
    array("abc\n", null, 'un retour à la ligne final est refusé'),
  )),
) as $name => $group)
{
  $t->diag($name);

  foreach ($group[1] as $case)
  {
    $t->is(
      clean_value($group[0], $case[0]),
      null === $case[1] ? $refused : array(array(), $case[1]),
      $case[2]
    );
  }
}

$t->diag('clean()');

$request = prepare_request(array('connu' => "\x00", 'autre' => "\x00"));
$rejected = maRequestParameters::clean(sfContext::getInstance(), array(
  'connu'  => maRequestParameters::text(),
  'absent' => maRequestParameters::text(),
));
$t->is($rejected, array('connu'), 'seul un paramètre déclaré et présent peut être refusé');
$t->ok($request->hasParameter('autre'), 'un paramètre non déclaré n\'est pas touché');

$t->diag('Ce que déclarent les modules');

foreach (array(
  array('post', 'list', 'format', 'exe', false, 'une liste refuse un format inconnu'),
  array('post', 'list', 'format', 'json', true, 'une liste accepte le JSON'),
  array('post', 'oembed', 'format', 'yaml', true, 'oEmbed reçoit un format inconnu, pour répondre 501'),
  array('post', 'list', 'random', '2', false, '« random » vaut 0 ou 1'),
  array('post', 'list', 'callback', 'alert(1)', false, 'un « callback » est un nom de fonction'),
  array('rest', 'index', 'size', 'beaucoup', false, 'une taille Subsonic est un nombre'),
  array('rest', 'index', 'id', 'so-1', true, 'un identifiant Subsonic est un texte'),
) as $case)
{
  list($module, $action, $name, $value, $kept, $message) = $case;
  $request = prepare_request(array($name => $value));
  create_action($module, $action)->preExecute();
  $t->is($request->hasParameter($name), $kept, $message);
}
