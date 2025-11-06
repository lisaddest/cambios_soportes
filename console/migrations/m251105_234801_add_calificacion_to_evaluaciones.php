<?php

use yii\db\Migration;

class m251105_234801_add_calificacion_to_evaluaciones extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%evaluaciones}}', 'calificacion', $this->integer()->notNull()->after('valor'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m251105_234801_add_calificacion_to_evaluaciones cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251105_234801_add_calificacion_to_evaluaciones cannot be reverted.\n";

        return false;
    }
    */
}
