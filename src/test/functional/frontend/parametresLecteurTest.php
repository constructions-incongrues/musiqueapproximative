<?php

/**
 * Les parametres `play` et `random` ne deviennent pas du script.
 *
 * Le gabarit les ecrit dans un script de la page. L'echappement HTML ne protege pas a cet
 * endroit : `?random=1;alert(1)` ne contient aucun caractere a echapper. Ils sont donc
 * convertis en nombres.
 */

include dirname(__FILE__).'/../../bootstrap/functional.php';
require_once dirname(__FILE__).'/../../bootstrap/database.php';

$browser = new sfTestFunctional(new sfBrowser(), new lime_test(3));
$t = $browser->test();

subsonic_load_fixtures();

$browser->get('/post/sigur-ros-rock-roll?play=1;alert(1)&random=1;alert(2)');
$corps = $browser->getResponse()->getContent();

// Les deux lignes ensemble : `window.random = 1;` existe aussi, en dur, plus bas.
$t->like($corps, '#window\.autoplay = 1;\s+window\.random = 1;\s#', '`play` et `random` sont reduits a des nombres');
preg_match_all('#<script[^>]*>(.*?)</script>#s', $corps, $scripts);
$t->unlike(implode('', $scripts[1]), '#alert\(#', 'rien d autre ne passe dans un script');

$browser->get('/post/sigur-ros-rock-roll');
$corps = $browser->getResponse()->getContent();
$t->like($corps, '#window\.autoplay = 0;\s+window\.random = 0;\s#', 'sans parametre, ni lecture automatique ni mode aleatoire');
