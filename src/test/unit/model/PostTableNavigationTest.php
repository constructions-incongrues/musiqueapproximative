<?php

/**
 * PostTable : retrouver un morceau, et passer de l'un à l'autre.
 */

require_once dirname(__FILE__).'/../../bootstrap/database.php';

$t = new lime_test(23);

$table = Doctrine_Core::getTable('Post');

$t->diag('Retrouver un morceau');

$t->is($table->getLastPost()->slug, 'carol-sans-profil', '->getLastPost() rend le plus récent des morceaux publiés');
$t->is($table->getLastPost(array('c' => 'alice'))->slug, 'sigur-ros-rock-roll', '->getLastPost() se limite au contributeur demandé');
$t->is($table->getLastPost(array('c' => 'personne')), false, '->getLastPost() rend false pour un contributeur sans morceau');

$t->is((int) $table->getOnlinePostBySlug('acdc-a-b')->id, 2, '->getOnlinePostBySlug() retrouve un morceau publié');
$t->is((int) $table->getOnlinePostById(2)->id, 2, '->getOnlinePostById() retrouve un morceau publié');
$t->is((int) $table->getByMd5sum(str_repeat('b', 32))->id, 2, '->getByMd5sum() retrouve un morceau publié');

$t->is($table->getOnlinePostBySlug('fantome-retire'), false, '->getOnlinePostBySlug() ignore un morceau retiré');
$t->is($table->getOnlinePostBySlug('fantome-demain'), false, '->getOnlinePostBySlug() ignore un morceau programmé');
foreach (array(4 => 'retiré', 5 => 'programmé', 6 => 'sans slug', 7 => 'au slug NULL') as $id => $reason)
{
  $t->is($table->getOnlinePostById($id), false, sprintf('->getOnlinePostById() ignore un morceau %s', $reason));
}
$t->is($table->getByMd5sum(str_repeat('d', 32)), false, '->getByMd5sum() ignore un morceau retiré');

$t->diag('Passer d\'un morceau à l\'autre');

$first = $table->find(9);
$middle = $table->find(1);
$last = $table->find(8);

$t->is((int) $table->getNextPost($middle)->id, 2, '->getNextPost() rend le morceau publié juste après');
$t->is((int) $table->getPreviousPost($middle)->id, 3, '->getPreviousPost() rend le morceau publié juste avant');
$t->is($table->getNextPost($last), false, '->getNextPost() s\'arrête au dernier, sans annoncer le morceau programmé');
$t->is($table->getPreviousPost($first), false, '->getPreviousPost() s\'arrête au premier');
$t->is($table->getNextPost($middle, array('c' => 'alice')), false, '->getNextPost() reste chez le contributeur demandé');
$t->is((int) $table->getPreviousPost($last, array('c' => 'alice'))->id, 1, '->getPreviousPost() reste chez le contributeur demandé');

$t->diag('Tirer un morceau au hasard');

$t->is($table->getRandomPost(array('c' => 'bob'))->slug, 'acdc-a-b', '->getRandomPost() reste chez le contributeur demandé');

$drawn = array();
for ($i = 0; $i < 30; $i++)
{
  $drawn[] = (int) $table->getRandomPost()->id;
}
$t->is(array_diff($drawn, array(1, 2, 3, 8, 9)), array(), '->getRandomPost() ne tire jamais un morceau invisible');

$t->diag('Recherche sans résultat');

$t->is($table->search('introuvable'), array(), '->search() rend une liste vide');

$posts = $table->getPostsByArtist('Sigur Rós', 1, 1);
$t->is((int) $posts[0]->id, 1, '->getPostsByArtist() respecte la limite et le décalage');
