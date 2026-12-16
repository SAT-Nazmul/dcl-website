<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('posts') && ! Schema::hasTable('blogs')) {
            Schema::rename('post_categories', 'blog_categories');
            Schema::rename('posts', 'blogs');
            Schema::table('blogs', function (Blueprint $table) {
                $table->renameColumn('post_category_id', 'blog_category_id');
            });
        }

        if (Schema::hasTable('permissions')) {
            DB::table('permissions')->where('slug', 'posts.manage')->update([
                'slug' => 'blogs.manage',
                'name' => 'Manage blog',
            ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('permissions')) {
            DB::table('permissions')->where('slug', 'blogs.manage')->update([
                'slug' => 'posts.manage',
                'name' => 'Manage posts',
            ]);
        }

        // Fresh installs create `blogs` in the earlier migration, so this
        // migration does not rename anything on the way up and must not
        // rename those tables on the way down.
        if (! Schema::hasTable('blogs') || Schema::hasTable('posts') || ! Schema::hasColumn('blogs', 'blog_category_id')) {
            return;
        }

        if (! $this->renamedLegacyTables()) {
            return;
        }

        Schema::table('blogs', function (Blueprint $table) {
            $table->renameColumn('blog_category_id', 'post_category_id');
        });
        Schema::rename('blogs', 'posts');
        Schema::rename('blog_categories', 'post_categories');
    }

    private function renamedLegacyTables(): bool
    {
        $batch = DB::table('migrations')->where('migration', '2026_11_23_120000_create_phase_two_tables')->value('batch');

        return $batch !== null && (int) $batch < (int) DB::table('migrations')->where('migration', '2026_11_24_100000_rename_posts_to_blogs')->value('batch');
    }
};
