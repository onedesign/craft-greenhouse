<?php

namespace onedesign\greenhousejobs\migrations;

use Craft;
use craft\db\Migration;
use craft\db\Table;

/**
 * m220414_033304_CreateDepartmentsTable migration.
 */
class m220414_033304_CreateDepartmentsTable extends Migration
{
    public $table = '{{%greenhouse_departments}}';

    /**
     * @inheritdoc
     */
    public function safeUp()
    {
        $this->createTable($this->table, [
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
        // Place migration code here...
    }

    /**
     * @inheritdoc
     */
    public function safeDown()
    {
        $this->dropTableIfExists($this->table);
    }
}
