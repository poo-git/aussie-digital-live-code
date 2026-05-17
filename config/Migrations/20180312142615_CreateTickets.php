<?php
use Migrations\AbstractMigration;

class CreateTickets extends AbstractMigration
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
        $table = $this->table('tickets');

        $table->addColumn('user_id','integer')
            ->addForeignKey('user_id', 'users', 'id', ['delete'=> 'CASCADE', 'update'=> 'NO_ACTION']);

        $table->addColumn('subject_id','integer')
            ->addForeignKey('subject_id', 'subject', 'id', ['delete'=> 'CASCADE', 'update'=> 'NO_ACTION']);

        $table->addColumn('title','string'); 

        $table->addColumn('is_replied','enum',[
            'values' => [1, 0],
            'default'=> 1 ,
            'comment' => 'Will be 0 if there is a new reply from user on the ticket and will be 1 when the admin will reply to the raised ticket.'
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
