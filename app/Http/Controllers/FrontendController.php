<?php

namespace App\Http\Controllers;

use App\Models\AboutPage;
use App\Models\AppointmentRequest;
use App\Models\AudioClip;
use App\Models\ContactMessage;
use App\Models\ContactPage;
use App\Models\Department;
use App\Models\DepartmentUnit;
use App\Models\Doctor;
use App\Models\Download;
use App\Models\Event;
use App\Models\Facility;
use App\Models\Faq;
use App\Models\HomePage;
use App\Models\JobApplication;
use App\Models\LeadershipMember;
use App\Models\NewsPost;
use App\Models\Photo;
use App\Models\OrganizationPage;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\Vacancy;
use App\Models\Video;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function home()
    {
        $homePage = HomePage::current();

        view()->share('homePage', $homePage);

        return view('frontend.home', compact('homePage'));
    }

    public function about()
    {
        return view('frontend.about', [
            'aboutPage' => AboutPage::current(),
        ]);
    }

    public function management()
    {
        $leaders = LeadershipMember::orderBy('order')->get()->groupBy('tier');

        return view('frontend.management', [
            'directorGeneral' => $leaders->get(LeadershipMember::TIER_DIRECTOR_GENERAL, collect())->first(),
            'deputyDirectors' => $leaders->get(LeadershipMember::TIER_DEPUTY_DIRECTOR, collect()),
            'seniorManagement' => $leaders->get(LeadershipMember::TIER_SENIOR_MANAGEMENT, collect()),
        ]);
    }

    public function facilities()
    {
        $facilities = Facility::orderBy('order')->get();

        return view('frontend.facilities', [
            'facilities' => $facilities,
            'highlights' => [
                ['value' => '24/7', 'label' => 'Emergency Support'],
                ['value' => $facilities->count().'+', 'label' => 'Core Patient Facilities'],
                ['value' => 'Safe', 'label' => 'Care Environment'],
            ],
        ]);
    }

    public function appointment()
    {
        return view('frontend.appointment', [
            'departments' => Department::orderBy('order')->get(),
            'doctors' => Doctor::orderBy('order')->pluck('name'),
        ]);
    }

    public function audio()
    {
        return view('frontend.audio', [
            'audioClips' => AudioClip::orderBy('order')->get(),
        ]);
    }

    public function contact()
    {
        return view('frontend.contact', [
            'contactPage' => ContactPage::current(),
        ]);
    }

    public function submitContact(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string'],
        ]);

        ContactMessage::create($data);

        return back()->with('status', 'Thank you for reaching out. Your message has been sent.');
    }

    public function submitAppointment(Request $request)
    {
        $data = $request->validate([
            'department' => ['nullable', 'string', 'max:255'],
            'doctor' => ['nullable', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'appointment_date' => ['nullable', 'date'],
            'appointment_time' => ['nullable', 'string', 'max:255'],
        ]);

        AppointmentRequest::create($data);

        return back()->with('status', 'Your appointment request has been received. We will contact you shortly.');
    }

    public function structure()
    {
        return view('frontend.structure', [
            'organizationPage' => OrganizationPage::current(),
        ]);
    }

    public function faq()
    {
        $faqItems = Faq::orderBy('order')->get();

        return view('frontend.faq', [
            'faqItems' => $faqItems,
            'faqHighlights' => [
                ['value' => (string) $faqItems->count(), 'label' => 'Common Questions'],
                ['value' => '24/7', 'label' => 'Emergency Care'],
                ['value' => 'Fast', 'label' => 'Helpful Answers'],
            ],
        ]);
    }

    public function organogram()
    {
        return view('frontend.organogram', [
            'organizationPage' => OrganizationPage::current(),
        ]);
    }

    public function departments()
    {
        return view('frontend.departments', [
            'departments' => Department::with('units')->orderBy('order')->get(),
        ]);
    }

    private function departmentBySlug(string $slug)
    {
        $department = Department::where('slug', $slug)->with('units')->firstOrFail();
        $units = $department->units;

        $deptMap = $units->keyBy('slug')->map(fn (DepartmentUnit $unit): array => [
            'heroTitle' => $department->name,
            'heroText' => $department->hero_text,
            'heroImage' => HomePage::assetUrl($unit->hero_image),
            'heroAlt' => $unit->title,
            'title' => $unit->title.' - Overview',
            'text' => $unit->content_text,
            'image' => HomePage::assetUrl($unit->content_image),
            'imageAlt' => $unit->title,
            'services' => $unit->services ?? [],
            'hours' => nl2br(e($unit->hours)),
            'contact' => e($unit->contact_phone).'<br>'.e($unit->contact_email),
            'summary' => $unit->summary,
            'unitsTitle' => 'Units Under '.$department->name,
            'units' => $unit->related_units ?? [],
        ]);

        return view('frontend.department', [
            'department' => $department,
            'units' => $units,
            'deptMap' => $deptMap,
        ]);
    }

    public function surgical()
    {
        return $this->departmentBySlug('surgical');
    }

    public function maternalChild()
    {
        return $this->departmentBySlug('maternal-child');
    }

    public function diagnostic()
    {
        return $this->departmentBySlug('diagnostic');
    }

    public function emergency()
    {
        return $this->departmentBySlug('emergency');
    }

    public function medical()
    {
        return $this->departmentBySlug('medical');
    }

    public function services()
    {
        return view('frontend.services', [
            'services' => Service::orderBy('order')->get(),
        ]);
    }

    public function doctors()
    {
        return view('frontend.doctors', [
            'doctors' => Doctor::orderBy('order')->get(),
        ]);
    }

    public function news()
    {
        return view('frontend.news', [
            'newsPosts' => NewsPost::orderBy('published_at', 'desc')->get(),
            'recentPosts' => NewsPost::orderBy('published_at', 'desc')->take(3)->get(),
        ]);
    }

    public function showNews(NewsPost $newsPost)
    {
        return view('frontend.single-news', [
            'newsPost' => $newsPost,
            'recentPosts' => NewsPost::where('id', '!=', $newsPost->id)->orderBy('published_at', 'desc')->take(3)->get(),
        ]);
    }

    public function photos()
    {
        $photos = Photo::orderBy('order')->get();

        return view('frontend.photos', [
            'photos' => $photos,
            'galleryHighlights' => [
                ['value' => $photos->count(), 'label' => 'Featured Photos'],
                ['value' => 'Campus', 'label' => 'Hospital Spaces'],
                ['value' => 'Visual', 'label' => 'Facility Stories'],
            ],
        ]);
    }

    public function videos()
    {
        $videos = Video::orderBy('order')->get();

        return view('frontend.videos', [
            'videos' => $videos,
            'videoHighlights' => [
                ['value' => $videos->count(), 'label' => 'Featured Videos'],
                ['value' => (string) $videos->count(), 'label' => 'Focus Areas'],
                ['value' => 'Official', 'label' => 'Hospital Content'],
            ],
        ]);
    }

    public function events()
    {
        $eventsByMonth = Event::orderBy('date')
            ->get()
            ->groupBy(fn (Event $event): int => $event->date->month - 1)
            ->map(fn ($events) => $events->map(fn (Event $event): array => [
                'title' => $event->title,
                'date' => $event->date->format('Y-m-d'),
                'venue' => $event->venue,
                'type' => $event->type,
                'image' => HomePage::assetUrl($event->image),
                'description' => $event->description,
            ])->values());

        return view('frontend.events', [
            'eventsByMonth' => $eventsByMonth,
        ]);
    }

    public function onlineApplication()
    {
        return view('frontend.online-application');
    }

    public function online_application()
    {
        return $this->onlineApplication();
    }

    public function submitOnlineApplication(Request $request)
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'gender' => ['nullable', 'string', 'max:255'],
            'date_of_birth' => ['nullable', 'date'],
            'national_id' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'department' => ['nullable', 'string', 'max:255'],
            'position_title' => ['nullable', 'string', 'max:255'],
            'employment_type' => ['nullable', 'string', 'max:255'],
            'years_experience' => ['nullable', 'integer', 'min:0'],
            'highest_qualification' => ['nullable', 'string', 'max:255'],
            'institution_name' => ['nullable', 'string', 'max:255'],
            'year_completed' => ['nullable', 'integer'],
            'certifications' => ['nullable', 'string'],
            'cv_file' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
            'academic_certificates' => ['nullable', 'array'],
            'academic_certificates.*' => ['file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'cover_letter' => ['nullable', 'string'],
            'declaration' => ['accepted'],
        ]);

        unset($data['declaration']);

        if ($request->hasFile('cv_file')) {
            $data['cv_file'] = $request->file('cv_file')->store('job-applications/cv', 'public_assets');
        }

        if ($request->hasFile('academic_certificates')) {
            $data['academic_certificates'] = collect($request->file('academic_certificates'))
                ->map(fn ($file) => $file->store('job-applications/certificates', 'public_assets'))
                ->values()
                ->all();
        }

        JobApplication::create($data);

        return back()->with('status', 'Your application has been submitted. Thank you for applying.');
    }

    public function downloads()
    {
        $docs = Download::orderBy('date', 'desc')->get()->map(fn (Download $download): array => [
            'title' => $download->title,
            'category' => $download->category,
            'date' => optional($download->date)->format('Y-m-d'),
            'type' => $download->type,
            'desc' => $download->description,
            'file' => $download->fileUrl() ?? '#',
        ]);

        return view('frontend.downloads', [
            'docs' => $docs,
            'categories' => [
                ['id' => 'all', 'name' => 'All Documents', 'desc' => 'Browse all available downloadable resources below.'],
                ['id' => 'forms', 'name' => 'Forms', 'desc' => 'Official forms used across departments and services.'],
                ['id' => 'guides', 'name' => 'Service Guides', 'desc' => 'Patient and service process guides for quick reference.'],
                ['id' => 'policies', 'name' => 'Policies', 'desc' => 'Policy documents and official operating standards.'],
                ['id' => 'patient-info', 'name' => 'Patient Information', 'desc' => 'Educational resources for patients and guardians.'],
            ],
        ]);
    }


    public function testimonials()
    {
        return view('frontend.testimonials', [
            'testimonials' => Testimonial::orderBy('order')->get(),
        ]);
    }

    public function vacancies()
    {
        $docs = Vacancy::orderBy('date', 'desc')->get()->map(fn (Vacancy $vacancy): array => [
            'title' => $vacancy->title,
            'category' => $vacancy->category,
            'date' => optional($vacancy->date)->format('Y-m-d'),
            'type' => $vacancy->type,
            'desc' => $vacancy->description,
            'file' => $vacancy->fileUrl() ?? route('frontend.online_application'),
        ]);

        return view('frontend.vacancies', [
            'docs' => $docs,
            'categories' => [
                ['id' => 'all', 'name' => 'All Vacancies', 'desc' => 'Browse all available vacancy opportunities below.'],
                ['id' => 'clinical', 'name' => 'Clinical', 'desc' => 'Doctor, laboratory, and other clinical service roles.'],
                ['id' => 'nursing', 'name' => 'Nursing', 'desc' => 'Nursing and midwifery roles across departments.'],
                ['id' => 'administrative', 'name' => 'Administrative', 'desc' => 'Administration, HR, and management roles.'],
                ['id' => 'support-services', 'name' => 'Support Services', 'desc' => 'Ambulance, facilities, and other support roles.'],
            ],
        ]);
    }
}
