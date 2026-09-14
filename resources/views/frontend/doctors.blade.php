@extends('layouts.app')
@section('content')

<section class="page-title text-center" style="background-image:url(images/background/3a.jpg?v=20260602);">
  <div class="container"><div class="title-text"><h1>Doctors</h1><ul class="title-menu clearfix"><li><a href="index.html">home &nbsp;/</a></li><li>Doctors</li></ul></div></div>
</section>
<section class="team-section section">
  <div class="container">
    <div class="section-title text-center">
      <h3>Our Expert <span>Doctors</span></h3>
      <p class="mb-0">Meet our experienced medical professionals dedicated to quality patient care.</p>
    </div>
    <div class="row justify-content-center">
      @foreach ($doctors as $doctor)
        <div class="col-lg-4 col-md-6">
          <div class="team-member">
            <img loading="lazy" src="{{ \App\Models\HomePage::assetUrl($doctor->photo) ?? asset('images/team/doctor-2.jpg') }}" alt="{{ $doctor->name }}" class="img-fluid">
            <div class="contents text-center">
              <h4>{{ $doctor->name }}</h4>
              <p>{{ $doctor->specialty }}</p>
              <a href="{{ route('frontend.appointment', ['doctor' => $doctor->name]) }}" class="btn btn-main">BOOK APPOINTMENT</a>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="about-section about-cta text-center" style="background: linear-gradient(rgba(0, 168, 204, 0.9), rgba(0, 168, 204, 0.9)), url('images/background/appoinment.jpg') fixed center center; background-size: cover; color: #fff; padding: 80px 0;">
  <div class="container">
    <h2 style="color: #fff; font-size: 36px; margin-bottom: 20px;">Dedicated to Your Health & Well-being</h2>
    <p style="color: #fff; font-size: 18px; max-width: 800px; margin: 0 auto 30px; opacity: 0.9;">Our doors are always open for those in need of compassionate and professional healthcare. Join us in our mission to build a healthier community.</p>
    <div class="cta-btns">
      <a href="{{ route('frontend.contact') }}" class="btn-style-one" style="background: #fff; color: #00a8cc; border-color: #fff;">Get in Touch</a>
      <a href="{{ route('frontend.services') }}" class="btn-style-two" style="background: transparent; color: #fff; border-color: #fff; margin-left: 15px;">Our Services</a>
    </div>
  </div>
</section>

@endsection
