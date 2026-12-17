<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnquiryController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $enquiries = Enquiry::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($inner) use ($q) {
                    $inner->where('name', 'like', "%{$q}%")
                        ->orWhere('phone', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('message', 'like', "%{$q}%");
                });
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();
        $services = Service::query()->pluck('name', 'slug');

        return view('backend.enquiries.index', compact('enquiries', 'q', 'services'));
    }

    public function show(Enquiry $enquiry): View
    {
        $service = $enquiry->service_slug
            ? Service::query()->where('slug', $enquiry->service_slug)->value('name')
            : null;

        return view('backend.enquiries.show', [
            'enquiry' => $enquiry,
            'serviceName' => $service,
        ]);
    }
}
