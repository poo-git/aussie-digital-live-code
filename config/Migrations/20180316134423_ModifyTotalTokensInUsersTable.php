<?php
use Migrations\AbstractMigration;

class ModifyTotalTokensInUsersTable extends AbstractMigration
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
        $table->changeColumn('total_tokens', 'decimal', [
            'default' => 0.00,
            'precision'=>20, 
            'scale'=>8, 
        ])->save();
    }
}
