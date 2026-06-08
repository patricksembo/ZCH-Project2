@extends('layouts.app')

@section('content')
<style>
  .department-layout {
    background: #f4f8fd;
  }

  .dept-sidebar-box,
  .dept-contact-box,
  .dept-hours-box,
  .dept-faq-block,
  .dept-content-card {
    background: #fff;
    border: 1px solid #dbe7f3;
    border-radius: 8px;
    box-shadow: 0 8px 24px rgba(18, 53, 87, 0.06);
  }

  .dept-sidebar-box,
  .dept-contact-box,
  .dept-hours-box {
    padding: 16px;
  }

  .dept-sidebar-heading {
    margin-bottom: 14px;
    font-size: 22px;
    line-height: 1.15;
    font-weight: 800;
    color: #0a2c5a;
  }

  .dept-group + .dept-group {
    margin-top: 10px;
  }

  .dept-group-title {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 10px 12px;
    border-radius: 4px;
    background: #00a8cc;
    color: #fff !important;
    font-weight: 600;
    text-decoration: none !important;
    font-size: 15px;
    line-height: 1.2;
  }

  .dept-group-title i {
    margin-left: auto;
    font-size: 14px;
  }

  .dept-group-title:hover,
  .dept-group-title.is-active,
  .dept-group:first-child .dept-group-title {
    background: #00a8cc;
    color: #fff !important;
  }

  .dept-sublist {
    list-style: none;
    padding: 0;
    margin: 8px 0 0;
  }

  .dept-sublist li {
    margin-bottom: 7px;
  }

  .dept-sublist li a {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 8px 10px;
    border-radius: 4px;
    background: #00a8cc;
    border: 1px solid #00a8cc;
    color: #fff;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
  }

  .dept-sublist li a:hover,
  .dept-sublist li a.is-active {
    background: #00a8cc;
    border-color: #00a8cc;
    color: #fff;
  }

  .dept-sublist li a i {
    font-size: 13px;
  }

  .dept-contact-box,
  .dept-hours-box {
    margin-top: 14px;
  }

  .dept-contact-box h6,
  .dept-hours-box h6 {
    margin-bottom: 10px;
    color: #0a2c5a;
    font-size: 16px;
    font-weight: 800;
  }

  .dept-contact-box p,
  .dept-hours-box li {
    font-size: 13px;
    color: #4a5d73;
  }

  .dept-contact-box a {
    display: inline-block;
    margin-top: 6px;
    font-weight: 700;
    color: #0ea5d8;
    text-decoration: none;
  }

  .dept-contact-box {
    background: linear-gradient(135deg, #0a4f9b 0%, #0d78be 54%, #12a7d1 100%);
    border: 0;
    color: #fff;
  }

  .dept-contact-box h6,
  .dept-contact-box p,
  .dept-contact-box a {
    color: #fff;
  }

  .dept-hours-box ul {
    list-style: none;
    padding: 0;
    margin: 0;
  }

  .dept-hours-box li {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    padding: 12px 0;
    border-bottom: 1px solid #eef4fa;
  }

  .dept-hours-box li:last-child {
    border-bottom: 0;
    padding-bottom: 0;
  }

  .dept-content-card {
    padding: 16px;
    margin-bottom: 16px;
  }

  .surgical-hero {
    display: grid;
    grid-template-columns: minmax(0, 1.25fr) minmax(220px, 0.75fr);
    gap: 16px;
    align-items: stretch;
    padding: 16px;
    border-radius: 8px;
    background: linear-gradient(135deg, #0b3a74 0%, #0b6aa4 55%, #0ea5d8 100%);
    color: #fff;
    margin-bottom: 14px;
  }

  .surgical-hero-copy {
    display: flex;
    flex-direction: column;
    justify-content: center;
  }

  .surgical-kicker {
    display: inline-block;
    margin-bottom: 10px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    opacity: 0.88;
  }

  .surgical-hero-copy h3 {
    margin-bottom: 8px;
    color: #fff;
    font-size: 32px;
    font-weight: 800;
  }

  .surgical-hero-copy p {
    margin-bottom: 0;
    max-width: 430px;
    color: rgba(255, 255, 255, 0.95);
    font-size: 14px;
    line-height: 1.6;
    font-weight: 600;
  }

  .surgical-hero img {
    width: 100%;
    height: 100%;
    min-height: 170px;
    object-fit: cover;
    border-radius: 4px;
  }

  .dept-render-box h5 {
    margin-bottom: 8px;
    color: #12355a;
    font-size: 20px;
    font-weight: 800;
  }

  .dept-render-box p {
    color: #52667a;
    font-size: 14px;
    line-height: 1.7;
  }

  .dept-render-box img {
    width: 100%;
    max-width: 310px;
    border-radius: 8px;
    margin: 10px 0 14px;
  }

  .operating-theatre-list {
    list-style: none;
    padding: 0;
    margin: 12px 0 0;
  }

  .operating-theatre-list li {
    padding: 10px 0;
    border-bottom: 1px solid #dbe7f3;
    font-size: 14px;
    color: #18395d;
  }

  .operating-theatre-list li:last-child {
    border-bottom: 0;
  }

  .operating-theatre-list li::before {
    content: "\f058";
    font-family: "Font Awesome 5 Free";
    font-weight: 900;
    color: #15a84a;
    margin-right: 10px;
  }

  .surgical-info-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    margin-top: 14px;
  }

  .surgical-info-card {
    border: 1px solid #dbe7f3;
    border-radius: 4px;
    padding: 12px;
    background: #fff;
  }

  .surgical-info-card h6 {
    margin-bottom: 8px;
    color: #12355a;
    font-size: 14px;
    font-weight: 800;
  }

  .surgical-info-card p {
    margin-bottom: 0;
    color: #52667a;
    font-size: 13px;
    line-height: 1.6;
  }

  .dept-subservices {
    margin-top: 16px;
    padding: 14px;
    border-radius: 4px;
    border: 1px solid #dbe7f3;
    background: #f8fbff;
  }

  .dept-subservices h5 {
    margin-bottom: 10px;
    color: #12355a;
    font-size: 18px;
    font-weight: 800;
  }

  .dept-subservices ul {
    list-style: none;
    padding: 0;
    margin: 0;
  }

  .dept-subservices li {
    padding: 5px 0;
    font-size: 14px;
    color: #34526f;
  }

  .dept-faq-block {
    padding: 0;
    overflow: hidden;
  }

  .dept-faq-block h4 {
    margin: 0;
    padding: 14px 16px;
    border-bottom: 1px solid #dbe7f3;
    color: #12355a;
    font-size: 18px;
    font-weight: 800;
  }

  .dept-faq-block .accordion {
    margin: 0;
  }

  .dept-faq-block .card {
    border: 0;
    border-bottom: 1px solid #e6eef6;
    border-radius: 0;
  }

  .dept-faq-block .card:last-child {
    border-bottom: 0;
  }

  .dept-faq-block .card-header {
    background: #fff;
    border: 0;
    padding: 0;
  }

  .dept-faq-block .btn.btn-link {
    width: 100%;
    text-align: left;
    text-decoration: none;
    color: #12355a;
    font-weight: 700;
    padding: 12px 16px;
    white-space: normal;
  }

  .dept-faq-block .card-body {
    padding: 0 16px 16px;
    font-size: 13px;
    color: #52667a;
    line-height: 1.7;
  }

  @media (max-width: 991.98px) {
    .surgical-hero {
      grid-template-columns: 1fr;
    }

    .surgical-info-grid {
      grid-template-columns: 1fr;
    }
  }
</style>

<section class="page-title text-center" style="background-image:url({{ asset('images/background/3a.jpg') }});">
  <div class="container">
    <div class="title-text">
      <h1>MEDICAL DEPARTMENT</h1>
      <ul class="title-menu clearfix">
        <li><a href="{{ route('home') }}">home &nbsp;/</a></li>
        <li>MEDICAL DEPARTMENT</li>
      </ul>
    </div>
  </div>
</section>

<section class="department-layout section">
  <div class="container">
    <div class="row">
      <aside class="col-lg-4 col-xl-3 mb-4 mb-lg-0">
        <div class="dept-sidebar-box">
          <h5 class="dept-sidebar-heading">Medical Department</h5>
          <div class="dept-group">
            <a class="dept-group-title is-active" href="#general-medicine" data-dept="general-medicine">General Medicine <i class="fas fa-arrow-right"></i></a>
            <ul class="dept-sublist">
              <li><a href="#general-medicine">General Medicine <i class="fas fa-angle-right"></i></a></li>
            </ul>
          </div>
          <div class="dept-group">
            <a class="dept-group-title" href="#cardiology" data-dept="cardiology">Cardiology <i class="fas fa-arrow-right"></i></a>
            <ul class="dept-sublist">
              <li><a href="#cardiology">Cardiology <i class="fas fa-angle-right"></i></a></li>
            </ul>
          </div>
          <div class="dept-group">
            <a class="dept-group-title" href="#neurology" data-dept="neurology">Neurology <i class="fas fa-arrow-right"></i></a>
            <ul class="dept-sublist">
              <li><a href="#neurology">Neurology <i class="fas fa-angle-right"></i></a></li>
            </ul>
          </div>
          <div class="dept-group">
            <a class="dept-group-title" href="#tb-respiratory" data-dept="tb-respiratory">TB &amp; Respiratory Clinic <i class="fas fa-arrow-right"></i></a>
            <ul class="dept-sublist">
              <li><a href="#tb-respiratory">TB &amp; Respiratory Clinic <i class="fas fa-angle-right"></i></a></li>
            </ul>
          </div>
          <div class="dept-group">
            <a class="dept-group-title" href="#skin-clinic" data-dept="skin-clinic">Skin Clinic <i class="fas fa-arrow-right"></i></a>
            <ul class="dept-sublist">
              <li><a href="#skin-clinic">Skin Clinic <i class="fas fa-angle-right"></i></a></li>
            </ul>
          </div>
          <div class="dept-group">
            <a class="dept-group-title" href="#eye-clinic" data-dept="eye-clinic">Eye Clinic <i class="fas fa-arrow-right"></i></a>
            <ul class="dept-sublist">
              <li><a href="#eye-clinic">Eye Clinic <i class="fas fa-angle-right"></i></a></li>
            </ul>
          </div>
          <div class="dept-group">
            <a class="dept-group-title" href="#physiotherapy" data-dept="physiotherapy">Physiotherapy <i class="fas fa-arrow-right"></i></a>
            <ul class="dept-sublist">
              <li><a href="#physiotherapy">Physiotherapy <i class="fas fa-angle-right"></i></a></li>
            </ul>
          </div>
          <div class="dept-group">
            <a class="dept-group-title" href="#pharmacy" data-dept="pharmacy">Pharmacy <i class="fas fa-arrow-right"></i></a>
            <ul class="dept-sublist">
              <li><a href="#pharmacy">Pharmacy <i class="fas fa-angle-right"></i></a></li>
            </ul>
          </div>
          <div class="dept-group">
            <a class="dept-group-title" href="#palliative-care" data-dept="palliative-care">Palliative Care <i class="fas fa-arrow-right"></i></a>
            <ul class="dept-sublist">
              <li><a href="#palliative-care">Palliative Care <i class="fas fa-angle-right"></i></a></li>
            </ul>
          </div>
        </div>

        <div class="dept-contact-box">
          <h6><i class="fas fa-phone-volume"></i> Emergency Cases</h6>
          <p>Please call our emergency line for urgent support any time.</p>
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
        <article class="dept-content-card" id="medical-dept-content" data-current-dept="general-medicine">
          <div class="surgical-hero">
            <div class="surgical-hero-copy">
              <span class="surgical-kicker">Zomba Central Hospital</span>
              <h3 id="deptHeroTitle">Medical Department</h3>
              <p id="deptHeroText">The Medical Department provides inpatient and outpatient care for acute and chronic conditions, supported by specialist clinics and multidisciplinary teams.</p>
            </div>
            <img id="deptHeroImage" loading="lazy" src="{{ asset('images/services/service-one.jpg') }}" alt="Medical department clinical care" class="img-fluid">
          </div>

          <div class="dept-render-box" id="deptRenderBox">
            <h5>General Medicine - Overview</h5>
            <p>General Medicine provides broad adult medical care for acute and chronic illness with coordinated specialist referrals when needed.</p>

            <img loading="lazy" src="{{ asset('images/services/service-one.jpg') }}" alt="General medicine services" class="img-fluid">

            <h6><i class="far fa-check-circle"></i> Core Services &amp; Functions</h6>
            <ul class="operating-theatre-list">
              <li>Acute Medical Assessment</li>
              <li>Chronic Disease Follow-up</li>
              <li>Inpatient Ward Reviews</li>
              <li>Outpatient Consultations</li>
              <li>Referral Coordination</li>
              <li>Medication Review</li>
              <li>Discharge Planning</li>
              <li>Patient Education</li>
            </ul>

            <div class="surgical-info-grid">
              <div class="surgical-info-card">
                <h6><i class="far fa-clock"></i> Operating Hours</h6>
                <p>Monday - Friday: 8:00 AM - 5:00 PM<br>Saturday: 8:00 AM - 1:00 PM<br>Sunday: Emergency Only</p>
              </div>
              <div class="surgical-info-card">
                <h6><i class="fas fa-address-book"></i> Contact Information</h6>
                <p><i class="fas fa-phone-alt"></i> +265 (0) 1 526 266<br><i class="fas fa-envelope"></i> medical@zch@health.gov.mw</p>
              </div>
            </div>
          </div>

          <p class="mt-3" id="deptSummary">The Medical Department provides inpatient and outpatient care for acute and chronic conditions, supported by specialist clinics and multidisciplinary teams.</p>

          <div class="dept-subservices">
            <h5 id="deptUnitsTitle">Units Under Medical Department</h5>
            <ul id="deptUnitsList">
              <li>Internal Medicine</li>
              <li>Cardiology</li>
              <li>Neurology</li>
              <li>TB &amp; Respiratory Clinic</li>
              <li>Eye Clinic</li>
              <li>Skin Clinic</li>
              <li>Physiotherapy</li>
              <li>Pharmacy</li>
              <li>Palliative Care</li>
            </ul>
          </div>
        </article>

        <div class="dept-faq-block">
          <h4>Health &amp; Tips Info</h4>
          <div class="accordion" id="deptFaq">
            <div class="card">
              <div class="card-header" id="faqOne">
                <h5 class="mb-0">
                  <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#faqCollapseOne" aria-expanded="true" aria-controls="faqCollapseOne">
                    What conditions are handled in general medicine?
                  </button>
                </h5>
              </div>
              <div id="faqCollapseOne" class="collapse show" aria-labelledby="faqOne" data-parent="#deptFaq">
                <div class="card-body">General medicine handles a wide range of adult illnesses, including infections, chronic disease follow-up, and referral coordination when specialist care is needed.</div>
              </div>
            </div>
            <div class="card">
              <div class="card-header" id="faqTwo">
                <h5 class="mb-0">
                  <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#faqCollapseTwo" aria-expanded="false" aria-controls="faqCollapseTwo">
                    Can I visit the specialist clinics directly?
                  </button>
                </h5>
              </div>
              <div id="faqCollapseTwo" class="collapse" aria-labelledby="faqTwo" data-parent="#deptFaq">
                <div class="card-body">Some clinics may require referral or an initial review in general medicine. Reception will guide you to the correct unit.</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
  (function () {
    var deptButtons = document.querySelectorAll('.dept-group-title[data-dept]');
    var renderBox = document.getElementById('deptRenderBox');
    var summaryNode = document.getElementById('deptSummary');
    var unitsTitleNode = document.getElementById('deptUnitsTitle');
    var unitsListNode = document.getElementById('deptUnitsList');
    var heroTitleNode = document.getElementById('deptHeroTitle');
    var heroTextNode = document.getElementById('deptHeroText');
    var heroImageNode = document.getElementById('deptHeroImage');

    if (!deptButtons.length || !renderBox || !summaryNode || !unitsTitleNode || !unitsListNode || !heroTitleNode || !heroTextNode || !heroImageNode) {
      return;
    }

    var deptMap = {
      'general-medicine': {
        heroTitle: 'Medical Department',
        heroText: 'The Medical Department provides inpatient and outpatient care for acute and chronic conditions, supported by specialist clinics and multidisciplinary teams.',
        heroImage: "{{ asset('images/services/service-one.jpg') }}",
        heroAlt: 'Medical department clinical care',
        title: 'General Medicine - Overview',
        text: 'General Medicine provides broad adult medical care for acute and chronic illness with coordinated specialist referrals when needed.',
        image: "{{ asset('images/services/service-one.jpg') }}",
        imageAlt: 'General medicine services',
        services: ['Acute Medical Assessment', 'Chronic Disease Follow-up', 'Inpatient Ward Reviews', 'Outpatient Consultations', 'Referral Coordination', 'Medication Review', 'Discharge Planning', 'Patient Education'],
        hours: 'Monday - Friday: 8:00 AM - 5:00 PM<br>Saturday: 8:00 AM - 1:00 PM<br>Sunday: Emergency Only',
        contact: '+265 (0) 1 526 266<br>medical@zch@health.gov.mw',
        summary: 'The Medical Department provides inpatient and outpatient care for acute and chronic conditions, supported by specialist clinics and multidisciplinary teams.',
        unitsTitle: 'Units Under Medical Department',
        units: ['Internal Medicine', 'Cardiology', 'Neurology', 'TB &amp; Respiratory Clinic', 'Eye Clinic', 'Skin Clinic', 'Physiotherapy', 'Pharmacy', 'Palliative Care']
      },
      'cardiology': {
        heroTitle: 'Medical Department',
        heroText: 'The Medical Department provides inpatient and outpatient care for acute and chronic conditions, supported by specialist clinics and multidisciplinary teams.',
        heroImage: "{{ asset('images/services/service-one.jpg') }}",
        heroAlt: 'Cardiology care services',
        title: 'Cardiology - Overview',
        text: 'Cardiology services support heart health through risk evaluation, clinical management, and ongoing monitoring of cardiac conditions.',
        image: "{{ asset('images/services/service-one.jpg') }}",
        imageAlt: 'Cardiology services',
        services: ['Heart Risk Assessment', 'Blood Pressure Monitoring', 'Cardiac Follow-up', 'Referral for Specialist Review', 'Medication Counseling'],
        hours: 'Monday - Friday: 8:00 AM - 5:00 PM<br>Saturday: 8:00 AM - 1:00 PM<br>Sunday: Emergency Only',
        contact: '+265 (0) 1 526 266<br>cardiology@zch@health.gov.mw',
        summary: 'Cardiology manages heart-related illnesses and supports follow-up care for patients with cardiovascular conditions.',
        unitsTitle: 'Units Under Medical Department',
        units: ['Cardiology Clinic', 'Cardiac Follow-up', 'Referral Support']
      },
      'neurology': {
        heroTitle: 'Medical Department',
        heroText: 'The Medical Department provides inpatient and outpatient care for acute and chronic conditions, supported by specialist clinics and multidisciplinary teams.',
        heroImage: "{{ asset('images/services/service-one1.jpg') }}",
        heroAlt: 'Neurology care services',
        title: 'Neurology - Overview',
        text: 'Neurology services assess and manage disorders of the brain, spinal cord, and nerves through specialist consultation and follow-up.',
        image: "{{ asset('images/services/service-one1.jpg') }}",
        imageAlt: 'Neurology care services',
        services: ['Neurological Assessment', 'Stroke Follow-up', 'Seizure Management', 'Nerve Disorder Review', 'Referral Coordination'],
        hours: 'Monday - Friday: 8:00 AM - 5:00 PM<br>Saturday: 8:00 AM - 1:00 PM<br>Sunday: Emergency Only',
        contact: '+265 (0) 1 526 266<br>neurology@zch@health.gov.mw',
        summary: 'Neurology services help diagnose and manage disorders of the nervous system with specialist follow-up.',
        unitsTitle: 'Units Under Medical Department',
        units: ['Neurology Clinic', 'Stroke Follow-up', 'Seizure Review']
      },
      'tb-respiratory': {
        heroTitle: 'Medical Department',
        heroText: 'The Medical Department provides inpatient and outpatient care for acute and chronic conditions, supported by specialist clinics and multidisciplinary teams.',
        heroImage: "{{ asset('images/services/service-one.jpg') }}",
        heroAlt: 'TB and respiratory clinic',
        title: 'TB &amp; Respiratory Clinic - Overview',
        text: 'TB and Respiratory services focus on screening, treatment, and follow-up for pulmonary infections and chronic breathing disorders.',
        image: "{{ asset('images/services/service-one.jpg') }}",
        imageAlt: 'TB and respiratory care services',
        services: ['TB Screening', 'Respiratory Assessment', 'Medication Follow-up', 'Patient Counseling', 'Referral Support'],
        hours: 'Monday - Friday: 8:00 AM - 5:00 PM<br>Saturday: 8:00 AM - 1:00 PM<br>Sunday: Emergency Only',
        contact: '+265 (0) 1 526 266<br>tb@zch@health.gov.mw',
        summary: 'TB and respiratory care supports diagnosis, treatment, and follow-up for breathing and pulmonary conditions.',
        unitsTitle: 'Units Under Medical Department',
        units: ['TB Clinic', 'Respiratory Clinic', 'Medication Follow-up']
      },
      'skin-clinic': {
        heroTitle: 'Medical Department',
        heroText: 'The Medical Department provides inpatient and outpatient care for acute and chronic conditions, supported by specialist clinics and multidisciplinary teams.',
        heroImage: "{{ asset('images/services/service-three1a.jpg') }}",
        heroAlt: 'Skin clinic services',
        title: 'Skin Clinic - Overview',
        text: 'The Skin Clinic provides diagnosis and treatment for common and complex dermatological conditions with outpatient follow-up.',
        image: "{{ asset('images/services/service-three1a.jpg') }}",
        imageAlt: 'Skin clinic services',
        services: ['Dermatology Consultations', 'Skin Condition Treatment', 'Follow-up Review', 'Patient Education', 'Referral Coordination'],
        hours: 'Monday - Friday: 8:00 AM - 5:00 PM<br>Saturday: 8:00 AM - 1:00 PM<br>Sunday: Emergency Only',
        contact: '+265 (0) 1 526 266<br>skin@zch@health.gov.mw',
        summary: 'Skin clinic services provide outpatient diagnosis and treatment for skin-related conditions.',
        unitsTitle: 'Units Under Medical Department',
        units: ['Skin Clinic', 'Outpatient Review', 'Referral Support']
      },
      'eye-clinic': {
        heroTitle: 'Medical Department',
        heroText: 'The Medical Department provides inpatient and outpatient care for acute and chronic conditions, supported by specialist clinics and multidisciplinary teams.',
        heroImage: "{{ asset('images/services/service-three.jpg') }}",
        heroAlt: 'Eye clinic services',
        title: 'Eye Clinic - Overview',
        text: 'Eye Clinic services include routine visual assessment, treatment of eye conditions, and referral for specialist procedures when needed.',
        image: "{{ asset('images/services/service-three.jpg') }}",
        imageAlt: 'Eye clinic care',
        services: ['Visual Assessment', 'Eye Condition Treatment', 'Glasses/Referral Advice', 'Patient Follow-up', 'Specialist Referral'],
        hours: 'Monday - Friday: 8:00 AM - 5:00 PM<br>Saturday: 8:00 AM - 1:00 PM<br>Sunday: Emergency Only',
        contact: '+265 (0) 1 526 266<br>eye@zch@health.gov.mw',
        summary: 'The Eye Clinic supports visual health through assessment, treatment, and appropriate referral.',
        unitsTitle: 'Units Under Medical Department',
        units: ['Eye Clinic', 'Visual Assessment', 'Referral Support']
      },
      'physiotherapy': {
        heroTitle: 'Medical Department',
        heroText: 'The Medical Department provides inpatient and outpatient care for acute and chronic conditions, supported by specialist clinics and multidisciplinary teams.',
        heroImage: "{{ asset('images/services/service-two.jpg') }}",
        heroAlt: 'Physiotherapy services',
        title: 'Physiotherapy - Overview',
        text: 'Physiotherapy supports rehabilitation, mobility restoration, and pain reduction after surgery, injury, or chronic illness.',
        image: "{{ asset('images/services/service-two.jpg') }}",
        imageAlt: 'Physiotherapy rehabilitation',
        services: ['Mobility Rehabilitation', 'Pain Reduction', 'Exercise Therapy', 'Post-Surgery Recovery', 'Injury Support'],
        hours: 'Monday - Friday: 8:00 AM - 5:00 PM<br>Saturday: 8:00 AM - 1:00 PM<br>Sunday: Emergency Only',
        contact: '+265 (0) 1 526 266<br>physio@zch@health.gov.mw',
        summary: 'Physiotherapy helps restore movement and reduce pain for patients recovering from injury, illness, or surgery.',
        unitsTitle: 'Units Under Medical Department',
        units: ['Physiotherapy Clinic', 'Rehabilitation Support', 'Mobility Follow-up']
      },
      'pharmacy': {
        heroTitle: 'Medical Department',
        heroText: 'The Medical Department provides inpatient and outpatient care for acute and chronic conditions, supported by specialist clinics and multidisciplinary teams.',
        heroImage: "{{ asset('images/services/service-three1.jpg') }}",
        heroAlt: 'Hospital pharmacy services',
        title: 'Pharmacy - Overview',
        text: 'Pharmacy services ensure safe dispensing, medication counseling, and treatment support aligned with clinical care plans.',
        image: "{{ asset('images/services/service-three1.jpg') }}",
        imageAlt: 'Hospital pharmacy services',
        services: ['Safe Dispensing', 'Medication Counseling', 'Prescription Review', 'Stock Support', 'Patient Education'],
        hours: 'Monday - Friday: 8:00 AM - 5:00 PM<br>Saturday: 8:00 AM - 1:00 PM<br>Sunday: Emergency Only',
        contact: '+265 (0) 1 526 266<br>pharmacy@zch@health.gov.mw',
        summary: 'Pharmacy ensures patients receive the right medications with safe counseling and treatment support.',
        unitsTitle: 'Units Under Medical Department',
        units: ['Pharmacy Counter', 'Dispensing Desk', 'Medication Counseling']
      },
      'palliative-care': {
        heroTitle: 'Medical Department',
        heroText: 'The Medical Department provides inpatient and outpatient care for acute and chronic conditions, supported by specialist clinics and multidisciplinary teams.',
        heroImage: "{{ asset('images/services/service-five.jpg') }}",
        heroAlt: 'Palliative care support',
        title: 'Palliative Care - Overview',
        text: 'Palliative Care improves quality of life through pain relief, symptom management, and psychosocial support for patients and families.',
        image: "{{ asset('images/services/service-five.jpg') }}",
        imageAlt: 'Palliative care support',
        services: ['Pain Relief', 'Symptom Management', 'Family Counseling', 'Psychosocial Support', 'End-of-Life Care'],
        hours: 'Monday - Friday: 8:00 AM - 5:00 PM<br>Saturday: 8:00 AM - 1:00 PM<br>Sunday: Emergency Only',
        contact: '+265 (0) 1 526 266<br>palliative@zch@health.gov.mw',
        summary: 'Palliative care supports quality of life through compassionate symptom control and family-centered care.',
        unitsTitle: 'Units Under Medical Department',
        units: ['Palliative Care Team', 'Symptom Support', 'Counseling Desk']
      }
    };

    function setActiveButton(dept) {
      deptButtons.forEach(function (btn) {
        btn.classList.toggle('is-active', btn.getAttribute('data-dept') === dept);
      });
    }

    function renderDepartment(dept) {
      var active = deptMap[dept] || deptMap['general-medicine'];
      heroTitleNode.textContent = active.heroTitle;
      heroTextNode.textContent = active.heroText;
      heroImageNode.src = active.heroImage;
      heroImageNode.alt = active.heroAlt;
      renderBox.innerHTML =
        '<h5>' + active.title + '</h5>' +
        '<p>' + active.text + '</p>' +
        '<img loading="lazy" src="' + active.image + '" alt="' + active.imageAlt + '" class="img-fluid">' +
        '<h6><i class="far fa-check-circle"></i> Core Services &amp; Functions</h6>' +
        '<ul class="operating-theatre-list">' +
        active.services.map(function (service) {
          return '<li>' + service + '</li>';
        }).join('') +
        '</ul>' +
        '<div class="surgical-info-grid">' +
          '<div class="surgical-info-card">' +
            '<h6><i class="far fa-clock"></i> Operating Hours</h6>' +
            '<p>' + active.hours + '</p>' +
          '</div>' +
          '<div class="surgical-info-card">' +
            '<h6><i class="fas fa-address-book"></i> Contact Information</h6>' +
            '<p><i class="fas fa-phone-alt"></i> ' + active.contact + '</p>' +
          '</div>' +
        '</div>';
      summaryNode.innerHTML = active.summary;
      unitsTitleNode.innerHTML = active.unitsTitle;
      unitsListNode.innerHTML = active.units.map(function (unit) {
        return '<li>' + unit + '</li>';
      }).join('');
      setActiveButton(dept);
    }

    deptButtons.forEach(function (btn) {
      btn.addEventListener('click', function (event) {
        event.preventDefault();
        var dept = btn.getAttribute('data-dept');
        history.replaceState(null, '', '#' + dept);
        renderDepartment(dept);
      });
    });

    var initialDept = (window.location.hash || '#general-medicine').replace('#', '') || 'general-medicine';
    renderDepartment(initialDept);
  })();
</script>
@endsection
