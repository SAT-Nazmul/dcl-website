<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('email_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('subject');
            $table->text('body');
            $table->timestamps();
        });

        Schema::create('reminder_rules', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('applies_to');
            $table->string('send_time', 5)->default('10:00');
            $table->foreignId('email_template_id')->nullable()->constrained()->nullOnDelete();
            $table->json('offsets');
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('compliance_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->string('type');
            $table->string('reference_no')->nullable();
            $table->date('issue_date')->nullable();
            $table->date('expiry_date');
            $table->string('client_email');
            $table->foreignId('assigned_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('reminders_enabled')->default(true);
            $table->timestamps();
        });

        Schema::create('reminder_emails', function (Blueprint $table) {
            $table->id();
            $table->foreignId('compliance_item_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('client_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('reminder_rule_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('email_template_id')->nullable()->constrained()->nullOnDelete();
            $table->string('client_name')->nullable();
            $table->string('recipient');
            $table->string('kind');
            $table->unsignedSmallInteger('offset_days')->nullable();
            $table->string('subject');
            $table->text('body');
            $table->string('status');
            $table->text('error')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });

        $this->grantPermissions();
        $this->seedStarter();
    }

    public function down(): void
    {
        Schema::dropIfExists('reminder_emails');
        Schema::dropIfExists('compliance_items');
        Schema::dropIfExists('reminder_rules');
        Schema::dropIfExists('email_templates');

        $ids = DB::table('permissions')->whereIn('slug', ['reminders.view', 'reminders.manage'])->pluck('id');
        if ($ids->isNotEmpty()) {
            DB::table('permission_role')->whereIn('permission_id', $ids)->delete();
            DB::table('permissions')->whereIn('id', $ids)->delete();
        }
    }

    private function grantPermissions(): void
    {
        $view = $this->permission('reminders.view', 'View reminder emails');
        $manage = $this->permission('reminders.manage', 'Manage reminder emails and schedules');

        $this->attach($view, ['super-admin', 'administrator', 'communication-manager', 'tax-staff', 'read-only']);
        $this->attach($manage, ['super-admin', 'administrator', 'communication-manager', 'tax-staff']);
    }

    private function permission(string $slug, string $name): int
    {
        $id = DB::table('permissions')->where('slug', $slug)->value('id');
        if ($id !== null) {
            return (int) $id;
        }

        return (int) DB::table('permissions')->insertGetId(['slug' => $slug, 'name' => $name]);
    }

    /**
     * @param  list<string>  $roles
     */
    private function attach(int $permissionId, array $roles): void
    {
        $roleIds = DB::table('roles')->whereIn('slug', $roles)->pluck('id');
        foreach ($roleIds as $roleId) {
            $exists = DB::table('permission_role')
                ->where('role_id', $roleId)
                ->where('permission_id', $permissionId)
                ->exists();
            if ($exists) {
                continue;
            }
            DB::table('permission_role')->insert([
                'role_id' => $roleId,
                'permission_id' => $permissionId,
            ]);
        }
    }

    private function seedStarter(): void
    {
        if (DB::table('email_templates')->exists()) {
            return;
        }

        $now = now();
        $templateId = DB::table('email_templates')->insertGetId([
            'name' => 'Licence expiry',
            'subject' => 'Your {licence_type} expires on {expiry_date}',
            'body' => "Dear {client_name},\n\nYour {licence_type} ({reference}) expires on {expiry_date}, {days_left} days from now. Please contact us to start the renewal.\n\nDev Consultancy Limited",
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $rules = [
            ['Trade License expiry', 'Trade License', json_encode([15, 7, 0]), 'active'],
            ['VAT return', 'VAT return', json_encode([7, 3]), 'active'],
            ['Income tax return', 'Income tax return', json_encode([30, 7]), 'active'],
            ['General notice', 'General notice', json_encode([]), 'manual'],
        ];

        foreach ($rules as [$name, $appliesTo, $offsets, $status]) {
            DB::table('reminder_rules')->insert([
                'name' => $name,
                'applies_to' => $appliesTo,
                'send_time' => '10:00',
                'email_template_id' => $templateId,
                'offsets' => $offsets,
                'status' => $status,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
};
