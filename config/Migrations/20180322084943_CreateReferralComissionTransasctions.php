<?php
use Migrations\AbstractMigration;

class CreateReferralComissionTransasctions extends AbstractMigration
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
        $table = $this->table('referral_comisson_transactions');

        $table->addColumn('user_id','integer',[
            'comment' => 'User Id for the sponsor i.e the person to which the comission will be sent'
        ])->addForeignKey('user_id', 'users', 'id', [
                'delete'=> 'CASCADE', 
                'update'=> 'NO_ACTION'
        ]);

        $table->addColumn('transaction_id','integer', [
            'comment' => 'Transaction Id for the transaction for which the comission has been sent.'
        ])->addForeignKey('transaction_id', 'transactions', 'id', [
                'delete'=> 'CASCADE', 
                'update'=> 'NO_ACTION'
        ]); 

        $table->addColumn('txn_id','string',[
            'default'=> null,
            'null'=> true,
            'comment' => 'Transasction hash provided by the blockchain for the current comission transfer transaction.'
        ]);       

        $table->addColumn('tokens','integer',[
            'comment' => 'Number of tokens that will be transferred as comission.'
        ]);

        $table->addColumn('wallet_id','string',[
            'comment' => 'Wallet id to which the tokens will be transferred',
            'null' => true,
            'default' => null
        ]);

        $table->addColumn('status','enum',[
            'values' => ['pending', 'cancelled' , 'completed', 'generated'],
            'default'=> 'pending',
            'comment' => 'generated means that the transfer request has been generated, pending means that the send transaction has not been generated and can be generated later.'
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
