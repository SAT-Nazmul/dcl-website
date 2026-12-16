<?php

use Database\Seeders\PhaseTwoSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('firm_name');
            $table->string('short_name', 40);
            $table->string('person_name');
            $table->string('role');
            $table->string('qualifications');
            $table->string('address_line_1');
            $table->string('address_line_2');
            $table->string('map_url', 500);
            $table->string('office_hours')->nullable();
            $table->string('footer_line');
            $table->string('logo_path')->nullable();
            $table->string('phone_display', 40);
            $table->string('phone_href', 80);
            $table->string('whatsapp_number', 20);
            $table->string('site_email');
            $table->boolean('show_floating_whatsapp')->default(true);
            $table->boolean('show_floating_call')->default(true);
            $table->string('seo_title');
            $table->text('seo_description');
            $table->string('share_image_path')->nullable();
            $table->string('home_title');
            $table->text('home_description');
            $table->string('enquiry_notify_email');
            $table->boolean('enquiry_notify_enabled')->default(false);
            $table->timestamps();
        });

        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow');
            $table->string('headline');
            $table->text('body');
            $table->string('primary_label', 80);
            $table->string('primary_path');
            $table->string('secondary_label', 80)->nullable();
            $table->string('secondary_path')->nullable();
            $table->string('image_path')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('social_links', function (Blueprint $table) {
            $table->id();
            $table->string('platform')->unique();
            $table->string('url')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_visible')->default(false);
            $table->timestamps();
        });

        (new PhaseTwoSeeder)->seedSiteSettings();
    }

    public function down(): void
    {
        Schema::dropIfExists('social_links');
        Schema::dropIfExists('banners');
        Schema::dropIfExists('settings');

        $permissionId = DB::table('permissions')->where('slug', 'settings.manage')->value('id');
        if ($permissionId !== null) {
            DB::table('permission_role')->where('permission_id', $permissionId)->delete();
            DB::table('permissions')->where('id', $permissionId)->delete();
        }
    }
};
