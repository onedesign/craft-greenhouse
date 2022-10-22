<?php

namespace onedesign\greenhousejobs\utilities;

use Craft;
use craft\base\Utility;
use craft\web\View;

class SyncUtility extends Utility
{
    /**
     * @inheritdoc
     */
    public static function displayName(): string
    {
        return Craft::t('greenhouse-jobs', 'Greenhouse');
    }

    /**
     * @inheritDoc
     */
    public static function id(): string
    {
        return 'greenhouse-jobs';
    }

    /**
     * @inheritDoc
     */
    public static function contentHtml(): string
    {
        $view = Craft::$app->getView();
        return $view->renderTemplate('greenhouse-jobs/_components/utilities/greenhouse');
    }
}
