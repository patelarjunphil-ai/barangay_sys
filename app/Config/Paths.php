<?php

namespace Config;

use CodeIgniter\Config\Paths as BasePaths;

class Paths extends BasePaths
{
    /**
     * --------------------------------------------------------------------------
     * System Directory
     * --------------------------------------------------------------------------
     *
     * The name of the directory that holds the framework itself.
     * The location can be relative to the FCPATH, or absolute.
     *
     * @var string
     */
    public $systemDirectory = __DIR__ . '/../../vendor/codeigniter4/framework/system';

    /**
     * --------------------------------------------------------------------------
     * Application Directory
     * --------------------------------------------------------------------------
     *
     * The name of the directory that holds the application code.
     * The location can be relative to the FCPATH, or absolute.
     *
     * @var string
     */
    public $appDirectory = __DIR__ . '/..';

    /**
     * --------------------------------------------------------------------------
     * Writable Directory
     * --------------------------------------------------------------------------
     *
     * The name of the directory that holds the writable directories.
     * The location can be relative to the FCPATH, or absolute.
     *
     * @var string
     */
    public $writableDirectory = __DIR__ . '/../../writable';

    /**
     * --------------------------------------------------------------------------
     * Tests Directory
     * --------------------------------------------------------------------------
     *
     * The name of the directory that holds the tests.
     * The location can be relative to the FCPATH, or absolute.
     *
     * @var string
     */
    public $testsDirectory = __DIR__ . '/../../tests';

    /**
     * --------------------------------------------------------------------------
     * View Directory
     * --------------------------------------------------------------------------
     *
     * The name of the directory that holds the view files.
     * The location can be relative to the FCPATH, or absolute.
     *
     * @var string
     */
    public $viewDirectory = __DIR__ . '/../Views';
}
