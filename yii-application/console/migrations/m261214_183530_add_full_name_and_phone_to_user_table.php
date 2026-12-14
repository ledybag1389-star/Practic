<?php

use yii\db\Migration;

class m261214_183530_add_full_name_and_phone_to_user_table extends Migration
{
    public function safeUp()
{
    $this->addColumn('{{%user}}', 'full_name', $this->string()->notNull()->after('username'));
    $this->addColumn('{{%user}}', 'phone', $this->string(20)->notNull()->after('full_name'));
}

public function safeDown()
{
    $this->dropColumn('{{%user}}', 'phone');
    $this->dropColumn('{{%user}}', 'full_name');
}


    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m261214_183530_add_full_name_and_phone_to_user_table cannot be reverted.\n";

        return false;
    }
    */
}
