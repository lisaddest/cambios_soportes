<?php

use yii\db\Migration;

class m250918_000003_add_foreign_keys_to_solicitudes_evidencias extends Migration
{
    public function safeUp()
    {
        $this->addForeignKey(
            'fk_evidencias_solicitud',
            '{{%solicitudes_evidencias}}',
            'solicitud_id',
            '{{%solicitudes}}',
            'id',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk_evidencias_solicitud', '{{%solicitudes_evidencias}}');
    }
}
