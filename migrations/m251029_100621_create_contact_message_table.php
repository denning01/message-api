<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%contact_message}}`.
 */
class m251029_100621_create_contact_message_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%contact_message}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(100)->notNull(),
            'email' => $this->string(100)->notNull(),
            'subject' => $this->string(150)->notNull(),
            'message' => $this->text()->notNull(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);
    }

    public function safeDown()
    {
        $this->dropTable('{{%contact_message}}');
    }
}
