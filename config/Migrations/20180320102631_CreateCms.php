<?php
use Migrations\AbstractMigration;

class CreateCms extends AbstractMigration
{
    /**
     * Change Method.
     *
     * More information on this method is available here:
     * http://docs.phinx.org/en/latest/migrations.html#the-change-method
     * @return void
     */
    public function change()
    {
        $table = $this->table('cms');
        $table->addColumn('name', 'string', [
            'default' => null,
            'limit' => 255,
        ]);
        $table->addColumn('title', 'string', [
            'default' => null,
            'limit' => 255,
        ]);
        $table->addColumn('description', 'text', [
            'default' => null,
        ]);
        $table->addColumn('created', 'datetime', [
            'default' => null,
        ]);
        $table->addColumn('modified', 'datetime', [
            'default' => null,
        ]);
        $table->create();
    }
}
