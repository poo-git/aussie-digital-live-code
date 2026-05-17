<?php
use Migrations\AbstractMigration;

class InternalExchangeTransactionsTable extends AbstractMigration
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
        $table = $this->table('exchange_transactions');
        
        $table->addColumn('user_id','integer',[
            'comment' => 'User who have created the transaction'
        ])
            ->addForeignKey('user_id', 'users', 'id', [
                'delete'=> 'CASCADE', 
                'update'=> 'NO_ACTION',
            ]);

        $table->addColumn('txn_id','string');

        $table->addColumn('from','string', [
            'comment' => 'Address from which tokens needs to be tranferred.'
        ]);

        $table->addColumn('to','string', [
            'comment' => 'Address to which tokens needs to be tranferred (Destination address).' 
        ]);

        $table->addColumn('token','enum',[
            'values' => ['AUD','DIGI'],
            'default'=>'AUD'
        ]);

        $table->addColumn('amount','decimal',[
            'precision'=>20, 
            'scale'=>8,
            'comment' => 'Number of tokens that have been transferred.'
        ]);

        $table->addColumn('status','enum',[
            'values' => ['pending','confirmed','cancelled'],
            'default'=>'pending'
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
