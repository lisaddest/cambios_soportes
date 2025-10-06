<?php

use yii\db\Migration;

class m250918_000002_add_foreign_keys_to_solicitudes_comentarios extends Migration
{
    public function safeUp()
    {
        $this->addForeignKey(
            'fk_comentarios_solicitud',
            '{{%solicitudes_comentarios}}',
            'solicitud_id',
            '{{%solicitudes}}',
            'id',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk_comentarios_solicitud', '{{%solicitudes_comentarios}}');
    }
}
