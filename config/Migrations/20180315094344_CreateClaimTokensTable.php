<?php
use Migrations\AbstractMigration;

class CreateClaimTokensTable extends AbstractMigration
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
        $table = $this->table('claim_tokens');
        $table->addColumn('user_id','integer')
            ->addForeignKey('user_id', 'users', 'id', ['delete'=> 'CASCADE', 'update'=> 'NO_ACTION']);
        $table->addColumn('txn_id','string');
        $table->addColumn('tokens','decimal',['precision'=>20, 'scale'=>8, 'comment' => 'Number of tokens claimed']);
        $table->addColumn('address','string',[
            'comment' => 'Address to which the tokens are need to sent.'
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
