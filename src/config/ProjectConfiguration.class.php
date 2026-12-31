<?php

require_once(__DIR__.'/../vendor/autoload.php');
require_once dirname(__FILE__).'/../vendor/friendsofsymfony1/symfony1/lib/autoload/sfCoreAutoload.class.php';
sfCoreAutoload::register();

class ProjectConfiguration extends sfProjectConfiguration
{
    public function setup()
    {
        $this->enablePlugins('sfDoctrinePlugin');
        $this->enablePlugins('sfDoctrineGuardPlugin');
        $this->enablePlugins('sfAdminDashPlugin');
        $this->enablePlugins('sfFeed2Plugin');
        $this->enablePlugins('sfJqueryReloadedPlugin');
        $this->enablePlugins('sfDesastrePlugin');

        // For legacy PEAR packages
        set_include_path(get_include_path().PATH_SEPARATOR.__DIR__.'/../lib/vendor');
    }
}
