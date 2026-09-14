@extends('layouts.app')
@section('content')

<section class="page-title text-center" style="background-image:url('{{ asset('images/background/3a.jpg?v=20260602') }}');">
  <div class="container">
    <div class="title-text">
      <h1>Hospital Management</h1>
      <ul class="title-menu clearfix">
        <li><a href="{{ route('home') }}">home &nbsp;/</a></li>
        <li>management</li>
      </ul>
    </div>
  </div>
</section>

<main class="management-page">
  <section class="management-section">
    <div class="container">
      <div class="about-section-heading text-center management-intro">
        <h2 class="about-heading">Board of Directors</h2>
        <p class="about-values-intro">The executive leadership overseeing the strategic direction of ZCH.</p>
      </div>

      <div class="leadership-hierarchy">
        @if ($directorGeneral)
          <div class="hierarchy-member hierarchy-lead">
            <img src="{{ \App\Models\HomePage::assetUrl($directorGeneral->photo) ?? asset('images/team/doctormw-2a.jpg') }}" alt="{{ $directorGeneral->title }}">
            <h3>{{ $directorGeneral->name }}</h3>
            <div class="leadership-box box-dg">{{ $directorGeneral->title }}</div>
          </div>
        @endif

        <div class="hierarchy-connector" aria-hidden="true"></div>
        <div class="hierarchy-branch" aria-hidden="true"></div>

        <div class="hierarchy-deputies row mt-5">
          @foreach ($deputyDirectors as $deputy)
            <div class="col-md-6 text-center mb-4 mb-md-0">
              <div class="hierarchy-member">
                <img src="{{ \App\Models\HomePage::assetUrl($deputy->photo) ?? asset('images/team/d1.webp') }}" alt="{{ $deputy->title }}">
                <h3>{{ $deputy->name }}</h3>
                <div class="leadership-box box-dhd">{{ $deputy->title }}</div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  <section class="management-grid-section">
    <div class="container">
      <div class="about-section-heading text-center">
        <h2 class="about-heading">Senior Management Team</h2>
        <p class="about-values-intro">Our diverse team of medical and administrative professionals.</p>
      </div>

      <div class="management-grid">
        @foreach ($seniorManagement as $member)
          <div class="hierarchy-member">
            <img src="{{ \App\Models\HomePage::assetUrl($member->photo) ?? asset('images/team/d4.jpg') }}" alt="{{ $member->title }}">
            <h3>{{ $member->name }}</h3>
            <div class="leadership-box">{{ $member->title }}</div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <section class="about-section about-cta text-center management-cta" style="background: linear-gradient(rgba(0, 168, 204, 0.9), rgba(0, 168, 204, 0.9)), url('{{ asset('images/background/appoinment.jpg') }}') fixed center center; background-size: cover; color: #fff; padding: 80px 0 0; margin-bottom: 0;">
    <div class="container">
      <h2 style="color: #fff; font-size: 36px; margin-bottom: 20px;">Dedicated to Your Health & Well-being</h2>
      <p style="color: #fff; font-size: 18px; max-width: 800px; margin: 0 auto 30px; opacity: 0.9;">Our doors are always open for those in need of compassionate and professional healthcare. Join us in our mission to build a healthier community.</p>
      <div class="cta-btns pb-5">
        <a href="{{ route('frontend.contact') }}" class="btn-style-one" style="background: #fff; color: #00a8cc; border-color: #fff;">Get in Touch</a>
        <a href="{{ route('frontend.facilities') }}" class="btn-style-two" style="background: transparent; color: #fff; border-color: #fff; margin-left: 15px;">Our Facilities</a>
      </div>
    </div>
  </section>
</main>

@endsection


