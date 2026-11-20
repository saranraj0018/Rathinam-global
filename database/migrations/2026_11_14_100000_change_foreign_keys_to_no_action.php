<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Stop cascading deletes: deleting a user / application / school / discipline
 * must never silently delete applications, payments or other child rows.
 * With NO ACTION the database refuses the delete while child rows still exist.
 */
return new class extends Migration
{
    /** table => [column => referenced table] */
    private array $keys = [
        'applications'                   => ['user_id' => 'users'],
        'payments'                       => ['user_id' => 'users', 'application_id' => 'applications'],
        'application_documents'          => ['application_id' => 'applications'],
        'application_services'           => ['application_id' => 'applications'],
        'application_languages'          => ['application_id' => 'applications'],
        'application_educations'         => ['application_id' => 'applications'],
        'application_projects'           => ['application_id' => 'applications'],
        'application_courses'            => ['application_id' => 'applications'],
        'application_career_aspirations' => ['application_id' => 'applications'],
        'application_enclosures'         => ['application_id' => 'applications'],
        'disciplines'                    => ['school_id' => 'schools'],
        'specializations'                => ['discipline_id' => 'disciplines'],
    ];

    public function up(): void
    {
        $this->rebuild('no action');
    }

    public function down(): void
    {
        $this->rebuild('cascade');
    }

    private function rebuild(string $onDelete): void
    {
        foreach ($this->keys as $table => $columns) {
            Schema::table($table, function (Blueprint $t) use ($columns, $onDelete) {
                foreach ($columns as $column => $references) {
                    $t->dropForeign([$column]);
                    $t->foreign($column)->references('id')->on($references)->onDelete($onDelete);
                }
            });
        }
    }
};
