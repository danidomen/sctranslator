<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTranslationAccountTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('translation_accounts', function (Blueprint $table) {
            $table->increments('id_account');  // Autoincremental ID
            $table->string('account_name', 45);
            $table->string('translation_hash', 45);
            $table->string('admin_token', 45);
            $table->string('review_token', 45);
            $table->text('last_ips');
            $table->date('last_generated');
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
        Schema::dropIfExists('translation_accounts');
    }
}
