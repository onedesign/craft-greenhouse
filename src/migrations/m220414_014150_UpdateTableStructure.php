<?php

namespace onedesign\greenhousejobs\migrations;

use Craft;
use craft\db\Migration;

/**
 * m220414_014150_UpdateTableStructure migration.
 */
class m220414_014150_UpdateTableStructure extends Migration
{
    public $table = '{{%greenhouse_jobs}}';

    /**
     * @inheritdoc
     */
    public function safeUp()
    {
        $this->alterColumn($this->table, 'greenhouseId', $this->bigInteger()->notNull());
    }

    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        $this->alterColumn($this->table, 'greenhouseId', $this->integer()->notNull());
    }
}
