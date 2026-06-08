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
      <div class="col-lg-4 col-md-6">
        <div class="team-member">
          <img loading="lazy" src="images/team/doctor-2.jpg" alt="doctor" class="img-fluid">
          <div class="contents text-center">
            <h4>Dr. Soulos Nyirenda</h4>
            <p>Urology Specialist.</p>
            <a href="{{ route('frontend.appointment', ['doctor' => 'Dr. Soulos Nyirenda']) }}" class="btn btn-main">BOOK APPOINTMENT</a>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="team-member">
          <img loading="lazy" src="images/team/doctor-lab-3.jpg" alt="doctor" class="img-fluid">
          <div class="contents text-center">
            <h4>Dr. Jessica Chakwana</h4>
            <p>Pediatrics Specialist</p>
            <a href="{{ route('frontend.appointment', ['doctor' => 'Dr. Jessica Chakwana']) }}" class="btn btn-main">BOOK APPOINTMENT</a>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="team-member">
          <img loading="lazy" src="images/team/doctor-lab-3.jpg" alt="doctor" class="img-fluid">
          <div class="contents text-center">
            <h4>Dr. Delia Munthali Mabedi</h4>
            <p> ICU Specialist</p>
            <a href="{{ route('frontend.appointment', ['doctor' => 'Dr. Delia Munthali Mabedi']) }}" class="btn btn-main">BOOK APPOINTMENT</a>
          </div>
        </div>
      </div>
    </div>
    <div class="row justify-content-center mt-4">
      <div class="col-lg-4 col-md-6">
        <div class="team-member">
          <img loading="lazy" src="images/team/doctor-2.jpg" alt="doctor" class="img-fluid">
          <div class="contents text-center">
            <h4>Dr. Maranatha Banda</h4>
            <p>General Medicine</p>
            <a href="{{ route('frontend.appointment', ['doctor' => 'Dr. Maranatha Banda']) }}" class="btn btn-main">BOOK APPOINTMENT</a>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="team-member">
          <img loading="lazy" src="images/team/doctor-lab-3.jpg" alt="doctor" class="img-fluid">
          <div class="contents text-center">
            <h4>DR. Andyone E-Gov</h4>
            <p>Software Developer</p>
            <a href="{{ route('frontend.appointment', ['doctor' => 'DR. Andyone E-Gov']) }}" class="btn btn-main">BOOK APPOINTMENT</a>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="team-member">
          <img loading="lazy" src="images/team/event-2.jpg" alt="doctor" class="img-fluid">
          <div class="contents text-center">
            <h4>Dr. Dzuze</h4>
            <p>Chief Medical Officer</p>
            <a href="{{ route('frontend.appointment', ['doctor' => 'Dr. Dzuze']) }}" class="btn btn-main">BOOK APPOINTMENT</a>
          </div>
        </div>
      </div>
    </div>
    <div class="row justify-content-center mt-4">
      <div class="col-lg-4 col-md-6">
        <div class="team-member">
          <img loading="lazy" src="images/team/doctor-2.jpg" alt="doctor" class="img-fluid">
          <div class="contents text-center">
            <h4>Mr. Chipembo Soko</h4>
            <p>Radiology Specialist</p>
            <a href="{{ route('frontend.appointment', ['doctor' => 'Mr. Chipembo Soko']) }}" class="btn btn-main">BOOK APPOINTMENT</a>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="team-member">
          <img loading="lazy" src="images/team/doctor-lab-3.jpg" alt="doctor" class="img-fluid">
          <div class="contents text-center">
            <h4>Dr. Maguy Kabeya</h4>
            <p>Obs & Gynaecology</p>
            <a href="{{ route('frontend.appointment', ['doctor' => 'Dr. Maguy Kabeya']) }}" class="btn btn-main">BOOK APPOINTMENT</a>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="team-member">
          <img loading="lazy" src="images/team/event-2.jpg" alt="doctor" class="img-fluid">
          <div class="contents text-center">
            <h4>Dr. Olaf Bach</h4>
            <p>Orthopedic Surgeon</p>
            <a href="{{ route('frontend.appointment', ['doctor' => 'Dr. Olaf Bach']) }}" class="btn btn-main">BOOK APPOINTMENT</a>
          </div>
        </div>
      </div>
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
