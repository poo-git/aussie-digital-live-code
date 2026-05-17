<?php
use Migrations\AbstractMigration;

class AddColumnStatusTextToTransactionsTable extends AbstractMigration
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
        $table = $this->table('transactions');
        $table->addColumn('status_text','string',[
            'default'=>'Waiting for buyers fund...'
        ]);
        $table->update();
    }
}
