<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDocumentTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('document', function (Blueprint $table) {
            $table->increments('id');
            $table->string('doc_name', 191)->nullable();
            $table->text('doc_slug')->nullable();
            $table->text('doc_desc')->nullable();
            $table->string('doc_file', 191)->nullable();
            $table->string('doc_img', 191)->nullable();
            $table->enum('status', ['Y', 'N'])->default('N');
            $table->string('task_id', 191)->nullable();
            $table->string('created_by', 191)->nullable();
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
        Schema::dropIfExists('document');
    }
}
