<?php
use Migrations\AbstractMigration;

class CreateTransactions extends AbstractMigration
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
        
        $table->addColumn('user_id','integer')
            ->addForeignKey('user_id', 'users', 'id', ['delete'=> 'CASCADE', 'update'=> 'NO_ACTION']);

        $table->addColumn('txn_id','string');

        $table->addColumn('amount','decimal',[
            'precision'=>20, 
            'scale'=>8,
            'comment' => 'Amounts will be saved in USD'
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
