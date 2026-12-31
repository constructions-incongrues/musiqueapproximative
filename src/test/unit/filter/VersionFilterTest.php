<?php

/**
 * VersionFilter : la version affichée vient du fichier VERSION.
 */

require_once dirname(__FILE__).'/../../bootstrap/action.php';

$t = new lime_test(4);

class FakeFilterChain
{
  public $calls = 0;

  public function execute()
  {
    $this->calls++;
  }
}

$rootDir = sfConfig::get('sf_root_dir');
$temporary = sys_get_temp_dir().'/musiqueapproximative_version_'.uniqid();
mkdir($temporary);
sfConfig::set('sf_root_dir', $temporary);

$chain = new FakeFilterChain();
$filter = new VersionFilter(sfContext::getInstance());
$filter->execute($chain);
$t->is(sfConfig::get('app_version'), 'dev', 'sans fichier VERSION, la version est « dev »');

// Le filtre ne lit le fichier qu'une fois par requête : un second appel n'y revient pas.
file_put_contents($temporary.'/VERSION', "1.10.0 # x-release-please-version\n");
$filter->execute($chain);
$t->is(sfConfig::get('app_version'), 'dev', 'le fichier n\'est lu qu\'au premier passage');
$t->is($chain->calls, 2, 'les filtres suivants sont toujours appelés');

sfFilter::$filterCalled = array();
$filter = new VersionFilter(sfContext::getInstance());
$filter->execute($chain);
$t->is(sfConfig::get('app_version'), '1.10.0', 'l\'annotation de release-please est laissée de côté');

sfConfig::set('sf_root_dir', $rootDir);
unlink($temporary.'/VERSION');
rmdir($temporary);
