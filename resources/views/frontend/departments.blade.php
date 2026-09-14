@extends('layouts.app')
@section('content')

<!--Page Title-->
<section class="page-title text-center" style="background-image:url({{ asset('images/background/3a.jpg') }});">
    <div class="container">
        <div class="title-text">
            <h1>DEPARTMENTS</h1>
            <ul class="title-menu clearfix">
                <li>
                    <a href="{{ route('home') }}">home &nbsp;/</a>
                </li>
                <li>DEPARTMENTS</li>
            </ul>
        </div>
    </div>
</section>
<!--End Page Title-->

<section class="department-layout section">
  <div class="container">
    <div class="row">
      <aside class="col-lg-4 col-xl-3 mb-4 mb-lg-0">
        <div class="dept-sidebar-box">
          <h5 class="dept-sidebar-heading">All Departments</h5>
          @foreach ($departments as $department)
            <div class="dept-group" data-department="{{ $department->slug }}">
              <a class="dept-group-title" href="#{{ $department->slug }}">{{ $department->name }} <i class="fas fa-arrow-right"></i></a>
              <ul class="dept-sublist dept-sublist-cards">
                @foreach ($department->units as $unit)
                  <li>{{ $unit->title }}</li>
                @endforeach
              </ul>
            </div>
          @endforeach
        </div>
        <div class="dept-contact-box">
          <h6><i class="fas fa-phone-volume"></i> Emergency Cases</h6>
          <p>Please call our emergency line for urgent support at any time.</p>
          <a href="tel:+265999">+265 999</a>
        </div>
        <div class="dept-hours-box">
          <h6><i class="far fa-clock"></i> Opening Hours</h6>
          <ul>
            <li>Monday - Friday <span>08:00 - 17:00</span></li>
            <li>Saturday <span>09:00 - 13:00</span></li>
            <li>Sunday <span>10:00 - 12:00</span></li>
          </ul>
        </div>
      </aside>

      <div class="col-lg-8 col-xl-9">
        @foreach ($departments as $department)
          @php ($unit = $department->units->first())
          <article class="dept-content-card surgical-redesign" id="{{ $department->slug }}" data-department="{{ $department->slug }}">
            <div class="surgical-hero">
              <div class="surgical-hero-copy">
                <span class="surgical-kicker">Zomba Central Hospital</span>
                <h3>{{ $department->name }}</h3>
                <p>{{ $department->hero_text }}</p>
              </div>
              <img loading="lazy" src="{{ \App\Models\HomePage::assetUrl($unit?->hero_image) }}" alt="{{ $department->name }}" class="img-fluid">
            </div>

            @if ($unit)
              <div class="dept-render-box surgical-render-box">
                <h5>{{ $unit->title }} - Overview</h5>
                <p>{{ $unit->content_text }}</p>

                <img loading="lazy" src="{{ \App\Models\HomePage::assetUrl($unit->content_image) }}" alt="{{ $unit->title }}" class="img-fluid">

                <h6><i class="far fa-check-circle"></i> Core Services &amp; Functions</h6>
                <ul class="operating-theatre-list">
                  @foreach ($unit->services ?? [] as $service)
                    <li>{{ $service }}</li>
                  @endforeach
                </ul>

                <div class="surgical-info-grid">
                  <div class="surgical-info-card">
                    <h6><i class="far fa-clock"></i> Operating Hours</h6>
                    <p>{!! nl2br(e($unit->hours)) !!}</p>
                  </div>
                  <div class="surgical-info-card">
                    <h6><i class="fas fa-address-book"></i> Contact Information</h6>
                    <p><i class="fas fa-phone-alt"></i> {{ $unit->contact_phone }}<br><i class="fas fa-envelope"></i> {{ $unit->contact_email }}</p>
                  </div>
                </div>
              </div>

              <p>{{ $unit->summary }}</p>
              <div class="dept-subservices">
                <h5>Units Under {{ $department->name }}</h5>
                <ul>
                  @foreach ($unit->related_units ?? [] as $relatedUnit)
                    <li>{{ $relatedUnit }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            <p class="mt-3 text-right">
              <a href="{{ route('frontend.departments.'.$department->slug) }}" class="btn-style-one">Visit {{ $department->name }} page</a>
            </p>
          </article>
        @endforeach

        @if ($departments->isNotEmpty() && ! empty($departments->first()->faqs))
          <div class="dept-faq-block">
            <h4>Health &amp; Tips Info</h4>
            <div class="accordion" id="deptFaq">
              @foreach ($departments->first()->faqs as $index => $faq)
                <div class="card">
                  <div class="card-header" id="faqHeading{{ $index }}">
                    <h5 class="mb-0">
                      <button class="btn btn-link {{ $index === 0 ? '' : 'collapsed' }}" type="button" data-toggle="collapse" data-target="#faqCollapse{{ $index }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" aria-controls="faqCollapse{{ $index }}">
                        {{ $faq['question'] }}
                      </button>
                    </h5>
                  </div>
                  <div id="faqCollapse{{ $index }}" class="collapse {{ $index === 0 ? 'show' : '' }}" aria-labelledby="faqHeading{{ $index }}" data-parent="#deptFaq">
                    <div class="card-body">{{ $faq['answer'] }}</div>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        @endif
      </div>
    </div>
  </div>
</section>


@endsection


