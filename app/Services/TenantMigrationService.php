<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class TenantMigrationService
{
    public function migrate($schema)
    {
        DB::statement("SET search_path TO \"$schema\", public");

        // Tasks Table
        if (!DB::getSchemaBuilder()->hasTable('tasks')) {

            DB::getSchemaBuilder()->create('tasks', function ($table) {

                $table->id();

                $table->string('title');

                $table->text('description')->nullable();

                $table->enum('status', [
                    'pending',
                    'completed'
                ])->default('pending');

                $table->timestamps();
            });
        }

        // Submissions Table
        if (!DB::getSchemaBuilder()->hasTable('submissions')) {

            DB::getSchemaBuilder()->create('submissions', function ($table) {

                $table->id();

                $table->unsignedBigInteger('task_id');

                $table->text('comment')->nullable();

                $table->string('file')->nullable();

                $table->enum('status', [
                    'pending',
                    'approved',
                    'rejected'
                ])->default('pending');

                $table->timestamps();

                // Foreign Key
                $table->foreign('task_id')
                      ->references('id')
                      ->on('tasks')
                      ->onDelete('cascade');
            });
        }
    }
}