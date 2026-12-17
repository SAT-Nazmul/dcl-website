<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEnquiryRequest;
use App\Models\Enquiry;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Throwable;

class EnquiryController extends Controller
{
    public function store(StoreEnquiryRequest $request): RedirectResponse
    {
        $enquiry = Enquiry::query()->create($request->validated());
        $this->notify($enquiry);

        return redirect()->back()->with('enquiry_sent', true);
    }

    private function notify(Enquiry $enquiry): void
    {
        $settings = Setting::query()->first();
        if ($settings === null || ! $settings->enquiry_notify_enabled || $settings->enquiry_notify_email === '') {
            return;
        }

        $service = $enquiry->service_slug ? "\nService: {$enquiry->service_slug}" : '';
        $body = "Name: {$enquiry->name}\nPhone: {$enquiry->phone}\nEmail: {$enquiry->email}\nPage: {$enquiry->source}{$service}\n\n{$enquiry->message}";

        try {
            Mail::raw($body, function ($message) use ($settings, $enquiry) {
                $message->to($settings->enquiry_notify_email)
                    ->subject('New website enquiry from '.$enquiry->name);
            });
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
