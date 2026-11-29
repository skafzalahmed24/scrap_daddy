<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Faq;
use App\Models\HomeSection;
use App\Models\HowStep;
use App\Models\StaticPage;

/** Public information pages: About us, Contact us, FAQs and Services. All content comes from the admin panel / database. */
class SitePagesController extends Controller
{
    public function about()
    {
        return view('site.about', [
            // an "about-us" page written in Admin > Pages replaces the default text
            'page' => StaticPage::where('slug', 'about-us')->first(),
            'steps' => HowStep::active(),
        ]);
    }

    public function contact()
    {
        return view('site.contact');
    }

    public function faqs()
    {
        return view('site.faqs', [
            'faqs' => Faq::where('status', 1)->orderBy('id')->get(),
        ]);
    }

    public function services()
    {
        return view('site.services', [
            'categories' => Category::where('status', 1)->orderBy('title')->get(),
            'steps' => HowStep::active(),
            'howSection' => HomeSection::where('key', 'how_it_works')->first(),
        ]);
    }

    /** Pages every app store asks for: a public Privacy Policy, Terms & Conditions and Help page. Text is edited in Admin > Pages. */
    public const LEGAL = [
        'privacy-policy' => ['/privacy-policy', 'Privacy Policy', 'fa-shield-halved', 'Privacy', 'How Scrap Daddy collects, uses and protects your information.'],
        'terms-and-conditions' => ['/terms-and-conditions', 'Terms & Conditions', 'fa-file-contract', 'Terms', 'The rules for using the Scrap Daddy website and app.'],
        'help-and-support' => ['/help-and-support', 'Help & Support', 'fa-headset', 'Help', 'Need a hand with a pickup, a payment or your account? Start here.'],
    ];

    public function legal(string $slug)
    {
        abort_unless(isset(self::LEGAL[$slug]), 404);
        [$path, $title, $icon, $badge, $intro] = self::LEGAL[$slug];

        $page = StaticPage::where('slug', $slug)->first() ?: new StaticPage(['title' => $title, 'content' => '<p>This page will be published soon.</p>']);
        $links = collect(self::LEGAL)->map(fn ($l) => ['path' => $l[0], 'title' => $l[1], 'icon' => $l[2]])
            ->push(['path' => '/faqs', 'title' => 'FAQs', 'icon' => 'fa-circle-question'])
            ->push(['path' => '/contact-us', 'title' => 'Contact us', 'icon' => 'fa-envelope'])->values();

        return view('site.legal', compact('page', 'path', 'icon', 'badge', 'intro', 'links'));
    }
}
