<?php

namespace onedesign\greenhousejobs\controllers;

use Craft;
use craft\helpers\Queue;
use craft\web\Controller;
use onedesign\greenhousejobs\jobs\SyncJobs;
use yii\web\Response;

class JobsController extends Controller
{
    /**
     * Sync remote data with Craft
     *
     * @return Response
     */
    public function actionSync(): Response
    {
        Queue::push(new SyncJobs());
        $this->setSuccessFlash(Craft::t('greenhouse-jobs', 'Sync started.'));

        return $this->redirect('utilities/greenhouse-jobs');
    }

    public function actionIndex(): Response
    {
        return $this->renderTemplate('greenhouse-jobs/jobs');
    }
}
