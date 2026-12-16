<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->string('image')->nullable();
        });

        Schema::table(Schema::hasTable('blogs') ? 'blogs' : 'posts', function (Blueprint $table) {
            $table->string('image')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn('image');
        });

        $articles = Schema::hasTable('blogs') ? 'blogs' : 'posts';
        if (Schema::hasTable($articles) && Schema::hasColumn($articles, 'image')) {
            Schema::table($articles, function (Blueprint $table) {
                $table->dropColumn('image');
            });
        }
    }
};
