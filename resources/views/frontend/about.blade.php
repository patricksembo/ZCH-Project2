@extends('layouts.app')
@section('content')

<!--Page Title-->
<section class="page-title text-center" style="background-image:url(images/background/3a.jpg?v=20260602);">
  <div class="container">
    <div class="title-text">
      <h1>ABOUT US</h1>
      <ul class="title-menu clearfix">
        <li><a href="index.html">home &nbsp;/</a></li>
        <li>ABOUT US</li>
      </ul>
    </div>
  </div>
</section>

<main class="about-page">

  <!-- Our History & Legacy -->
  <section class="about-section about-history" id="background">
    <div class="container">
      <div class="row align-items-center about-history-row">
        <div class="col-lg-6 mb-4 mb-lg-0">
          <div class="about-section-content">
            <h2 class="about-heading">Our History &amp; Legacy</h2>
            <p class="about-tagline">Serving the Community Since 1930s.</p>
            <p>Zomba Central Hospital was established in the 1930s with a vision to provide quality healthcare services to the people of Zomba and surrounding districts. What started as a modest 50-bed facility has grown into a comprehensive healthcare institution serving thousands of patients every year.</p>
            <p>Over the decades, we have continued to evolve by adopting modern medical technologies and expanding our services to meet growing healthcare needs. Our commitment to excellence, compassion, and patient-centered care remains at the heart of everything we do.</p>
            <div class="about-highlight">
              <i class="fas fa-shield-alt"></i>
              <div>
                <strong>Tertiary &amp; Teaching Hospital:</strong>
                <span>A referral centre and training hub supporting clinical education, specialist care, and national health priorities across Malawi.</span>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <figure class="about-figure">
            <img loading="lazy" class="img-fluid" src="images/about/1a.jpg" alt="Zomba Central Hospital building">
            <figcaption>Early infrastructure of Zomba medical facilities — foundation of care</figcaption>
          </figure>
        </div>
      </div>
    </div>
  </section>


<!-- Vision, Mission, Mandate Section -->
  <section class="about-section about-compass" id="compass">
    <div class="container">
      <div class="about-section-heading">
        <h2 class="about-heading">Our Compass</h2>
      </div>
      <div class="about-compass-grid">
        <div class="about-compass-card">
          <i class="fas fa-eye"></i>
          <h3>Vision</h3>
          <p>To be a centre of excellence in the provision of tertiary health services using cutting-edge technology in the South Eastern Zone.</p>
        </div>
        <div class="about-compass-card">
          <i class="fas fa-bullhorn"></i>
          <h3>Mission</h3>
          <p>To provide specialised, quality tertiary healthcare services to patients and clients in the South Eastern Zone and beyond.</p>
        </div>
        <div class="about-compass-card">
          <i class="fas fa-tasks"></i>
          <h3>Mandate</h3>
          <p>Tertiary referral & teaching hospital responsible for specialised healthcare, emergency care, inpatient/outpatient services, medical training, research, and referral support to districts within the South Eastern Region of Malawi and beyond.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Core Values -->
  <section class="about-section about-values" id="core-values">
    <div class="container">
      <div class="about-section-heading">
        <h2 class="about-heading">Core Values</h2>
        <p class="about-values-intro">The principles that define our daily commitment to our patients and community.</p>
      </div>
      <div class="about-values-grid">
        <span class="about-value-tag"><i class="fas fa-handshake"></i> Teamwork</span>
        <span class="about-value-tag"><i class="fas fa-user-shield"></i> Privacy</span>
        <span class="about-value-tag"><i class="fas fa-file-signature"></i> Informed Consent</span>
        <span class="about-value-tag"><i class="fas fa-heartbeat"></i> Safety</span>
        <span class="about-value-tag"><i class="fas fa-balance-scale"></i> Integrity</span>
        <span class="about-value-tag"><i class="fas fa-hourglass-half"></i> Reliability</span>
        <span class="about-value-tag"><i class="fas fa-users"></i> Equal Opportunities</span>
        <span class="about-value-tag"><i class="fas fa-user-lock"></i> Confidentiality</span>
        <span class="about-value-tag"><i class="fas fa-comment-dots"></i> Veracity</span>
        <span class="about-value-tag"><i class="fas fa-virus-slash"></i> Infection Prevention</span>
        <span class="about-value-tag"><i class="fas fa-clipboard-check"></i> Accountability</span>
        <span class="about-value-tag"><i class="fas fa-user-check"></i> Responsibility</span>
      </div>
    </div>
  </section>

  <!-- Training School Legacy -->
  <section class="about-section about-training" id="training-legacy">
    <div class="container">
      <div class="about-training-panel">
        <div class="row align-items-center">
          <div class="col-lg-5 mb-4 mb-lg-0">
            <figure class="about-figure about-training-figure">
              <img loading="lazy" class="img-fluid about-training-image" src="images/services/nu.jpg" alt="Nursing cohort, Zomba General Hospital - 1960s">
              <figcaption>Nursing cohort, Zomba General Hospital - 1960s</figcaption>
            </figure>
          </div>
          <div class="col-lg-7">
            <div class="about-section-content">
              <h2 class="about-heading"><i class="fas fa-school"></i> The Training School Legacy</h2>
              <p>For generations, Zomba Central Hospital has been a cornerstone of health worker education in Malawi. Our training programmes have produced nurses, midwives, and clinical officers who serve communities across the country and beyond.</p>
              <p>Through partnerships with the Ministry of Health and academic institutions, we continue to strengthen practical training, mentorship, and professional development — ensuring that every cohort carries forward our standards of compassionate, competent care.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Historic Milestones -->
  <section class="about-section about-milestones" id="milestones">
    <div class="container">
      <div class="about-section-heading text-center">
        <h2 class="about-heading about-heading-underline">Historic Milestones</h2>
      </div>
      <div class="about-milestone-list">
        <article class="about-milestone-card">
          <div class="about-milestone-year">1930s</div>
          <div class="about-milestone-body">
            <i class="fas fa-hospital"></i>
            <div>
              <h3>Hospital Established</h3>
              <p>Founded as a modest facility with 50 beds and basic medical services for the Zomba community.</p>
            </div>
          </div>
        </article>
        <article class="about-milestone-card">
          <div class="about-milestone-year">1950s</div>
          <div class="about-milestone-body">
            <i class="fas fa-building"></i>
            <div>
              <h3>Major Expansion</h3>
              <p>Added a surgical wing and maternity department to meet growing regional healthcare demand.</p>
            </div>
          </div>
        </article>
        <article class="about-milestone-card">
          <div class="about-milestone-year">1980s</div>
          <div class="about-milestone-body">
            <i class="fas fa-microscope"></i>
            <div>
              <h3>Modern Laboratory</h3>
              <p>Upgraded diagnostic facilities and laboratory equipment to support advanced clinical care.</p>
            </div>
          </div>
        </article>
        <article class="about-milestone-card">
          <div class="about-milestone-year">2020s</div>
          <div class="about-milestone-body">
            <i class="fas fa-laptop-medical"></i>
            <div>
              <h3>Digital Transformation</h3>
              <p>Introduced electronic health records, telemedicine support, and modern hospital information systems.</p>
            </div>
          </div>
        </article>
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

</main>


@endsection


