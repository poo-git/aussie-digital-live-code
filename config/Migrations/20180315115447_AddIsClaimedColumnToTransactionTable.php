<?php
use Migrations\AbstractMigration;

class AddIsClaimedColumnToTransactionTable extends AbstractMigration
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
        $table->addColumn('is_claimed','enum',[
            'values' => ['1', '0'],
            'default'=> '0',
            'comment' => '1 means already claimed ; 0 means not claimed'
        ]);
        $table->update();
    }
}
