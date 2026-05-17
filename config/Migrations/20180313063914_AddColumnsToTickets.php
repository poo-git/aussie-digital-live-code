<?php
use Migrations\AbstractMigration;

class AddColumnsToTickets extends AbstractMigration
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
        $table = $this->table('tickets');

        $table->addColumn('status','enum',[
            'values' => ['1', '0'],
            'default'=> '1',
            'comment' => '1 means open ; 0 means closed'
        ]);

        $table->addColumn('priority','enum',[
            'values' => ['0', '1', '2', '3'],
            'default'=> '0',
            'comment' => '0 means low ; 1 means medium; 2 means High; 3 means Very High'
        ]);

        $table->update();
    }
}
