<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Modules\Modules as BaseModules;

class Modules extends BaseModules
{
    /**
     * --------------------------------------------------------------------------
     * Enable Auto-Discovery?
     * --------------------------------------------------------------------------
     *
     * If true, then auto-discovery will happen across all elements listed in
     * $aliases below. If false, no auto-discovery will happen at all,
     * effectively disabling the Composer-based modules features.
     *
     * @var boolean
     */
    public $enabled = true;

    /**
     * --------------------------------------------------------------------------
     * Auto-Discovery
     * --------------------------------------------------------------------------
     *
     * This list of aliases maps the class name to the file location.
     * The array keys are the aliases, and the values are the FQCN of the
     * class to load.
     *
     * @var string[]
     */
    public $aliases = [
        'events',
        'filters',
        'registrars',
        'routes',
        'services',
    ];

    /**
     * --------------------------------------------------------------------------
     * Composer PSR4 Paths
     * --------------------------------------------------------------------------
     *
     * CodeIgniter will look for the composer.json file in this directory.
     * If found, it will load the PSR4 namespaces defined in that file.
     *
     * @var string
     */
    public $composerPackages = [];

    /**
     * --------------------------------------------------------------------------
     * Auto-Discovery Paths
     * --------------------------------------------------------------------------
     *
     * This list of full paths to the directories that will be scanned for
     * auto-discovery.
     *
     * @var string[]
     */
    public $discoverInComposer = [];
}
