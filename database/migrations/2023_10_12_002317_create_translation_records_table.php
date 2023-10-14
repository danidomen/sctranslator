<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTranslationRecordsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('translation_records', function (Blueprint $table) {
            $table->increments('id_record');  // Autoincremental ID
            $table->string('locale', 10);
            $table->string('tag', 255);
            $table->text('value');
            $table->timestamps();  // Esto agregará los campos created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('translation_records');
    }
}