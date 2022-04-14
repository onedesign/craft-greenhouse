<?php

namespace onedesign\greenhousejobs\jobs;

use Craft;
use craft\helpers\Json;
use craft\queue\BaseJob;
use onedesign\greenhousejobs\elements\Job;
use onedesign\greenhousejobs\Greenhousejobs;
use onedesign\greenhousejobs\models\JobResponse;

class SyncJobs extends BaseJob
{

    public $errors = [];


    /**
     * @inheritDoc
     */
    public function execute($queue)
    {
        $settingToken = Greenhousejobs::getInstance()->settings->jobBoardToken;
        $jobBoardToken = Craft::parseEnv($settingToken);
        $jobs = Greenhousejobs::$plugin->greenhouse->listJobs($jobBoardToken);
        $failures = 0;

        $totalJobs = count($jobs);

        /**
         * @var integer $i
         * @var JobResponse $jobResponse
         */
        foreach ($jobs as $i => $jobResponse) {
            $this->setProgress(
                $queue,
                $i / $totalJobs,
                \Craft::t('greenhouse-jobs', '{step, number} of {total, number}', [
                    'step' => $i + 1,
                    'total' => $totalJobs,
                ])
            );

            $jobElement = Job::find()->greenhouseId($jobResponse->id)->one();
            if (!$jobElement) {
                $jobElement = new Job();
                $jobElement->greenhouseId = $jobResponse->id;
            }

            $jobElement->title = $jobResponse->title;
            $jobElement->updatedAt = $jobResponse->updatedAt;
            $jobElement->applicationUrl = $jobResponse->applicationUrl;
            $jobElement->locationName = $jobResponse->locationName;

            if (!Craft::$app->getElements()->saveElement($jobElement)) {
                $failures++;
                $this->errors[$jobElement->greenhouseId] = $jobElement->getErrors();
            }
        }
    }

    /**
     * @inheritdoc
     */
    protected function defaultDescription(): string
    {
        return \Craft::t('greenhouse-jobs', 'Syncing jobs');
    }
}
