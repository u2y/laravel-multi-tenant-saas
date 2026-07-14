<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('submissions', function (Blueprint $table) {

        $table->id();

        $table->unsignedBigInteger('task_id');

        $table->string('file')->nullable();

        $table->text('comment')->nullable();

        $table->string('status')
              ->default('pending');

        $table->timestamps();

    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
