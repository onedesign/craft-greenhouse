<?php

namespace onedesign\greenhousejobs\migrations;

use Craft;
use craft\db\Migration;
use craft\db\Table;

/**
 * Install migration.
 */
class Install extends Migration
{
    public $table = '{{%greenhouse_jobs}}';
    public $departmentsTable = '{{%greenhouse_departments}}';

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
                'greenhouseId' => $this->bigInteger()->notNull(),
                'title' => $this->string(),
                'locationName' => $this->text(),
                'content' => $this->string(),
                'applicationUrl' => $this->string(),
                'dateCreated' => $this->dateTime()->notNull(),
                'dateUpdated' => $this->dateTime()->notNull(),
                'uid' => $this->uid()
            ]);

            $this->addPrimaryKey(null, $this->table, 'id');
            $this->createIndex(null, $this->table, 'greenhouseId');

            $this->addForeignKey(
                null,
                $this->table, 'id', Table::ELEMENTS, 'id', 'CASCADE'
            );
        }

        // Place installation code here...
        if (!$this->db->tableExists($this->departmentsTable)) {
            // create the products table
            $this->createTable($this->departmentsTable, [
                'id' => $this->integer()->notNull(),
                'greenhouseId' => $this->bigInteger()->notNull(),
                'title' => $this->string(),
                'dateCreated' => $this->dateTime()->notNull(),
                'dateUpdated' => $this->dateTime()->notNull(),
                'uid' => $this->uid()
            ]);

            $this->addPrimaryKey(null, $this->table, 'id');
            $this->createIndex(null, $this->table, 'greenhouseId');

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
        $this->dropTableIfExists($this->departmentsTable);
    }
}
