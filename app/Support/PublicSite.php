<?php

namespace App\Support;

use App\Models\Banner;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\Service;
use App\Models\Setting;
use App\Models\SocialLink;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Throwable;

class PublicSite
{
    /** @var array<string, mixed>|null */
    private ?array $data = null;

    /**
     * @return array<string, mixed>
     */
    public function data(): array
    {
        return $this->data ??= $this->load();
    }

    /**
     * @return array<string, mixed>
     */
    private function load(): array
    {
        $catalogueError = '';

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
            $banners = Schema::hasTable('banners')
                ? Banner::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get()
                : collect();
            $blogs = Schema::hasTable('blogs')
                ? Blog::query()->with('category')->where('status', 'published')->latest('published_at')->get()
                : collect();
            $categories = Schema::hasTable('blog_categories')
                ? BlogCategory::query()->orderBy('name')->get(['slug', 'name'])
                : collect();
        } catch (Throwable) {
            $settings = null;
            $links = collect();
            $services = collect();
            $banners = collect();
            $blogs = collect();
            $categories = collect();
            $catalogueError = 'The site content could not be loaded.';
        }

        $payload = $settings?->publicPayload() ?? [];
        $fallback = $this->fallback();
        $grouped = $this->groupServices($services);
        $bannerPayload = $banners->map(fn (Banner $banner) => [
            'eyebrow' => $banner->eyebrow,
            'headline' => $banner->headline,
            'body' => $banner->body,
            'primaryLabel' => $banner->primary_label,
            'primaryPath' => $banner->primary_path,
            'secondaryLabel' => $banner->secondary_label ?? '',
            'secondaryPath' => $banner->secondary_path ?? '',
            'imageUrl' => Setting::publicUrl($banner->image_path),
        ])->values()->all();

        $phoneDisplay = $payload['phone_display'] ?? $fallback['phoneDisplay'];
        $whatsappNumber = $payload['whatsapp_number'] ?? $fallback['whatsappNumber'];

