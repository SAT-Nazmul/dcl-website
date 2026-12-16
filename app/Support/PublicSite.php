<?php

namespace App\Support;

use App\Models\Service;
use App\Models\Setting;
use App\Models\SocialLink;
use Illuminate\Support\Facades\Schema;
use Throwable;

class PublicSite
{
    /** @var array{site: array<string, mixed>, groups: list<array<string, mixed>>}|null */
    private ?array $data = null;

    /**
     * @return array{site: array<string, mixed>, groups: list<array<string, mixed>>}
     */
    public function data(): array
    {
        return $this->data ??= $this->load();
    }

    /**
     * @return array{site: array<string, mixed>, groups: list<array<string, mixed>>}
     */
    private function load(): array
    {
        try {
            $settings = Schema::hasTable('settings') ? Setting::query()->first() : null;
            $links = Schema::hasTable('social_links')
                ? SocialLink::query()
                    ->where('is_visible', true)
                    ->whereNotNull('url')
                    ->where('url', '!=', '')
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get()
                : collect();
            $services = Schema::hasTable('services')
                ? Service::query()->where('status', 'published')->orderBy('display_order')->orderBy('id')->get()
                : collect();
        } catch (Throwable) {
            $settings = null;
            $links = collect();
            $services = collect();
        }

        $payload = $settings?->publicPayload() ?? [];

        $groups = [];
        foreach ($services as $service) {
            $slug = (string) $service->group_slug;
            if (! isset($groups[$slug])) {
                $groups[$slug] = [
                    'slug' => $slug,
                    'name' => $service->group_name,
                    'summary' => $service->group_summary,
                ];
            }
        }

        return [
            'site' => [
                'name' => $payload['firm_name'] ?? 'Dev Consultancy Limited',
                'phoneHref' => $payload['phone_href'] ?? '#',
                'phoneDisplay' => $payload['phone_display'] ?? '',
                'email' => $payload['site_email'] ?? '',
                'addressLines' => [
                    $payload['address_line_1'] ?? '',
                    $payload['address_line_2'] ?? '',
                ],
                'logoUrl' => $payload['logo_url'] ?? null,
                'footerLine' => $payload['footer_line'] ?? '',
                'role' => $payload['role'] ?? '',
                'person' => $payload['person_name'] ?? '',
                'qualifications' => $payload['qualifications'] ?? '',
                'socialLinks' => $links->map(fn (SocialLink $link) => $link->publicPayload())->values()->all(),
                'whatsappHref' => $payload['whatsapp_href'] ?? '#',
                'mapHref' => $payload['map_url'] ?? '#',
                'officeHours' => $payload['office_hours'] ?? '',
                'showFloatingWhatsapp' => (bool) ($payload['show_floating_whatsapp'] ?? false),
                'showFloatingCall' => (bool) ($payload['show_floating_call'] ?? false),
                'seoTitle' => $payload['seo_title'] ?? 'Dev Consultancy Limited',
                'seoDescription' => $payload['seo_description'] ?? '',
                'homeTitle' => $payload['home_title'] ?? '',
                'homeDescription' => $payload['home_description'] ?? '',
            ],
            'groups' => array_values($groups),
        ];
    }
}
