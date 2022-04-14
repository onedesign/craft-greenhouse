<?php

/**
 * greenhouse-jobs plugin for Craft CMS 3.x
 *
 * API integration with greenhouse.io
 *
 * @link      https://github.com/onedesign
 * @copyright Copyright (c) 2021 One Design
 */

namespace onedesign\greenhousejobs\variables;

use onedesign\greenhousejobs\Greenhousejobs;

use Craft;
use onedesign\greenhousejobs\models\GreehouseJobs_JobModel;
use onedesign\greenhousejobs\models\JobResponse;

/**
 * greenhouse-jobs Variable
 *
 * Craft allows plugins to provide their own template variables, accessible from
 * the {{ craft }} global variable (e.g. {{ craft.greenhouse }}).
 *
 * https://craftcms.com/docs/plugins/variables
 *
 * @author    One Design
 * @package   Greenhousejobs
 * @since     1.0.0
 */
class GreenhouseVariable
{
    // Public Methods
    // =========================================================================

    /**
     * @return JobResponse[]
     * {% set list = craft.greenhouse.list('jobboardtoken') %}
     */
    public function list(string $jobBoardToken = null): array
    {
        return Greenhousejobs::$plugin->greenhouse->listJobs($jobBoardToken);
    }

    /**
     * @return JobResponse
     * {% set job = craft.greenhouse.getJob('jobboardtoken', 'jobId') %}
     */
    public function getJob(string $jobBoardToken, int $jobId): JobResponse
    {
        return Greenhousejobs::$plugin->greenhouse->getJob($jobBoardToken, $jobId);
    }
}
