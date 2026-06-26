<?php

namespace App\Http\Controllers;

use App\Models\HomePage;

class FrontendController extends Controller
{
    private function simplePage(string $title, string $intro, array $items = [], array $cta = []): \Illuminate\View\View
    {
        return view('frontend.page', [
            'pageTitle' => $title,
            'intro' => $intro,
            'items' => $items,
            'cta' => $cta,
        ]);
    }

    public function home()
    {
        $homePage = HomePage::current();

        view()->share('homePage', $homePage);

        return view('frontend.home', compact('homePage'));
    }

    public function about()
    {
        return view('frontend.about');
    }

    public function management()
    {
        return view('frontend.management');
    }

    public function facilities()
    {
        return view('frontend.facilities');
    }

    public function appointment()
    {
        return view('frontend.appointment');
    }

    public function audio()
    {
        return view('frontend.audio');
    }

    public function contact()
    {
        return view('frontend.contact');
    }

    public function structure()
    {
        return view('frontend.structure');
    }

    public function faq()
    {
        return view('frontend.faq');
    }

    public function organogram()
    {
        return view('frontend.organogram');
    }

    public function departments()
    {
        return view('frontend.departments');
    }

    public function surgical()
    {
        return view('frontend.surgical');
    }

    public function maternalChild()
    {
        return view('frontend.maternal-child');
    }

    public function diagnostic()
    {
        return view('frontend.diagnostic');
    }

    public function emergency()
    {
        return view('frontend.emergency');
    }

    public function medical()
    {
        return view('frontend.medical');
    }

    public function services()
    {
        return view('frontend.services');
    }

    public function doctors()
    {
        return view('frontend.doctors');
    }

    public function news()
    {
        return view('frontend.news');
    }

    public function photos()
    {
        return view('frontend.photos');
    }

    public function videos()
    {
        return view('frontend.videos');
    }

    public function events()
    {
        return view('frontend.events');
    }

    public function onlineApplication()
    {
        return view('frontend.online-application');
    }

    public function online_application()
    {
        return $this->onlineApplication();
    }

    public function downloads()
    {
        return view('frontend.downloads');
    }


    public function testimonials()
    {
        return view('frontend.testimonials');
    }

    public function vacancies()
    {
        return view('frontend.vacancies');
    }

    }
