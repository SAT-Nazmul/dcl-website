<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Client;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $active = Client::query()->where('status', 'active');
        $byType = (clone $active)
            ->selectRaw('type as label, count(*) as total')
            ->groupBy('type')
            ->get();

        return view('backend.dashboard', [
            'activeClients' => (clone $active)->count(),
            'individuals' => (int) ($byType->firstWhere('label', 'individual')->total ?? 0),
            'companies' => (int) ($byType->firstWhere('label', 'company')->total ?? 0),
            'clientsByCountry' => (clone $active)
                ->selectRaw("coalesce(nullif(country, ''), 'Not set') as label, count(*) as total")
                ->groupBy('label')
                ->orderByDesc('total')
                ->get(),
            'clientsByService' => Client::query()
                ->where('clients.status', 'active')
                ->join('client_service', 'clients.id', '=', 'client_service.client_id')
                ->join('services', 'services.id', '=', 'client_service.service_id')
                ->selectRaw('services.name as label, count(distinct clients.id) as total')
                ->groupBy('services.name')
                ->orderByDesc('total')
                ->get(),
            'recentClients' => Client::query()->latest('id')->limit(5)->get(['id', 'client_code', 'name', 'status']),
            'recentBlogs' => Blog::query()->with('category:id,name')->latest('id')->limit(5)->get(['id', 'title', 'status', 'blog_category_id']),
        ]);
    }
}
