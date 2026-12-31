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

    /**
     * Clé qui signe les formulaires (réglage csrf_secret), jamais versionnée.
     *
     * Tirée au hasard au premier besoin, puis gardée dans un fichier ignoré par git. Elle ne
     * vit pas dans le cache : `symfony cc` la changerait chaque nuit, et un morceau en cours
     * de saisie serait refusé. Pour la changer : supprimer le fichier, puis `symfony cc`.
     */
    public static function cleFormulaires($fichier = null)
    {
        $fichier = $fichier ?: __DIR__.'/csrf_secret';

        if (!is_file($fichier)) {
            // Écrite à côté puis liée : deux requêtes simultanées retiennent la même clé, et
            // aucune ne lit un fichier à moitié écrit. tempnam() réserve la lecture au site.
            $provisoire = tempnam(dirname($fichier), 'csrf_secret.');
            file_put_contents($provisoire, bin2hex(random_bytes(32)));
            @link($provisoire, $fichier);
            unlink($provisoire);
        }

        $cle = trim((string) file_get_contents($fichier));

        // Une clé vide laisserait n'importe qui calculer les jetons : mieux vaut une erreur.
        if (!preg_match('/^[0-9a-f]{64}$/', $cle)) {
            throw new sfConfigurationException(sprintf('Clé des formulaires illisible ou invalide : %s', $fichier));
        }

        return $cle;
    }
}
