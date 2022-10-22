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
class DepartmentQuery extends ElementQuery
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
     * Query by title
     *
     * @var string
     */
    public $title;

    /**
     * Narrows result by Greenhouse ID
     *
     * @param $value
     * @return $this
     */
    public function greenhouseId($value = null): DepartmentQuery
    {
        $this->greenhouseId = $value;
        return $this;
    }

    protected function beforePrepare(): bool
    {
        // join in the products table
        $this->joinElementTable('greenhouse_departments');

        // select the price and currency columns
        $this->query->select([
            'greenhouse_departments.title',
            'greenhouse_departments.id',
            'greenhouse_departments.greenhouseId',
        ]);

        if ($this->id) {
            $this->subQuery->andWhere(Db::parseParam('greenhouse_departments.id', $this->id));
        }

        if ($this->greenhouseId) {
            $this->subQuery->andWhere(Db::parseParam('greenhouse_departments.greenhouseId', $this->greenhouseId));
        }

        if ($this->title) {
            $this->subQuery->andWhere(Db::parseParam('greenhouse_departments.title', $this->title));
        }

        return parent::beforePrepare();
    }
}
