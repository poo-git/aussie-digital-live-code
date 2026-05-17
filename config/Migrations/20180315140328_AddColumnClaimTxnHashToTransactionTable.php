<?php
use Migrations\AbstractMigration;

class AddColumnClaimTxnHashToTransactionTable extends AbstractMigration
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
        $table->addColumn('claim_txn_hash','string',[
            'comment' => 'Holds the transaction id for the transfer transaction.'
        ]);
        $table->update();
    }
}
