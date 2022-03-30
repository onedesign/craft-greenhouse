<?php

namespace onedesign\greenhousejobs\behaviors;

use Craft;
use onedesign\greenhousejobs\elements\db\JobQuery;
use onedesign\greenhousejobs\elements\Job;

class CraftVariableBehavior extends \yii\base\Behavior
{
    /**
     * Adds a `craft.jobs()` function to the templates (like `craft.entries()`)
     */
    public function products($criteria = null): JobQuery
    {
        $query = Job::find();
        if ($criteria) {
            Craft::configure($query, $criteria);
        }
        return $query;
    }
}
