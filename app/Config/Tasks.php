<?php

declare(strict_types=1);

/**
 * This file is part of CodeIgniter Tasks.
 *
 * (c) CodeIgniter Foundation <admin@codeigniter.com>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

namespace Config;

use CodeIgniter\Tasks\Config\Tasks as BaseTasks;
use CodeIgniter\Tasks\Scheduler;

class Tasks extends BaseTasks
{
    public $enabled = true;
    /**
     * --------------------------------------------------------------------------
     * Should performance metrics be logged
     * --------------------------------------------------------------------------
     *
     * If true, will log the time it takes for each task to run.
     * Requires the settings table to have been created previously.
     */
    public bool $logPerformance = false;

    /**
     * --------------------------------------------------------------------------
     * Maximum performance logs
     * --------------------------------------------------------------------------
     *
     * The maximum number of logs that should be saved per Task.
     * Lower numbers reduced the amount of database required to
     * store the logs.
     */
    public int $maxLogsPerTask = 10;

    /**
     * Register any tasks within this method for the application.
     * Called by the TaskRunner.
     */
    public function init(Scheduler $schedule)
    {
        $interval = getenv('TOPDESK_FETCH_INTERVAL') ?: 'everyMinute';

        // Schedule fetch:topdesk-incidents
        if (method_exists($schedule->command('fetch:topdesk-incidents'), $interval)) {
            $schedule->command('fetch:topdesk-incidents')->{$interval}();
        } else {
            $schedule->command('fetch:topdesk-incidents')->everyMinute();
        }
        // Schedule email:send-pending
        if (method_exists($schedule->command('retry:topdesk-incidents'), $interval)) {
            $schedule->command('retry:topdesk-incidents')->{$interval}();
        } else {
            $schedule->command('retry:topdesk-incidents')->everyMinute();
        }

        // // Schedule topdesk:download-queue
        // if (method_exists($schedule->command('topdesk:download-queue'), $interval)) {
        //     $schedule->command('topdesk:download-queue')->{$interval}();
        // } else {
        //     $schedule->command('topdesk:download-queue')->everyMinute();
        // }
    }
}
