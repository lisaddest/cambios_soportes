<?php

use yii\db\Migration;

class m250918_000001_add_asunto_prioridad_to_solicitudes extends Migration
{
    public function safeUp()
    {
        $this->addColumn('{{%solicitudes}}', 'asunto', $this->string(255)->notNull()->after('descripcion'));
        $this->addColumn('{{%solicitudes}}', 'prioridad', $this->tinyInteger()->notNull()->defaultValue(1)->after('asunto'));
    }

    public function safeDown()
    {
        $this->dropColumn('{{%solicitudes}}', 'asunto');
        $this->dropColumn('{{%solicitudes}}', 'prioridad');
    }
}
