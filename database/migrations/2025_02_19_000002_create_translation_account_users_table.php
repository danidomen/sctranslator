<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('translation_account_users', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('account_id');
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('role', 20)->default('review'); // admin, editor, review
            $table->timestamps();

            $table->unique(['account_id', 'user_id']);
            $table->foreign('account_id')->references('id_account')->on('translation_accounts')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('translation_account_users');
    }
};
