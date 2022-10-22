<?php

namespace onedesign\greenhousejobs\elements\db;

use craft\db\Connection;
use craft\elements\db\ElementQuery;
use craft\helpers\Db;
use onedesign\greenhousejobs\elements\Job;

/**
 * @method Job[]|array all($db = null)
 * @method Job|array|null one($db = null)
 * @method Job|array|null nth(int $n, Connection $db = null)
 */
class JobQuery extends ElementQuery
{
    /**
     * Query by Greenhouse ID name
     *
     * @var integer
     */
    public $greenhouseId;

    /**
     * Query by location name
     *
     * @var integer
     */
    public $id;

    /**
     * Query by location name
     *
     * @var string
     */
    public $locationName;

    /**
     * Limit results by location name
     *
     * @param string|null $value
     * @return $this
     */
    public function locationName(string $value = null): JobQuery
    {
        $this->locationName = $value;

        return $this;
    }

    /**
     * Narrows result by Greenhouse ID
     *
     * @param $value
     * @return $this
     */
    public function greenhouseId($value = null): JobQuery
    {
        $this->greenhouseId = $value;
        return $this;
    }

    protected function beforePrepare(): bool
    {
        // join in the products table
        $this->joinElementTable('greenhouse_jobs');

        // select the price and currency columns
        $this->query->select([
            'greenhouse_jobs.locationName',
            'greenhouse_jobs.title',
            'greenhouse_jobs.id',
            'greenhouse_jobs.greenhouseId',
            'greenhouse_jobs.content',
            'greenhouse_jobs.applicationUrl',
        ]);

        if ($this->id) {
            $this->subQuery->andWhere(Db::parseParam('greenhouse_jobs.id', $this->id));
        }

        if ($this->greenhouseId) {
            $this->subQuery->andWhere(Db::parseParam('greenhouse_jobs.greenhouseId', $this->greenhouseId));
        }

        if ($this->locationName) {
            $this->subQuery->andWhere(Db::parseParam('greenhouse_jobs.locationName', $this->locationName));
        }

        return parent::beforePrepare();
    }
}
