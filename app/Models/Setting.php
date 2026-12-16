<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'firm_name',
        'short_name',
        'person_name',
        'role',
        'qualifications',
        'address_line_1',
        'address_line_2',
        'map_url',
        'office_hours',
        'footer_line',
        'logo_path',
        'phone_display',
        'phone_href',
        'whatsapp_number',
        'site_email',
        'show_floating_whatsapp',
        'show_floating_call',
        'seo_title',
        'seo_description',
        'share_image_path',
        'home_title',
        'home_description',
        'enquiry_notify_email',
        'enquiry_notify_enabled',
    ];

    protected function casts(): array
    {
        return [
            'show_floating_whatsapp' => 'boolean',
            'show_floating_call' => 'boolean',
            'enquiry_notify_enabled' => 'boolean',
        ];
    }

    public static function publicUrl(?string $path): ?string
    {
        return $path ? url('/storage/'.$path) : null;
    }

    /**
     * @return array<string, mixed>
     */
    public function publicPayload(): array
    {
        return [
            'firm_name' => $this->firm_name,
            'short_name' => $this->short_name,
            'person_name' => $this->person_name,
            'role' => $this->role,
            'qualifications' => $this->qualifications,
            'address_line_1' => $this->address_line_1,
            'address_line_2' => $this->address_line_2,
            'map_url' => $this->map_url,
            'office_hours' => $this->office_hours ?? '',
            'footer_line' => $this->footer_line,
            'logo_url' => self::publicUrl($this->logo_path),
            'phone_display' => $this->phone_display,
            'phone_href' => $this->phone_href,
            'whatsapp_number' => $this->whatsapp_number,
            'whatsapp_href' => 'https://wa.me/'.$this->whatsapp_number,
            'site_email' => $this->site_email,
            'show_floating_whatsapp' => $this->show_floating_whatsapp,
            'show_floating_call' => $this->show_floating_call,
            'seo_title' => $this->seo_title,
            'seo_description' => $this->seo_description,
            'share_image_url' => self::publicUrl($this->share_image_path),
            'home_title' => $this->home_title,
            'home_description' => $this->home_description,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function adminPayload(): array
    {
        return [
            ...$this->publicPayload(),
            'enquiry_notify_email' => $this->enquiry_notify_email,
            'enquiry_notify_enabled' => $this->enquiry_notify_enabled,
        ];
    }
}
