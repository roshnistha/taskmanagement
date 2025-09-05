<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateNotesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('notes', function (Blueprint $table) {
            $table->increments('id');
            $table->string('note_title', 191)->nullable();
            $table->text('note_slug')->nullable();
            $table->text('note_desc')->nullable();
            $table->string('note_file', 191)->nullable();
            $table->string('note_img', 191)->nullable();
            $table->enum('status', ['Y', 'N'])->default('N');
            $table->string('dept_id', 191)->nullable();
            $table->string('note_by', 191)->nullable();
            $table->enum('is_admin', ['Y', 'N'])->default('N');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('notes');
    }
}