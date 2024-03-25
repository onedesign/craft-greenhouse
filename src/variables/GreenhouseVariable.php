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

use onedesign\greenhousejobs\models\Job;
use onedesign\greenhousejobs\models\Department;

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
     * @return Job[]
     * {% set list = craft.greenhouse.list('jobboardtoken') %}
     */
    public function list(string $jobBoardToken): array
    {
        return Greenhousejobs::$plugin->greenhouse->listJobs($jobBoardToken);
    }

    /**
     * @return Departments[]
     * {% set departments = craft.greenhouse.departments('jobboardtoken') %}
     */
    public function departments(string $jobBoardToken): array
    {
        return Greenhousejobs::$plugin->greenhouse->listDepartments($jobBoardToken);
    }

    /**
     * @return Department
     * {% set departments = craft.greenhouse.getDepartment('jobboardtoken', 'jobId') %}
     */
    public function getDepartment(string $jobBoardToken, int $departmentId): Department
    {
        return Greenhousejobs::$plugin->greenhouse->getDepartment($jobBoardToken, $departmentId);
    }

    /**
     * @return Job
     * {% set job = craft.greenhouse.getJob('jobboardtoken', 'jobId') %}
     */
    public function getJob(string $jobBoardToken, int $jobId): Job
    {
        return Greenhousejobs::$plugin->greenhouse->getJob($jobBoardToken, $jobId);
    }
}
