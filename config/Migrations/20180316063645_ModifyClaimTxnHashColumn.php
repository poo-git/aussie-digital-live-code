<?php
use Migrations\AbstractMigration;

class ModifyClaimTxnHashColumn extends AbstractMigration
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
        $table->changeColumn('claim_txn_hash','string',[
            'comment' => 'Holds the transaction id for the transfer transaction.',
            'null' => true,
            'default' => null
        ])->save();
    }
}
