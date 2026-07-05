<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%repayments}}`.
 */
class m260616_214505_create_repayments_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('repayments', [
        'id' => $this->primaryKey(),
        'loan_id' => $this->integer()->notNull(),
        'amount' => $this->decimal(10,2)->notNull(),
        'payment_date' => $this->date()->notNull(),
        'method' => $this->string(50),
        'reference' => $this->string(100),
        'created_at' => $this->dateTime()->defaultValue(new \yii\db\Expression('CURRENT_TIMESTAMP')),
    ]);

    $this->addForeignKey(
        'fk-repayments-loan_id',
        'repayments',
        'loan_id',
        'loans',
        'loan_id',
        'CASCADE'
    );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%repayments}}');
    }
}
