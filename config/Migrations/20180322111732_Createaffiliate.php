<?php
use Migrations\AbstractMigration;

class Createaffiliate extends AbstractMigration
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
        $table = $this->table('affiliate');
        $table->addColumn('level_1', 'decimal', [
            'default' => null,
            'null' => false,
        ]);
        $table->addColumn('level_2', 'decimal', [
            'default' => null,
            'null' => false,
        ]);
        $table->addColumn('level_3', 'decimal', [
            'default' => null,
            'null' => false,
        ]);
        $table->addColumn('created', 'datetime', [
            'default' => null,
            'null' => false,
        ]);
        $table->addColumn('modified', 'datetime', [
            'default' => null,
            'null' => false,
        ]);
        $table->create();
    }
}
