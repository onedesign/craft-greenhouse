<?php

namespace onedesign\greenhousejobs\jobs;

use Craft;
use craft\helpers\Json;
use craft\queue\BaseJob;
use onedesign\greenhousejobs\elements\Department;
use onedesign\greenhousejobs\elements\Job;
use onedesign\greenhousejobs\Greenhousejobs;
use onedesign\greenhousejobs\models\JobResponse;

class SyncDepartments extends BaseJob
{

    public $errors = [];


    /**
     * @inheritDoc
     */
    public function execute($queue)
    {
        $data = Greenhousejobs::$plugin->api->request('departments');
        $departments = $data->departments;
        $failures = 0;

        $totalItems = count($departments);

        /**
         * @var integer $i
         * @var JobResponse $jobResponse
         */
        foreach ($departments as $i => $department) {
            $this->setProgress(
                $queue,
                $i / $totalItems,
                \Craft::t('greenhouse-jobs', '{step, number} of {total, number}', [
                    'step' => $i + 1,
                    'total' => $totalItems,
                ])
            );

            $element = Department::find()->greenhouseId($department->id)->one();
            if (!$element) {
                $element = new Department();
                $element->greenhouseId = $department->id;
            }

            $element->title = $department->name;

            if (!Craft::$app->getElements()->saveElement($element)) {
                $failures++;
                $this->errors[$element->greenhouseId] = $element->getErrors();
            }
        }
    }

    /**
     * @inheritdoc
     */
    protected function defaultDescription(): string
    {
        return \Craft::t('greenhouse-jobs', 'Syncing Departments');
    }
}
