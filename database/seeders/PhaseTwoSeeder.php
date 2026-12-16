<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\BlogCategory;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Service;
use App\Models\Setting;
use App\Models\SocialLink;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PhaseTwoSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'dashboard.view' => 'View the dashboard',
            'clients.view' => 'View clients',
            'clients.manage' => 'Create and edit clients',
            'clients.sensitive' => 'View TIN, BIN, and registration numbers',
            'clients.import' => 'Import clients',
            'services.manage' => 'Manage services',
            'blogs.manage' => 'Manage blog',
            'users.manage' => 'Manage staff accounts',
            'settings.manage' => 'Manage site settings',
            'enquiries.view' => 'View website enquiries',
            'reminders.view' => 'View reminder emails',
            'reminders.manage' => 'Manage reminder emails and schedules',
        ];

        foreach ($permissions as $slug => $name) {
            Permission::query()->updateOrCreate(['slug' => $slug], ['name' => $name]);
        }

        $roles = [
            'super-admin' => ['Super Admin', array_keys($permissions)],
            'administrator' => ['Administrator', array_values(array_diff(array_keys($permissions), ['users.manage']))],
            'content-editor' => ['Content Editor', ['dashboard.view', 'services.manage', 'blogs.manage']],
            'tax-staff' => ['Tax / VAT Staff', ['dashboard.view', 'clients.view', 'clients.manage', 'clients.sensitive', 'clients.import', 'reminders.view', 'reminders.manage']],
            'communication-manager' => ['Communication Manager', ['dashboard.view', 'clients.view', 'enquiries.view', 'reminders.view', 'reminders.manage']],
            'read-only' => ['Read-only', ['dashboard.view', 'clients.view', 'reminders.view']],
        ];

        foreach ($roles as $slug => [$name, $granted]) {
            $role = Role::query()->updateOrCreate(['slug' => $slug], ['name' => $name]);
            $role->permissions()->sync(Permission::query()->whereIn('slug', $granted)->pluck('id'));
        }

        $roleId = Role::query()->where('slug', 'super-admin')->value('id');
        $admin = User::query()->where('email', 'admin@dcl.local')->first();

        if ($admin === null) {
            User::query()->create([
                'name' => 'DCL Admin',
                'email' => 'admin@dcl.local',
                'password' => $this->adminSeedPassword(),
                'role_id' => $roleId,
            ]);
        } else {
            $admin->name = 'DCL Admin';
            $admin->role_id = $roleId;
            $admin->save();
        }

        foreach (['Tax', 'VAT', 'Licensing', 'Company', 'General'] as $name) {
            BlogCategory::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name],
            );
        }

        $order = 0;
        foreach ($this->services() as $group) {
            foreach ($group['services'] as $service) {
                $order++;
                Service::query()->updateOrCreate(
                    ['slug' => $service['slug']],
                    [
                        'name' => $service['name'],
                        'summary' => $service['summary'],
                        'body' => $service['body'],
                        'group_slug' => $group['slug'],
                        'group_name' => $group['name'],
                        'group_summary' => $group['summary'],
                        'display_order' => $order,
                        'status' => 'published',
                    ],
                );
            }
        }

        $this->seedSiteSettings();
    }

    /**
     * Local and testing can use the built-in password. Any other environment
     * must set ADMIN_SEED_PASSWORD. Only a new admin account reads it.
     */
    private function adminSeedPassword(): string
    {
        $password = env('ADMIN_SEED_PASSWORD');
        if (is_string($password) && $password !== '') {
            return $password;
        }

        if (app()->environment('local', 'testing')) {
            return 'dcl-local-admin';
        }

        throw new \RuntimeException('Set ADMIN_SEED_PASSWORD before creating the admin account.');
    }

    public function seedSiteSettings(): void
    {
        $permission = Permission::query()->updateOrCreate(
            ['slug' => 'settings.manage'],
            ['name' => 'Manage site settings'],
        );

        Role::query()->whereIn('slug', ['super-admin', 'administrator'])->each(function (Role $role) use ($permission) {
            $role->permissions()->syncWithoutDetaching([$permission->id]);
        });

        if (! Setting::query()->exists()) {
            Setting::query()->create([
                'firm_name' => 'Dev Consultancy Limited',
                'short_name' => 'DCL',
                'person_name' => 'Gourango Narayan Dev',
                'role' => 'Managing Director & CEO',
                'qualifications' => 'M.com, LLB, LLM, CA(cc)',
                'address_line_1' => 'Level # 8, 166/167, Alrazi Complex',
                'address_line_2' => 'Purana Paltan, Dhaka-1000',
                'map_url' => 'https://www.google.com/maps/search/?api=1&query=Alrazi+Complex+Purana+Paltan+Dhaka',
                'office_hours' => null,
                'footer_line' => 'Tax, VAT and company services, led by Gourango Narayan Dev.',
                'phone_display' => '01730-710435',
                'phone_href' => 'tel:+8801730710435',
                'whatsapp_number' => '8801730710435',
                'site_email' => 'gourango.dcl@gmail.com',
                'show_floating_whatsapp' => true,
                'show_floating_call' => true,
                'seo_title' => 'Dev Consultancy Limited',
                'seo_description' => 'Tax, VAT and company services from Dev Consultancy Limited in Purana Paltan, Dhaka.',
                'home_title' => 'Dev Consultancy Limited | Tax, VAT and company services in Dhaka',
                'home_description' => 'Dev Consultancy Limited, led by Gourango Narayan Dev in Purana Paltan, offers tax, VAT, TIN, accounts, licensing, company formation, and intellectual property support.',
                'enquiry_notify_email' => 'gourango.dcl@gmail.com',
                'enquiry_notify_enabled' => false,
            ]);
        }

        if (! Banner::query()->exists()) {
            Banner::query()->create([
                'eyebrow' => 'Tax · VAT · Company services — Dhaka',
                'headline' => 'Tax, VAT and company work, from one Dhaka office.',
                'body' => 'Dev Consultancy Limited is led by Gourango Narayan Dev, Managing Director & CEO. The services on this site are the ones printed on the firm’s card.',
                'primary_label' => 'Get consultation',
                'primary_path' => '/consultation',
                'secondary_label' => 'See services',
                'secondary_path' => '/services',
                'sort_order' => 1,
                'is_active' => true,
            ]);
        }

        foreach (['Facebook', 'LinkedIn', 'YouTube', 'Instagram'] as $index => $platform) {
            SocialLink::query()->firstOrCreate(
                ['platform' => $platform],
                ['url' => null, 'sort_order' => $index + 1, 'is_visible' => false],
            );
        }
    }

    /**
     * @return list<array{slug: string, name: string, summary: string, services: list<array{slug: string, name: string, summary: string, body: string}>}>
     */
    private function services(): array
    {
        return [
            ['slug' => 'tax-vat-tin', 'name' => 'Tax, VAT & TIN', 'summary' => 'Tax, VAT, TIN, and VAT registration, as named on the card.', 'services' => [
                ['slug' => 'tax', 'name' => 'Tax', 'summary' => 'Income tax consultancy.', 'body' => 'Tax consultancy for the matter a client brings to the office. This page does not set rates, exemptions, or filing dates. Those depend on the facts and the law in force, and they are confirmed when the work is agreed.'],
                ['slug' => 'vat', 'name' => 'VAT', 'summary' => 'VAT consultancy.', 'body' => 'VAT support for the business in front of the office. The documents and the scope are confirmed before work starts.'],
                ['slug' => 'tin', 'name' => 'TIN', 'summary' => 'TIN support.', 'body' => 'Support with a TIN. What is required depends on the person or the business. DCL confirms the documents before work starts.'],
                ['slug' => 'vat-registration', 'name' => 'VAT Registration', 'summary' => 'VAT registration. The card prints this as VAT Reg.', 'body' => 'Support with VAT registration. The card names it VAT Reg. The steps depend on the business, and the registering office decides the registration.'],
            ]],
            ['slug' => 'accounts', 'name' => 'Accounts', 'summary' => 'Accounts preparation, with internal audit and accounts.', 'services' => [
                ['slug' => 'accounts-preparation', 'name' => 'Accounts Preparation', 'summary' => 'Preparation of accounts.', 'body' => 'Accounts preparation, as named on the card. The records the client can provide decide what can be prepared.'],
                ['slug' => 'internal-audit-and-accounts', 'name' => 'Internal Audit & Accounts', 'summary' => 'Internal audit and accounts.', 'body' => 'Internal audit and accounts, as named on the card. This page does not say that a statutory audit opinion will be issued.'],
            ]],
            ['slug' => 'licensing', 'name' => 'Licensing', 'summary' => 'Trade license, BIDA, IRC, and ERC.', 'services' => [
                ['slug' => 'trade-license', 'name' => 'Trade License', 'summary' => 'Trade license support.', 'body' => 'Support with a trade license. What the authority asks for depends on the business and where it operates.'],
                ['slug' => 'bida', 'name' => 'BIDA', 'summary' => 'BIDA-related support.', 'body' => 'BIDA-related support, as named on the card. The scope is confirmed for the investment or the business in question.'],
                ['slug' => 'irc', 'name' => 'IRC', 'summary' => 'Import registration certificate.', 'body' => 'Support toward an import registration certificate. The card names this IRC. The issuing office decides the certificate.'],
                ['slug' => 'erc', 'name' => 'ERC', 'summary' => 'Export registration certificate.', 'body' => 'Support toward an export registration certificate. The card names this ERC. The issuing office decides the certificate.'],
            ]],
            ['slug' => 'intellectual-property', 'name' => 'Trade Mark, Copyright & Patent', 'summary' => 'Trade mark, copyright, and patent registration.', 'services' => [
                ['slug' => 'trade-mark', 'name' => 'Trade Mark', 'summary' => 'Trade mark registration support.', 'body' => 'Support with trade mark registration. Whether a mark is registered is decided by the relevant office.'],
                ['slug' => 'copyright', 'name' => 'Copyright', 'summary' => 'Copyright registration support. The card prints this as Copy Right.', 'body' => 'Support with copyright registration. The card writes this as Copy Right. Registration is decided by the relevant office.'],
                ['slug' => 'patent-registration', 'name' => 'Patent Registration', 'summary' => 'Patent registration support.', 'body' => 'Support with patent registration. Whether a patent is granted is decided by the relevant office.'],
            ]],
            ['slug' => 'company', 'name' => 'Company & Secretarial', 'summary' => 'Memorandum, name clearance, incorporation, and secretarial services and company law.', 'services' => [
                ['slug' => 'drafting-memorandum', 'name' => 'Drafting Memorandum', 'summary' => 'Drafting a memorandum.', 'body' => 'Drafting a memorandum, as named on the card. The draft follows the instructions and the facts the client provides.'],
                ['slug' => 'name-clearance', 'name' => 'Name Clearance', 'summary' => 'Facilitating name clearance.', 'body' => 'The card describes this as facilitating in getting name clearance. The clearance itself is decided by the registering office.'],
                ['slug' => 'certificate-of-incorporation', 'name' => 'Certificate of Incorporation', 'summary' => 'Support toward a certificate of incorporation.', 'body' => 'Support toward a certificate of incorporation. The card names the certificate. The registering authority issues it.'],
                ['slug' => 'secretarial-services', 'name' => 'Secretarial Services & Company Law', 'summary' => 'Secretarial services and company law.', 'body' => 'Secretarial services and company-law matters, as named on the card. The work is agreed item by item. It is not a standing appointment until the office confirms it.'],
            ]],
        ];
    }
}
