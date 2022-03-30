<?php

namespace onedesign\greenhousejobs\elements;

use Craft;
use craft\elements\db\ElementQueryInterface;
use onedesign\greenhousejobs\elements\db\JobQuery;

class Job extends \craft\base\Element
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
     * @var string
     */
    public $applicationUrl = '';

    /**
     * @var string
     */
    public $locationName = '';

    /**
     * @var string
     */
    public $content = '';

    /**
     * @var string|null
     */
    public $updatedAt = null;

    /**
     * @inheritdoc
     */
    public static function displayName(): string
    {
        return Craft::t('greenhouse-jobs', 'Job');
    }

    /**
     * @inheritdoc
     */
    public static function pluralDisplayName(): string
    {
        return Craft::t('greenhouse-jobs', 'Jobs');
    }

    /**
     * @inheritdoc
     * @return JobQuery The newly created [[JobQuery]] instance.
     */
    public static function find(): ElementQueryInterface
    {
        return new JobQuery(static::class);
    }

    /**
     * @inheritdoc
     */
    public function afterSave(bool $isNew)
    {
        if ($isNew) {
            \Craft::$app->db->createCommand()
                ->insert('{{%greenhouse_jobs}}', [
                    'id' => $this->id,
                    'greenhouseId' => $this->greenhouseId,
                    'title' => $this->title,
                    'applicationUrl' => $this->applicationUrl,
                    'locationName' => $this->locationName,
                    'content' => $this->content,
                ])
                ->execute();
        } else {
            \Craft::$app->db->createCommand()
                ->update('{{%greenhouse_jobs}}', [
                    'title' => $this->title,
                    'applicationUrl' => $this->applicationUrl,
                    'locationName' => $this->locationName,
                    'content' => $this->content,
                ], ['greenhouseId' => $this->greenhouseId, 'id' => $this->id])
                ->execute();
        }

        parent::afterSave($isNew);
    }

}
