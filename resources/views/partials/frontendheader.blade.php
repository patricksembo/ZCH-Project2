@php($siteSetting = \App\Models\SiteSetting::current())
<!--header top-->
<div class="header-top">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6">
        <div class="top-left text-center text-md-left">
          <h6><i class="fas fa-ambulance mr-2"></i>24/7 Emergency Services Available</h6>
        </div>
      </div>
      <div class="col-md-6">
        <div class="top-right text-center text-md-right">
          <ul class="top-contact-list">
            <li>
              <i class="fas fa-phone-volume mr-1"></i>
              <span class="label">Emergency:</span> {{ $siteSetting->emergency_phone }}
            </li>
            <li>
              <span class="divider">|</span>
            </li>
            <li>
              <i class="fas fa-phone-alt mr-1"></i>
              <span class="label">Toll Free:</span> {{ $siteSetting->toll_free_phone }}
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>
<!--header top-->

<!--Header Upper-->
<section class="header-uper">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-xl-4 col-lg-3">
        <div class="logo">
          <a href="{{ route('home') }}">
            <img loading="lazy" class="img-fluid header-logo-image" src="{{ \App\Models\HomePage::assetUrl($siteSetting->header_logo) ?? asset('images/logoAQ.png') }}" alt="Zomba Central Hospital">
          </a>
        </div>
      </div>
      <div class="col-xl-8 col-lg-9">
        <div class="right-side">
          <ul class="contact-info pl-0 mb-4 mb-md-0">
            <li class="item text-left">
              <div class="icon-box">
                <i class="far fa-envelope"></i>
              </div>
              <strong>Email</strong>
              <br>
              <a href="mailto:{{ $siteSetting->email }}">
                <span>{{ $siteSetting->email }}</span>
              </a>
            </li>
            <li class="item text-left">
              <div class="icon-box">
                <i class="fas fa-phone"></i>
              </div>
              <strong>Call Now</strong>
              <br>
              <span>{{ $siteSetting->toll_free_phone }}</span>
            </li>
          </ul>
          <div class="link-btn text-center text-lg-right">
            <a href="{{ route('frontend.appointment') }}" class="btn-style-one">Appointment</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!--Header Upper-->


<!--Main Header-->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarLinks" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarLinks">
      <ul class="navbar-nav mr-auto">
        <li class="nav-item"><a class="nav-link" href="{{route('home')}}">HOME</a></li>
        <li class="nav-item dropdown @@about">
          <a class="nav-link dropdown-toggle" href="#!" id="aboutDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">ABOUT US</a>
          <ul class="dropdown-menu" aria-labelledby="aboutDropdown">
            <li><a class="dropdown-item" href="{{route('frontend.about')}}">ZCH Background</a></li>
              <li><a class="dropdown-item" href="{{ route('frontend.management') }}">Hospital Management</a></li>
              <li><a class="dropdown-item" href="{{ route('frontend.structure') }}">Organisational Structure</a></li>
              <li><a class="dropdown-item" href="{{ route('frontend.faq') }}">FAQ</a></li>
              <li><a class="dropdown-item" href="{{ route('frontend.organogram') }}">Organogram</a></li>
              <li><a class="dropdown-item" href="{{ route('frontend.facilities') }}">Our Facilities</a></li>
            </ul>
          </li>
        <li class="nav-item dropdown @@departments">
          <a class="nav-link dropdown-toggle" href="#!" id="departmentsDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">DEPARTMENTS</a>
          <ul class="dropdown-menu" aria-labelledby="departmentsDropdown">
            <li><a class="dropdown-item" href="{{ route('frontend.departments.surgical') }}">Surgical</a></li>
            <li><a class="dropdown-item" href="{{ route('frontend.departments.maternal-child') }}">Maternal &amp; Child</a></li>
            <li><a class="dropdown-item" href="{{ route('frontend.departments.diagnostic') }}">Diagnostic</a></li>
            <li><a class="dropdown-item" href="{{ route('frontend.departments.emergency') }}">Emergency</a></li>
            <li><a class="dropdown-item" href="{{ route('frontend.departments.medical') }}">Medical</a></li>
          </ul>
        </li>
        <li class="nav-item @@service"><a class="nav-link" href="{{ route('frontend.services') }}">SERVICES</a></li>
        <li class="nav-item dropdown @@team">
          <a class="nav-link dropdown-toggle" href="#!" id="teamDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="white-space: nowrap;">MEDICAL TEAM</a>
          <ul class="dropdown-menu" aria-labelledby="teamDropdown">
            <li><a class="dropdown-item" href="{{ route('frontend.management') }}">Top Hospital Management</a></li>
            <li><a class="dropdown-item" href="{{ route('frontend.doctors') }}">Specialist Doctors</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown @@resourceCenter">
          <a class="nav-link dropdown-toggle" href="#!" id="resourceCenterDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="white-space: nowrap;">RESOURCE CENTER</a>
          <ul class="dropdown-menu" aria-labelledby="resourceCenterDropdown">
            <li><a class="dropdown-item @@blog" href="{{ route('frontend.news') }}">Latest News</a></li>
            <li class="dropdown dropdown-submenu dropright">
              <a class="dropdown-item dropdown-toggle" href="#!" id="resourceCenterGalleryDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Gallery</a>
              <ul class="dropdown-menu" aria-labelledby="resourceCenterGalleryDropdown">
                <li><a class="dropdown-item" href="{{ route('frontend.photos') }}">Photos</a></li>
            <li><a class="dropdown-item" href="{{ route('frontend.videos') }}">Videos</a></li>
            <li><a class="dropdown-item" href="{{ route('frontend.audio') }}">Audio Clips</a></li>
          </ul>
        </li>
            <li><a class="dropdown-item" href="{{ route('frontend.downloads') }}">Downloads</a></li>
            <li><a class="dropdown-item" href="{{ route('frontend.events') }}">Events Calendar</a></li>
            <li class="dropdown dropdown-submenu dropright">
              <a class="dropdown-item dropdown-toggle" href="#!" id="resourceCenterGalleryDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Careers</a>
              <ul class="dropdown-menu" aria-labelledby="resourceCenterGalleryDropdown">
            <li><a class="dropdown-item" href="{{ route('frontend.vacancies') }}">View Vacancies</a></li>
            <li><a class="dropdown-item" href="{{ route('frontend.online_application') }}">Online Job Application</a></li>
          </ul>
        </li>
            <li><a class="dropdown-item" href="{{ route('frontend.testimonials') }}">Patient Testimonials</a></li>
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link" href="https://mail.boma.gov.mw/" target="_blank" rel="noopener noreferrer" style="white-space: nowrap;">BOMA-MAIL</a></li>
        <li class="nav-item @@contact"><a class="nav-link" href="{{ route('frontend.contact') }}">CONTACT</a></li>
      </ul>
      <form class="menu-search-form" action="#" method="get" role="search">
        <input type="text" name="q" class="menu-search-input" placeholder="Search..." aria-label="Search">
      </form>
    </div>
  </div>
</nav>
<!--End Main Header -->
