<?php

namespace onedesign\greenhousejobs\controllers;

use Craft;
use craft\helpers\Queue;
use craft\web\Controller;
use onedesign\greenhousejobs\jobs\SyncDepartments;
use yii\web\Response;

class DepartmentsController extends Controller
{
    public function actionSync()
    {
        Queue::push(new SyncDepartments());
        $this->setSuccessFlash(Craft::t('greenhouse-jobs', 'Sync started.'));

        return $this->redirect('utilities/greenhouse-jobs');
    }

    public function actionIndex(): Response
    {
        return $this->renderTemplate('greenhouse-jobs/departments');
    }

}
