<?php

use yii\db\Migration;

class m251106_010154_create_new_tables extends Migration
{
    public function safeUp()
    {
        // ====== PRIMERO: eliminar tablas existentes ======
        if ($this->db->schema->getTableSchema('{{%actividades_semanales}}', true) !== null) {
            $this->dropTable('{{%actividades_semanales}}');
        }

        if ($this->db->schema->getTableSchema('{{%reportes_tablets}}', true) !== null) {
            $this->dropTable('{{%reportes_tablets}}');
        }

        // ====== DESPUÉS: crear tabla actividades_semanales ======
        $this->createTable('{{%actividades_semanales}}', [
            'id' => $this->primaryKey(),
            'fecha' => $this->date()->notNull(),
            'solicitudes' => $this->integer()->notNull()->defaultValue(0),
            'comentario' => $this->text()->notNull(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()
                ->defaultExpression('CURRENT_TIMESTAMP')
                ->append('ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        // ====== Luego: crear tabla reportes_tablets ======
        $this->createTable('{{%reportes_tablets}}', [
            'id' => $this->primaryKey(),
            'usuario' => $this->string(255)->notNull(),
            'fecha' => $this->date()->notNull(),
            'area' => $this->string(255)->notNull(),
            'reporte' => $this->text()->notNull(),
            'resultados_observaciones' => $this->text()->notNull(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()
                ->defaultExpression('CURRENT_TIMESTAMP')
                ->append('ON UPDATE CURRENT_TIMESTAMP'),
        ]);
    }

    public function safeDown()
    {
        // Revertir: eliminar las tablas creadas
        $this->dropTable('{{%reportes_tablets}}');
        $this->dropTable('{{%actividades_semanales}}');
    }
}
