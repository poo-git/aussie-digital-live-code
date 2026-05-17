<?php
use Migrations\AbstractMigration;

class CreateTicketsReply extends AbstractMigration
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
        $table = $this->table('tickets_reply');

        $table->addColumn('user_id','integer')
            ->addForeignKey('user_id', 'users', 'id', ['delete'=> 'CASCADE', 'update'=> 'NO_ACTION']);

        $table->addColumn('ticket_id','integer')
            ->addForeignKey('ticket_id', 'tickets', 'id', ['delete'=> 'CASCADE', 'update'=> 'NO_ACTION']);

        $table->addColumn('comment','text');

        $table->addColumn('is_admin_replied','enum',[
            'values' => ['1', '0'],
            'default'=> '0',
            'comment' => 'Will be 1 when the reply is from admin.'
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
