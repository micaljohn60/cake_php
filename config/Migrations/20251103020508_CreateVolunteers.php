<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateVolunteers extends BaseMigration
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
        $table = $this->table('volunteers');
        $table->addColumn('first_name', 'string', [
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('last_name', 'string', [
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('contact_number', 'string', [
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('email', 'string', [
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('documents', 'string', [
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('profile_picture', 'string', [
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('skills', 'text', [
            'default' => null,
            'null' => false,
        ]);
        $table->addColumn('availability', 'text', [
            'default' => null,
            'null' => false,
        ]);
        $table->addColumn('self_intro', 'text', [
            'default' => null,
            'null' => false,
        ]);
        $table->addColumn('date_submitted', 'datetime', [
            'default' => null,
            'null' => false,
        ]);
        $table->addIndex([
            'documents',
        
            ], [
            'name' => 'BY_DOCUMENTS',
            'unique' => false,
        ]);
        $table->addIndex([
            'profile_picture',
        
            ], [
            'name' => 'BY_PROFILE_PICTURE',
            'unique' => false,
        ]);
        $table->addIndex([
            'skills',
        
            ], [
            'name' => 'BY_SKILLS',
            'unique' => false,
        ]);
        $table->addIndex([
            'availability',
        
            ], [
            'name' => 'BY_AVAILABILITY',
            'unique' => false,
        ]);
        $table->addIndex([
            'self_intro',
        
            ], [
            'name' => 'BY_SELF_INTRO',
            'unique' => false,
        ]);
        $table->create();
    }
}
