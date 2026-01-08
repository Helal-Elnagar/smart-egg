<?php

namespace Modules\Landing\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Content\Models\Faq;
use Modules\Content\Models\Page;

class LandingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function home()
    {
        $faqs = Faq::query()
            ->where('is_active', true)
            ->orderByRaw('COALESCE(sort_order, 999999), id')
            ->limit(10)
            ->get();

        // Get main pages
        $aboutPage = Page::query()->where('slug', 'about-us')->where('is_active', true)->first();
        $policyPage = Page::query()->where('slug', 'policy')->where('is_active', true)->first();
        $termsPage = Page::query()->where('slug', 'terms')->where('is_active', true)->first();

        $aboutContent = null;
        if ($aboutPage) {
            $aboutContent = $aboutPage->getTranslation('content', app()->getLocale());
        }

        // Get landing settings
        $settings = \Modules\Landing\App\Models\LandingSetting::getAllSettings();

        return view('landing::pages.home', compact('faqs', 'aboutContent', 'settings', 'aboutPage', 'policyPage', 'termsPage'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('landing::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {}

    /**
     * Show the specified resource.
     */
    public function page(string $slug)
    {
        // Map URL slugs to database slugs
        $slugMap = [
            'privacy' => 'policy',
            'refund' => 'refund-policy',
            'about' => 'about-us',
        ];
        $mapped = $slugMap[$slug] ?? $slug;

        $page = Page::query()->where('slug', $mapped)->where('is_active', true)->first();
        $faqs = null;
        if ($slug === 'faq') {
            $faqs = Faq::query()
                ->where('is_active', true)
                ->orderByRaw('COALESCE(sort_order, 999999), id')
                ->get();
        }

        // Get landing settings
        $settings = \Modules\Landing\App\Models\LandingSetting::getAllSettings();

        $view = "landing::pages.$slug";
        if (view()->exists($view)) {
            if ($page) {
                $locale = app()->getLocale();
                $title = $page->getTranslation('title', $locale);
                $content = $page->getTranslation('content', $locale);

                return view($view, compact('title', 'content', 'faqs', 'settings'));
            }

            return view($view, compact('faqs', 'settings'));
        }

        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('landing::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {}
}
