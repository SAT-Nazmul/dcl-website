<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Support\PublicSite;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('frontend.about');
    }

    public function services(): View
    {
        return view('frontend.services');
    }

    public function service(string $slug): View|Response
    {
        $service = collect(app(PublicSite::class)->data()['services'])->firstWhere('slug', $slug);

        if ($service === null) {
            return response()->view('frontend.service', ['service' => null], 404);
        }

        return view('frontend.service', ['service' => $service]);
    }

    public function blog(?string $category = null): View
    {
        return view('frontend.blog', ['categorySlug' => $category ?? '']);
    }

    public function article(string $slug): View|Response
    {
        $article = collect(app(PublicSite::class)->data()['blogs'])->firstWhere('slug', $slug);

        if ($article === null) {
            return response()->view('frontend.article', ['article' => null], 404);
        }

        return view('frontend.article', ['article' => $article]);
    }

    public function contact(): View
    {
        return view('frontend.contact');
    }

    public function consultation(Request $request): View
    {
        $slug = (string) $request->query('service', '');
        $service = collect(app(PublicSite::class)->data()['services'])->firstWhere('slug', $slug);

        return view('frontend.consultation', [
            'requestedService' => $service,
        ]);
    }
}
