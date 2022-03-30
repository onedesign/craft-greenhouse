<?php

namespace onedesign\greenhousejobs\migrations;

use Craft;
use craft\db\Migration;
use craft\db\Table;

/**
 * m220320_174027_CreateJobsTable migration.
 */
class m220320_174027_CreateJobsTable extends Migration
{
    public $table = '{{%greenhouse_jobs}}';

    /**
     * @inheritdoc
     */
    public function safeUp()
    {
        // Place installation code here...
        if (!$this->db->tableExists($this->table)) {
            // create the products table
            $this->createTable($this->table, [
                'id' => $this->integer()->notNull(),
                'greenhouseId' => $this->integer()->notNull(),
                'title' => $this->string(),
                'locationName' => $this->text(),
                'content' => $this->string(),
                'applicationUrl' => $this->string(),
                'dateCreated' => $this->dateTime()->notNull(),
                'dateUpdated' => $this->dateTime()->notNull(),
                'uid' => $this->uid()
            ]);

            $this->addPrimaryKey(null, $this->table, 'id');
            $this->addPrimaryKey(null, $this->table, 'greenhouseId');

            $this->addForeignKey(
                null,
                $this->table, 'id', Table::ELEMENTS, 'id', 'CASCADE'
            );
        }
    }

    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        $this->dropTableIfExists($this->table);
    }
}
