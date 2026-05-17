<?php
use Migrations\AbstractMigration;

class ModifyUserTableColumns extends AbstractMigration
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
        $table->changeColumn('g_auth_qr', 'text', [
            'default' => null,
            'null' => true,
        ])->save();

        $table->changeColumn('reg_verify_code', 'text', [
            'default' => null,
            'null' => true,
        ])->save();
    }
}
