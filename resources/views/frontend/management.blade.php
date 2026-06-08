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
        <div class="hierarchy-member hierarchy-lead">
          <img src="{{ asset('images/team/doctormw-2a.jpg') }}" alt="Hospital Director General">
          <h3>Dr. Saulos Nyirenda</h3>
          <div class="leadership-box box-dg">Hospital Director General</div>
        </div>

        <div class="hierarchy-connector" aria-hidden="true"></div>
        <div class="hierarchy-branch" aria-hidden="true"></div>

        <div class="hierarchy-deputies row mt-5">
          <div class="col-md-6 text-center mb-4 mb-md-0">
            <div class="hierarchy-member">
              <img src="{{ asset('images/team/d1.webp') }}" alt="Deputy Hospital Director">
              <h3>Dr. Delia Munthali Mabedi</h3>
              <div class="leadership-box box-dhd">Deputy Hospital Director</div>
            </div>
          </div>
          <div class="col-md-6 text-center">
            <div class="hierarchy-member">
              <img src="{{ asset('images/team/d3.jpg') }}" alt="Deputy Director">
              <h3>Dr. Jessica Chakwana</h3>
              <div class="leadership-box box-dd">Deputy Director</div>
            </div>
          </div>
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
        <div class="hierarchy-member">
          <img src="{{ asset('images/team/d4.jpg') }}" alt="Chief Nursing Officer">
          <h3>Mrs. Grace Banda</h3>
          <div class="leadership-box">Chief Nursing Officer</div>
        </div>
        <div class="hierarchy-member">
          <img src="{{ asset('images/team/doctor-2.jpg') }}" alt="Hospital Administrator">
          <h3>Mr. John Phiri</h3>
          <div class="leadership-box">Hospital Administrator</div>
        </div>
        <div class="hierarchy-member">
          <img src="{{ asset('images/team/d3.jpg') }}" alt="Chief Finance Officer">
          <h3>Ms. Mary Kachale</h3>
          <div class="leadership-box">Chief Finance Officer</div>
        </div>
        <div class="hierarchy-member">
          <img src="{{ asset('images/team/doctor-lab-1.jpg') }}" alt="Human Resource Officer">
          <h3>Mr. Chipembo Soko</h3>
          <div class="leadership-box">Human Resource Officer</div>
        </div>
        <div class="hierarchy-member">
          <img src="{{ asset('images/team/d4.jpg') }}" alt="Procurement Officer">
          <h3>Mr. David Mzere</h3>
          <div class="leadership-box">Procurement Officer</div>
        </div>
        <div class="hierarchy-member">
          <img src="{{ asset('images/team/doctor-lab-3.jpg') }}" alt="Public Relations Officer">
          <h3>Mrs. Catherine Phiri</h3>
          <div class="leadership-box">Public Relations Officer</div>
        </div>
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


