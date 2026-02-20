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
        Schema::table('translation_accounts', function (Blueprint $table) {
            $table->string('admin_token', 45)->nullable()->change();
            $table->string('review_token', 45)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('translation_accounts', function (Blueprint $table) {
            $table->string('admin_token', 45)->nullable(false)->change();
            $table->string('review_token', 45)->nullable(false)->change();
        });
    }
};
