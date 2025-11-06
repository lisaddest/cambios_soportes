<?php

use yii\db\Migration;

class m250918_000005_create_reportes_tablets_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%reportes_tablets}}', [
            'id' => $this->primaryKey(),
            'solicitud_id' => $this->integer()->notNull(),
            'numero_serie' => $this->string(100)->notNull(),
            'descripcion' => $this->text()->null(),
            'fecha' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey(
            'fk_reportes_tablets_solicitud',
            '{{%reportes_tablets}}',
            'solicitud_id',
            '{{%solicitudes}}',
            'id',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk_reportes_tablets_solicitud', '{{%reportes_tablets}}');
        $this->dropTable('{{%reportes_tablets}}');
    }
}
