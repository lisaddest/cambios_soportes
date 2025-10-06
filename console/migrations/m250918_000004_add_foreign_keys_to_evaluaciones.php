<?php

use yii\db\Migration;

class m250918_000004_add_foreign_keys_to_evaluaciones extends Migration
{
    public function safeUp()
    {
        $this->addForeignKey(
            'fk_evaluaciones_solicitud',
            '{{%evaluaciones}}',
            'solicitud_id',
            '{{%solicitudes}}',
            'id',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk_evaluaciones_solicitud', '{{%evaluaciones}}');
    }
}
