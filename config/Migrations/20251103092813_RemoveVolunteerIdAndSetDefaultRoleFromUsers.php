<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class RemoveVolunteerIdAndSetDefaultRoleFromUsers extends BaseMigration
{
    /**
     * Change Method.
     *
     * More information on this method is available here:
     * https://book.cakephp.org/migrations/4/en/migrations.html#the-change-method
     *
     * @return void
     */
    public function change(): void
    {
   
    
        // Remove the volunteer_id column
        $this->table('users')
            ->removeColumn('volunteer_id')
            ->update();

        // Change role column to have a default value
        $this->table('users')
            ->changeColumn('role', 'string', [
                'default' => 'user',
                'null' => false,
                'limit' => 20
            ])
            ->update();
    
    }
}
