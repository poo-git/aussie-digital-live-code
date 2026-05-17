<?php
use Migrations\AbstractMigration;

class AddColumnTotalTokensToUsersTable extends AbstractMigration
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
        $table = $this->table('users');
        $table->addColumn('total_tokens','decimal',[
            'precision'=>20, 
            'scale'=>8, 
            'comment' => 'Number of tokens that user have.'
        ]);
        $table->update();
    }
}
