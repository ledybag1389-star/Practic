<?php

use yii\db\Migration;

class m261217_000000_add_cancel_reason_to_order extends Migration
{
    public function safeUp()
    {
        $this->addColumn('{{%order}}', 'cancel_reason', $this->string(255)->null()->after('status'));
    }

    public function safeDown()
    {
        $this->dropColumn('{{%order}}', 'cancel_reason');
    }
}
