<?php
use Migrations\AbstractMigration;

class CreateTokens extends AbstractMigration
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
        $table = $this->table('tokens');
        
        $table->addColumn('title', 'string', [
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);

        $table->addColumn('start_range', 'integer', [
            'default' => null,
            'null' => false,
        ]);

        $table->addColumn('end_range', 'integer', [
            'default' => null,
            'null' => false,
        ]);

        $table->addColumn('price', 'decimal');

        $table->addColumn('start_date', 'date', [
            'default' => null,
            'null' => false,
        ]);

        $table->addColumn('end_date', 'date', [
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
