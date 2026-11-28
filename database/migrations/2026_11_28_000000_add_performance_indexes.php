<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('publications', function (Blueprint $table) {
            $table->index('status');
            $table->index('publication_type');
            $table->index('created_at');
        });

        Schema::table('search_histories', function (Blueprint $table) {
            $table->index(['user_id', 'query']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::table('publications', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['publication_type']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('search_histories', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'query']);
            $table->dropIndex(['created_at']);
        });
    }
};
