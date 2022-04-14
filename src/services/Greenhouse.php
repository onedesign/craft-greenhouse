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
use onedesign\greenhousejobs\Greenhousejobs;
use onedesign\greenhousejobs\models\JobResponse;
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
    /** @var Client */
    private $guzzleClient;

    /** @var string Base URI */
    private const API_BASE_URI = 'https://boards-api.greenhouse.io';

    /** @var string URI Format for job board */
    private const JOB_LIST_URI_FORMAT = '/v1/boards/%s/jobs';

    /** @var string URI Format for single job */
    private const JOB_URI_FORMAT = '/v1/boards/%s/jobs/%d';

    /**
     * @inheritdoc
     */
    public function __construct()
    {
        $this->guzzleClient = new Client(['base_uri' => self::API_BASE_URI]);
    }

    /**
     * Greenhousejobs::$plugin->greenhouse->listJobs()
     *
     * @return JobResponse[]
     * @throws \Exception
     */
    public function listJobs(string $jobBoardToken = null): array
    {
        $results = [];

        if (!$jobBoardToken) {
            $settingToken = Greenhousejobs::getInstance()->settings->jobBoardToken;
            $jobBoardToken = Craft::parseEnv($settingToken);
        }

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
            $job = new JobResponse();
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
     * Greenhousejobs::$plugin->greenhouse->getJob(1)
     *
     * @return JobResponse
     */
    public function getJob(string $jobBoardToken, int $id): JobResponse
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

        $job = new JobResponse();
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
