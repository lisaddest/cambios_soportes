<?php

use yii\db\Migration;

class m250918_000006_create_actividades_semanales_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%actividades_semanales}}', [
            'id' => $this->primaryKey(),
            'area_id' => $this->integer()->notNull(),
            'descripcion' => $this->text()->notNull(),
            'fecha' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey(
            'fk_actividades_area',
            '{{%actividades_semanales}}',
            'area_id',
            '{{%cat_areas}}',
            'id',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk_actividades_area', '{{%actividades_semanales}}');
        $this->dropTable('{{%actividades_semanales}}');
    }
}
