<?php

namespace Config;

use CodeIgniter\Config\View as BaseView;

class View extends BaseView
{
    /**
     * --------------------------------------------------------------------------
     * Decorators
     * --------------------------------------------------------------------------
     *
     * The class names of the decorators to use.
     *
     * @var string[]
     */
    public $decorators = [];

    /**
     * --------------------------------------------------------------------------
     * View Plugins
     * --------------------------------------------------------------------------
     *
     * The class names of the view plugins to use.
     *
     * @var string[]
     */
    public $plugins = [];

    /**
     * --------------------------------------------------------------------------
     * View Filters
     * --------------------------------------------------------------------------
     *
     * The class names of the view filters to use.
     *
     * @var string[]
     */
    public $filters = [];
}
