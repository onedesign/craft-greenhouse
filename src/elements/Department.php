<?php

namespace onedesign\greenhousejobs\elements;

use Craft;
use craft\base\Element;
use craft\elements\db\ElementQueryInterface;
use onedesign\greenhousejobs\elements\db\DepartmentQuery;

class Department extends Element
{
    /**
     * @var integer
     */
    public $id;

    /**
     * @var integer
     */
    public $greenhouseId;

    /**
     * @var string
     */
    public $title = '';

    /**
     * @inheritdoc
     */
    public static function hasTitles(): bool
    {
        return true;
    }

    /**
     * @inheritdoc
     */
    protected static function defineSources(string $context = null): array
    {
        return [
            [
                'key' => '*',
                'label' => 'All Departments',
                'criteria' => []
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    protected static function defineTableAttributes(): array
    {
        return [
            'title' => Craft::t('app', 'Title'),
            'greenhouseId' => Craft::t('greenhouse-jobs', 'Greenhouse ID'),
            'dateUpdated' => Craft::t('app', 'Date Updated'),
            'dateCreated' => Craft::t('app', 'Date Created'),
        ];
    }

    /**
     * @inheritDoc
     */
    public static function defaultTableAttributes(string $source): array
    {
        return ['title', 'greenhouseId', 'dateCreated'];
    }

    /**
     * @inheritdoc
     */
    public static function displayName(): string
    {
        return Craft::t('greenhouse-jobs', 'Department');
    }

    /**
     * @inheritdoc
     */
    public static function pluralDisplayName(): string
    {
        return Craft::t('greenhouse-jobs', 'Departments');
    }

    /**
     * @inheritdoc
     * @return DepartmentQuery
     */
    public static function find(): ElementQueryInterface
    {
        return new DepartmentQuery(static::class);
    }

    /**
     * @inheritdoc
     */
    public function afterSave(bool $isNew)
    {
        if ($isNew) {
            \Craft::$app->db->createCommand()
                ->insert('{{%greenhouse_departments}}', [
                    'id' => $this->id,
                    'greenhouseId' => $this->greenhouseId,
                    'title' => $this->title,
                ])
                ->execute();
        } else {
            \Craft::$app->db->createCommand()
                ->update('{{%greenhouse_departments}}', [
                    'title' => $this->title,
                ], ['greenhouseId' => $this->greenhouseId, 'id' => $this->id])
                ->execute();
        }

        parent::afterSave($isNew);
    }
}
