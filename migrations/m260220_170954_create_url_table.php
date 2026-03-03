<?php

namespace migrations;

use yii\db\Migration;

/**
 * Handles the creation of table `urls`.
 */
class m260220_170954_create_url_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('urls', [
            'id' => $this->primaryKey(),
            'url' => $this->string(500)->notNull()->unique(),
            'short_hash' => $this->string()->notNull()->unique(),
            'visits_cnt' => $this->integer()->notNull()->defaultValue(0),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP')->append('ON UPDATE CURRENT_TIMESTAMP'),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('urls');
    }
}
