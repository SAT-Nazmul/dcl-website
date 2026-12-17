<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Setting;
use App\Models\SocialLink;
use App\Support\StoredImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(): View
    {
        return view('backend.settings.index');
    }

    public function contact(): View
    {
        return view('backend.settings.contact', ['setting' => $this->setting()]);
    }

    public function updateContact(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'phone_display' => ['required', 'string', 'max:40'],
            'phone_href' => ['required', 'string', 'max:80'],
            'whatsapp_number' => ['required', 'string', 'max:20'],
            'site_email' => ['required', 'email', 'max:160'],
        ]);
        $data['whatsapp_number'] = preg_replace('/\D/', '', $data['whatsapp_number']) ?? '';
        $data['show_floating_whatsapp'] = $request->boolean('show_floating_whatsapp');
        $data['show_floating_call'] = $request->boolean('show_floating_call');
        $this->setting()->update($data);

        return back()->with('toast', 'Contact settings saved');
    }

    public function office(): View
    {
        return view('backend.settings.office', ['setting' => $this->setting()]);
    }

    public function updateOffice(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'firm_name' => ['required', 'string', 'max:160'],
            'short_name' => ['required', 'string', 'max:40'],
            'person_name' => ['required', 'string', 'max:120'],
            'role' => ['required', 'string', 'max:120'],
            'qualifications' => ['required', 'string', 'max:240'],
            'address_line_1' => ['required', 'string', 'max:160'],
            'address_line_2' => ['required', 'string', 'max:160'],
            'map_url' => ['required', 'url', 'max:300'],
            'office_hours' => ['nullable', 'string', 'max:160'],
            'footer_line' => ['required', 'string', 'max:240'],
        ] + StoredImage::rules('logo'));
        unset($data['logo'], $data['remove_logo']);
        $setting = $this->setting();
        $data['logo_path'] = StoredImage::replace($setting->logo_path, $request->file('logo'), 'settings', $request->boolean('remove_logo'));
        $setting->update($data);

        return back()->with('toast', 'Office settings saved');
    }

    public function seo(): View
    {
        return view('backend.settings.seo', ['setting' => $this->setting()]);
    }

    public function updateSeo(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'seo_title' => ['required', 'string', 'max:160'],
            'seo_description' => ['required', 'string', 'max:300'],
            'home_title' => ['required', 'string', 'max:160'],
            'home_description' => ['required', 'string', 'max:300'],
        ] + StoredImage::rules('share_image'));
        unset($data['share_image'], $data['remove_share_image']);
        $setting = $this->setting();
        $data['share_image_path'] = StoredImage::replace($setting->share_image_path, $request->file('share_image'), 'settings', $request->boolean('remove_share_image'));
        $setting->update($data);

        return back()->with('toast', 'SEO settings saved');
    }

    public function enquiries(): View
    {
        return view('backend.settings.enquiries', ['setting' => $this->setting()]);
    }

    public function updateEnquiries(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'enquiry_notify_email' => ['required', 'email', 'max:160'],
        ]);
        $data['enquiry_notify_enabled'] = $request->boolean('enquiry_notify_enabled');
        $this->setting()->update($data);

        return back()->with('toast', 'Enquiry notice saved');
    }

    public function banner(): View
    {
        return view('backend.settings.banner', [
            'banner' => Banner::query()->orderBy('sort_order')->orderBy('id')->first() ?? new Banner([
                'primary_label' => 'Get consultation',
                'primary_path' => '/consultation',
                'secondary_label' => 'See services',
                'secondary_path' => '/services',
                'sort_order' => 1,
                'is_active' => true,
            ]),
        ]);
    }

    public function updateBanner(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'eyebrow' => ['required', 'string', 'max:160'],
            'headline' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'max:500'],
            'primary_label' => ['required', 'string', 'max:40'],
            'primary_path' => ['required', 'string', 'max:160'],
            'secondary_label' => ['nullable', 'string', 'max:40'],
            'secondary_path' => ['nullable', 'string', 'max:160'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ] + StoredImage::rules());
        unset($data['image'], $data['remove_image']);
        $data['is_active'] = true;
        $data['sort_order'] = (int) ($data['sort_order'] ?? 1);
        $banner = Banner::query()->orderBy('sort_order')->orderBy('id')->first();
        $data['image_path'] = StoredImage::replace($banner?->image_path, $request->file('image'), 'banners', $request->boolean('remove_image'));
        if ($banner) {
            $banner->update($data);
        } else {
            Banner::query()->create($data);
        }

        return back()->with('toast', 'Home banner saved');
    }

    public function social(): View
    {
        $links = SocialLink::query()->orderBy('sort_order')->orderBy('id')->get();
        if ($links->isEmpty()) {
            foreach (['Facebook', 'LinkedIn', 'YouTube', 'Instagram'] as $index => $platform) {
                $links->push(new SocialLink(['platform' => $platform, 'url' => '', 'sort_order' => $index + 1, 'is_visible' => false]));
            }
        }

        return view('backend.settings.social', ['links' => $links]);
    }

    public function updateSocial(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'links' => ['required', 'array'],
            'links.*.platform' => ['required', 'string', 'max:40'],
            'links.*.url' => ['nullable', 'url', 'max:240'],
            'links.*.sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
        SocialLink::query()->delete();
        foreach (array_values($data['links']) as $index => $link) {
            $url = trim((string) ($link['url'] ?? ''));
            SocialLink::query()->create([
                'platform' => $link['platform'],
                'url' => $url !== '' ? $url : null,
                'sort_order' => (int) ($link['sort_order'] ?? ($index + 1)),
                'is_visible' => $url !== '',
            ]);
        }

        return back()->with('toast', 'Social links saved');
    }

    private function setting(): Setting
    {
        return Setting::query()->firstOrFail();
    }
}
