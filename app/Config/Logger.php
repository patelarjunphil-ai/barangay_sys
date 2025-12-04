<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use Psr\Log\LogLevel;

class Logger extends BaseConfig
{
    /**
     * --------------------------------------------------------------------------
     * Error Threshold
     * --------------------------------------------------------------------------
     *
     * The threshold of errors to log. If the error is below this threshold,
     * it will not be logged.
     *
     * Threshold options are:
     *
     * - 0: Disables logging, Error logging TURNED OFF
     * - 1: Emergency Messages - System is unusable
     * - 2: Alert Messages - Action Must Be Taken Immediately
     * - 3: Critical Messages - Application component unavailable, unexpected exception.
     * - 4: Runtime Errors - Don't need immediate action, but should be monitored.
     * - 5: Warnings - Exceptional occurrences that are not errors.
     * - 6: Notices - Normal but significant events.
     * - 7: Info - Interesting events, like user logging in, etc.
     * - 8: Debug - Detailed debug information.
     * - 9: All Messages
     *
     * You can also pass an array with threshold levels to show individual error types
     *
     *     public $threshold = [1, 2, 3, 8];
     *
     * @var integer|integer[]
     */
    public $threshold = 4;

    /**
     * --------------------------------------------------------------------------
     * Date Format
     * --------------------------------------------------------------------------
     *
     * The date format to use for logging dates.
     *
     * @var string
     */
    public $dateFormat = 'Y-m-d H:i:s';

    /**
     * --------------------------------------------------------------------------
     * Log Handlers
     * --------------------------------------------------------------------------
     *
     * The logging handlers to use. The framework comes with two:
     * - CodeIgniter\Log\Handlers\FileHandler
     * - CodeIgniter\Log\Handlers\ChromeLoggerHandler
     *
     * @var array
     */
    public $handlers = [

        /*
         * --------------------------------------------------------------------
         * File Handler
         * --------------------------------------------------------------------
         */
        'CodeIgniter\Log\Handlers\FileHandler' => [

            /*
             * The log levels that this handler will handle.
             */
            'handles' => [
                'critical',
                'alert',
                'emergency',
                'debug',
                'error',
                'info',
                'notice',
                'warning',
            ],

            /*
             * The default extension for the log files.
             * An extension of 'php' allows for protecting the log files via basic
             * scripting, when they are to be stored under a publicly accessible directory.
             *
             * Note: Leaving it blank will default to 'log'.
             */
            'fileExtension' => '',

            /*
             * The file system permissions to be applied on newly created log files.
             *
             * IMPORTANT: This integer must be octal.
             * Default: 0644
             */
            'filePermissions' => 0644,

            /*
             * The directory where the log files will be stored.
             *
             * Default: writable/logs
             */
            'path' => '',
        ],

        /*
         * --------------------------------------------------------------------
         * Chrome Logger Handler
         * --------------------------------------------------------------------
         *
         * Allows usage of the Chrome Logger extension for debugging.
         *
         * @see https://craig.is/writing/chrome-logger
         */
        // 'CodeIgniter\Log\Handlers\ChromeLoggerHandler' => [
        //     /*
        //      * The log levels that this handler will handle.
        //      */
        //     'handles' => ['critical', 'alert', 'emergency', 'debug', 'error', 'info', 'notice', 'warning'],
        // ],
    ];
}