        return [
            'catalogueError' => $catalogueError,
            'site' => [
                'name' => $payload['firm_name'] ?? $fallback['name'],
                'phoneHref' => $payload['phone_href'] ?? $fallback['phoneHref'],
                'phoneDisplay' => $phoneDisplay,
                'email' => $payload['site_email'] ?? $fallback['email'],
                'addressLines' => [
                    $payload['address_line_1'] ?? $fallback['addressLines'][0],
                    $payload['address_line_2'] ?? $fallback['addressLines'][1],
                ],
                'logoUrl' => $payload['logo_url'] ?? null,
                'footerLine' => $payload['footer_line'] ?? $fallback['footerLine'],
                'role' => $payload['role'] ?? $fallback['role'],
                'person' => $payload['person_name'] ?? $fallback['person'],
                'qualifications' => $payload['qualifications'] ?? $fallback['qualifications'],
                'socialLinks' => $links->map(fn (SocialLink $link) => $link->publicPayload())->values()->all(),
                'whatsappNumber' => $whatsappNumber,
                'whatsappLabel' => $this->whatsappLabel($phoneDisplay, $whatsappNumber),
                'whatsappHref' => $payload['whatsapp_href'] ?? $fallback['whatsappHref'],
                'mapHref' => $payload['map_url'] ?? $fallback['mapHref'],
                'officeHours' => $payload['office_hours'] ?? '',
                'showFloatingWhatsapp' => (bool) ($payload['show_floating_whatsapp'] ?? $fallback['showFloatingWhatsapp']),
                'showFloatingCall' => (bool) ($payload['show_floating_call'] ?? $fallback['showFloatingCall']),
                'seoTitle' => $payload['seo_title'] ?? $fallback['seoTitle'],
                'seoDescription' => $payload['seo_description'] ?? $fallback['seoDescription'],
                'shareImageUrl' => $payload['share_image_url'] ?? null,
                'homeTitle' => $payload['home_title'] ?? $fallback['homeTitle'],
                'homeDescription' => $payload['home_description'] ?? $fallback['homeDescription'],
                'banners' => $bannerPayload !== [] ? $bannerPayload : [$fallback['banner']],
            ],
            'groups' => $grouped,
            'services' => collect($grouped)->flatMap(fn (array $group) => $group['services'])->values()->all(),
            'blogs' => $blogs->map(fn (Blog $blog) => [
                'slug' => $blog->slug,
                'title' => $blog->title,
                'excerpt' => $blog->excerpt,
                'body' => $blog->body,
                'category' => $blog->category?->name ?? '',
                'category_slug' => $blog->category?->slug ?? '',
                'published_on' => $blog->published_at?->toDateString(),
                'published_label' => $blog->published_at?->format('j M Y') ?? '',
                'image_url' => $blog->image_url,
                'source_url' => $blog->source_url,
                'issuing_authority' => $blog->issuing_authority,
                'reference' => $blog->reference,
            ])->all(),
            'categories' => $categories->map(fn (BlogCategory $category) => [
                'slug' => $category->slug,
                'name' => $category->name,
            ])->all(),
        ];
    }

    /**
     * @param  Collection<int, Service>  $services
     * @return list<array<string, mixed>>
     */
    private function groupServices(Collection $services): array
    {
        $groups = [];

        foreach ($services as $service) {
            $slug = (string) $service->group_slug;
            if (! isset($groups[$slug])) {
                $groups[$slug] = [
                    'slug' => $slug,
                    'name' => $service->group_name,
                    'summary' => $service->group_summary,
                    'services' => [],
                ];
            }

            $groups[$slug]['services'][] = [
                'slug' => $service->slug,
                'name' => $service->name,
                'summary' => $service->summary,
                'body' => $service->body,
                'group_slug' => $service->group_slug,
                'group_name' => $service->group_name,
                'group_summary' => $service->group_summary,
            ];
        }

        return array_values($groups);
    }

    private function whatsappLabel(string $phoneDisplay, string $whatsappNumber): string
    {
        $local = preg_replace('/^0/', '', preg_replace('/\D/', '', $phoneDisplay) ?? '') ?? '';

        if (strlen($local) >= 8 && str_ends_with($whatsappNumber, $local)) {
            return $phoneDisplay;
        }

        return $whatsappNumber;
    }

    /**
     * @return array<string, mixed>
     */
    private function fallback(): array
    {
        return [
            'name' => 'Dev Consultancy Limited',
            'person' => 'Gourango Narayan Dev',
            'qualifications' => 'M.com, LLB, LLM, CA(cc)',
            'role' => 'Managing Director & CEO',
            'addressLines' => [
                'Level # 8, 166/167, Alrazi Complex',
                'Purana Paltan, Dhaka-1000',
            ],
            'phoneDisplay' => '01730-710435',
            'phoneHref' => 'tel:+8801730710435',
            'whatsappNumber' => '8801730710435',
            'whatsappHref' => 'https://wa.me/8801730710435',
            'email' => 'gourango.dcl@gmail.com',
            'mapHref' => 'https://www.google.com/maps/search/?api=1&query=Alrazi+Complex+Purana+Paltan+Dhaka',
            'footerLine' => 'Tax, VAT and company services, led by Gourango Narayan Dev.',
            'showFloatingWhatsapp' => true,
            'showFloatingCall' => true,
            'seoTitle' => 'Dev Consultancy Limited',
            'seoDescription' => 'Tax, VAT and company services from Dev Consultancy Limited in Purana Paltan, Dhaka.',
            'homeTitle' => 'Dev Consultancy Limited | Tax, VAT and company services in Dhaka',
            'homeDescription' => 'Dev Consultancy Limited, led by Gourango Narayan Dev in Purana Paltan, offers tax, VAT, TIN, accounts, licensing, company formation, and intellectual property support.',
            'banner' => [
                'eyebrow' => 'Tax · VAT · Company services — Dhaka',
                'headline' => 'Tax, VAT and company work, from one Dhaka office.',
                'body' => 'Dev Consultancy Limited is led by Gourango Narayan Dev, Managing Director & CEO. The services on this site are the ones printed on the firm’s card.',
                'primaryLabel' => 'Get consultation',
                'primaryPath' => '/consultation',
                'secondaryLabel' => 'See services',
                'secondaryPath' => '/services',
                'imageUrl' => null,
            ],
        ];
    }
}
