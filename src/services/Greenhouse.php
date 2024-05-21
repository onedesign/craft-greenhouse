<?php

/**
 * greenhouse-jobs plugin for Craft CMS 3.x
 *
 * API integration with greenhouse.io
 *
 * @link      https://github.com/onedesign
 * @copyright Copyright (c) 2021 One Design
 */

namespace onedesign\greenhousejobs\services;

use Craft;
use craft\base\Component;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use onedesign\greenhousejobs\models\Job;
use onedesign\greenhousejobs\models\Department;
use yii\web\NotFoundHttpException;

/**
 * Greenhouse Service
 *
 * All of your plugin’s business logic should go in services, including saving data,
 * retrieving data, etc. They provide APIs that your controllers, template variables,
 * and other plugins can interact with.
 *
 * https://craftcms.com/docs/plugins/services
 *
 * @author    One Design
 * @package   Greenhousejobs
 * @since     1.0.0
 */
final class Greenhouse extends Component
{
    /**
     * @var Client
     */
    private $guzzleClient;

    private const API_BASE_URI = 'https://boards-api.greenhouse.io';

    private const JOB_LIST_URI_FORMAT = '/v1/boards/%s/jobs';
    private const DEPARTMENT_LIST_URI_FORMAT = '/v1/boards/%s/departments';
    private const DEPARTMENT_URI_FORMAT = '/v1/boards/%s/departments/%d';
    private const JOB_URI_FORMAT = '/v1/boards/%s/jobs/%d';

    // Public Methods
    // =========================================================================

    public function __construct()
    {
        $this->guzzleClient = new Client(['base_uri' => self::API_BASE_URI]);
    }


    /**
     * Greenhousejobs::$plugin->greenhouse->listJobs()
     *
     * @return Job[]
     */
    public function listJobs(string $jobBoardToken): array
    {
        $results = [];

        try {
	        $response = $this->guzzleClient->request(
		        'GET',
		        sprintf(self::JOB_LIST_URI_FORMAT, $jobBoardToken)
	        );
        } catch (GuzzleException $exception) {
	        Craft::error("The Guzzle Request to the Greenhouse API returned an error: '" . $exception->getMessage() . "'", __METHOD__);

	        return [];
        }


	    if ($response->getStatusCode() !== 200) {
            Craft::error("Non-200 status code received from Greenhouse API: '" . $response->getStatusCode() . "'", __METHOD__);

            return [];
        }

        $response = \json_decode($response->getBody());
        if (\json_last_error() !== JSON_ERROR_NONE) {
            Craft::error("Unable to parse response from Greenhouse API as JSON: '" . (string)$response->getBody() . "'", __METHOD__);

            return [];
        }

        foreach ($response->jobs as $jobResponse) {
            $job = new Job();
            $job->attributes = [
                'id' => $jobResponse->id,
                'applicationUrl' => $jobResponse->absolute_url,
                'locationName' => $jobResponse->location->name,
                'title' => $jobResponse->title,
                'updatedAt' => new \DateTime($jobResponse->updated_at),
            ];

            if ($job->validate()) {
                $results[] = $job;
            } else {
                Craft::error("Invalid job returned from Greenhouse API: '" . \json_encode($job) . "'", __METHOD__);
            }
        }

        return $results;
    }

    /**
     * Greenhousejobs::$plugin->greenhouse->listJobs()
     *
     * @return Departments[]
     */
    public function listDepartments(string $jobBoardToken): array
    {
        $results = [];

        try {
            $response = $this->guzzleClient->request(
                'GET',
                sprintf(self::DEPARTMENT_LIST_URI_FORMAT, $jobBoardToken)
            );
        } catch (GuzzleException $exception) {
            Craft::error("The Guzzle Request to the Greenhouse API returned an error: '" . $exception->getMessage() . "'", __METHOD__);

            return [];
        }


        if ($response->getStatusCode() !== 200) {
            Craft::error("Non-200 status code received from Greenhouse API: '" . $response->getStatusCode() . "'", __METHOD__);

            return [];
        }

        $response = \json_decode($response->getBody());
        if (\json_last_error() !== JSON_ERROR_NONE) {
            Craft::error("Unable to parse response from Greenhouse API as JSON: '" . (string)$response->getBody() . "'", __METHOD__);

            return [];
        }

        foreach ($response->departments as $departmentResponse) {
            $department = new Department();
            $department->attributes = [
                'id' => $departmentResponse->id,
                'name' => $departmentResponse->name,
                'jobs' => $departmentResponse->jobs,
                'parent_id' => $departmentResponse->parent_id,
                'child_ids' => $departmentResponse->child_ids,
            ];

            if ($department->validate()) {
                if (!empty($department->jobs)) {
                    $results[] = $department;
                }
            } else {
                Craft::error("Invalid department returned from Greenhouse API: '" . \json_encode($department) . "'", __METHOD__);
            }
        }

        return $results;
    }

    /**
     * Greenhousejobs::$plugin->greenhouse->getDepartment(1)
     *
     * @return Department
     */
    public function getDepartment(string $jobBoardToken, int $id): Department
    {
        $response = $this->guzzleClient->request(
            'GET',
            sprintf(self::DEPARTMENT_URI_FORMAT, $jobBoardToken, $id)
        );

        if ($response->getStatusCode() !== 200) {
            throw new NotFoundHttpException('Job not found');
        }

        $response = \json_decode($response->getBody());
        if (\json_last_error() !== JSON_ERROR_NONE) {
            Craft::error("Unable to parse response from Greenhouse API as JSON: '" . (string)$response->getBody() . "'", __METHOD__);

            throw new NotFoundHttpException('Job not found');
        }

        $department = new Department();
        $department->attributes = [
            'id' => $response->id,
            'name' => $response->name,
            'jobs' => $response->jobs,
            'parent_id' => $response->parent_id,
            'child_ids' => $response->child_ids,
        ];

        return $department;
    }

    /**
     * Greenhousejobs::$plugin->greenhouse->getJob(1)
     *
     * @return Job
     */
    public function getJob(string $jobBoardToken, int $id): Job
    {
        $response = $this->guzzleClient->request(
            'GET',
            sprintf(self::JOB_URI_FORMAT, $jobBoardToken, $id)
        );

        if ($response->getStatusCode() !== 200) {
            throw new NotFoundHttpException('Job not found');
        }

        $response = \json_decode($response->getBody());
        if (\json_last_error() !== JSON_ERROR_NONE) {
            Craft::error("Unable to parse response from Greenhouse API as JSON: '" . (string)$response->getBody() . "'", __METHOD__);

            throw new NotFoundHttpException('Job not found');
        }

        $job = new Job();
        $job->attributes = [
            'id' => $response->id,
            'applicationUrl' => $response->absolute_url,
            'title' => $response->title,
            'content' => \html_entity_decode($response->content),
            'updatedAt' => new \DateTime($response->updated_at)
        ];

        return $job;
    }
}
