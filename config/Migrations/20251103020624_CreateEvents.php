<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateEvents extends BaseMigration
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
        $table = $this->table('events');
        $table->addColumn('partner_organisation_id', 'integer', [
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('location', 'string', [
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('host', 'string', [
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('event_date', 'date', [
            'default' => null,
            'null' => false,
        ]);
        $table->addColumn('event_size', 'integer', [
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('contact_full_name', 'string', [
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('contact_email', 'string', [
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addColumn('description', 'text', [
            'default' => null,
            'null' => false,
        ]);
        $table->addColumn('required_equipment', 'text', [
            'default' => null,
            'null' => false,
        ]);
        $table->addColumn('required_skills', 'text', [
            'default' => null,
            'null' => false,
        ]);
        $table->addColumn('required_crews', 'integer', [
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('status', 'string', [
            'default' => null,
            'limit' => 255,
            'null' => false,
        ]);
        $table->addIndex([
            'partner_organisation_id',
        
            ], [
            'name' => 'BY_PARTNER_ORGANISATION_ID',
            'unique' => false,
        ]);
        $table->addIndex([
            'event_size',
        
            ], [
            'name' => 'BY_EVENT_SIZE',
            'unique' => false,
        ]);
        $table->addIndex([
            'description',
        
            ], [
            'name' => 'BY_DESCRIPTION',
            'unique' => false,
        ]);
        $table->addIndex([
            'required_equipment',
        
            ], [
            'name' => 'BY_REQUIRED_EQUIPMENT',
            'unique' => false,
        ]);
        $table->addIndex([
            'required_skills',
        
            ], [
            'name' => 'BY_REQUIRED_SKILLS',
            'unique' => false,
        ]);
        $table->addIndex([
            'required_crews',
        
            ], [
            'name' => 'BY_REQUIRED_CREWS',
            'unique' => false,
        ]);
        $table->addIndex([
            'status',
        
            ], [
            'name' => 'BY_STATUS',
            'unique' => false,
        ]);
        $table->create();
    }
}
