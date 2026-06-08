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

  .dept-group-title:hover {
    background: #00a8cc;
    color: #fff !important;
  }

  .dept-group-title.is-active {
    background: #00a8cc;
  }

  .dept-group:first-child .dept-group-title {
    background: #00a8cc;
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

<!--Page Title-->
<section class="page-title text-center" style="background-image:url({{ asset('images/background/3a.jpg') }});">
  <div class="container">
    <div class="title-text">
      <h1>SURGICAL DEPARTMENT</h1>
      <ul class="title-menu clearfix">
        <li><a href="{{ route('home') }}">home &nbsp;/</a></li>
        <li>SURGICAL DEPARTMENT</li>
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
          <h5 class="dept-sidebar-heading">Surgical Department</h5>
          <div class="dept-group">
            <a class="dept-group-title is-active" href="#operating-theatre" data-dept="operating-theatre">Operating Theatre <i class="fas fa-arrow-right"></i></a>
            <ul class="dept-sublist">
              <li><a href="#operating-theatre">Operating Theatre <i class="fas fa-angle-right"></i></a></li>
            </ul>
          </div>
          <div class="dept-group">
            <a class="dept-group-title" href="#urology" data-dept="urology">Urology <i class="fas fa-arrow-right"></i></a>
            <ul class="dept-sublist">
              <li><a href="#urology">Urology <i class="fas fa-angle-right"></i></a></li>
            </ul>
          </div>
          <div class="dept-group">
            <a class="dept-group-title" href="#dental-care" data-dept="dental-care">Dental Care <i class="fas fa-arrow-right"></i></a>
            <ul class="dept-sublist">
              <li><a href="#dental-care">Dental Care <i class="fas fa-angle-right"></i></a></li>
            </ul>
          </div>
          <div class="dept-group">
            <a class="dept-group-title" href="#orthopedic" data-dept="orthopedic">Orthopedic <i class="fas fa-arrow-right"></i></a>
            <ul class="dept-sublist">
              <li><a href="#orthopedic">Orthopedic <i class="fas fa-angle-right"></i></a></li>
            </ul>
          </div>
          <div class="dept-group">
            <a class="dept-group-title" href="#surgery" data-dept="surgery">Surgery <i class="fas fa-arrow-right"></i></a>
            <ul class="dept-sublist">
              <li><a href="#surgery">Surgery <i class="fas fa-angle-right"></i></a></li>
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
        <article class="dept-content-card" id="surgical-dept-content" data-current-dept="operating-theatre">
          <div class="surgical-hero">
            <div class="surgical-hero-copy">
              <span class="surgical-kicker">Zomba Central Hospital</span>
              <h3 id="deptHeroTitle">Surgical Department</h3>
              <p id="deptHeroText">Safe, specialist, and patient-centered surgical care delivered by experienced multidisciplinary teams.</p>
            </div>
            <img id="deptHeroImage" loading="lazy" src="{{ asset('images/services/service-five.jpg') }}" alt="Operating theatre care team" class="img-fluid">
          </div>

          <div class="dept-render-box" id="deptRenderBox">
            <h5>Operating Theatre - Overview</h5>
            <p>Our Operating Theatre is a state-of-the-art surgical facility equipped with modern technology and staffed by experienced surgical teams to perform a wide range of operative procedures safely and efficiently.</p>

            <img loading="lazy" src="{{ asset('images/services/service-five.jpg') }}" alt="Operating theatre care team" class="img-fluid">

            <h6><i class="far fa-check-circle"></i> Core Services &amp; Functions</h6>
            <ul class="operating-theatre-list">
              <li>General Surgical Procedures</li>
              <li>Orthopedic Surgeries</li>
              <li>Gynecological Surgeries</li>
              <li>Urological Surgeries</li>
              <li>ENT Surgeries</li>
              <li>Ophthalmic Surgeries</li>
              <li>Emergency Surgeries</li>
              <li>Minimally Invasive Surgeries</li>
              <li>Anesthesia Services</li>
              <li>Post-Operative Recovery Care</li>
              <li>Sterilization &amp; Infection Control</li>
              <li>Advanced Surgical Equipment</li>
            </ul>

            <div class="surgical-info-grid">
              <div class="surgical-info-card">
                <h6><i class="far fa-clock"></i> Operating Hours</h6>
                <p>Monday - Friday: 7:00 AM - 6:00 PM<br>Saturday: 8:00 AM - 2:00 PM<br>Sunday: Emergency Surgeries Only</p>
              </div>
              <div class="surgical-info-card">
                <h6><i class="fas fa-address-book"></i> Contact Information</h6>
                <p><i class="fas fa-phone-alt"></i> +265 (0) 1 526 266<br><i class="fas fa-envelope"></i> theatre@zch@health.gov.mw</p>
              </div>
            </div>
          </div>

          <p class="mt-3" id="deptSummary">The Surgical Department provides safe, specialized care across multiple units, including General Surgery, Orthopedics, ENT, and Urology. Our team works with modern theatre protocols and post-operative support to improve patient outcomes.</p>

          <div class="dept-subservices">
            <h5 id="deptUnitsTitle">Units Under Surgical Department</h5>
            <ul id="deptUnitsList">
              <li>General Surgery</li>
              <li>Orthopedic Surgery</li>
              <li>ENT Surgery</li>
              <li>Urology</li>
              <li>Anesthesia &amp; Recovery</li>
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
                    Which Department Should I Visit First?
                  </button>
                </h5>
              </div>
              <div id="faqCollapseOne" class="collapse show" aria-labelledby="faqOne" data-parent="#deptFaq">
                <div class="card-body">Start at Outpatient or Emergency triage for assessment. You will then be directed to the appropriate specialist department.</div>
              </div>
            </div>
            <div class="card">
              <div class="card-header" id="faqTwo">
                <h5 class="mb-0">
                  <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#faqCollapseTwo" aria-expanded="false" aria-controls="faqCollapseTwo">
                    Do I Need A Referral For Specialist Clinics?
                  </button>
                </h5>
              </div>
              <div id="faqCollapseTwo" class="collapse" aria-labelledby="faqTwo" data-parent="#deptFaq">
                <div class="card-body">Some clinics accept direct visits, while others require referral from a clinician. Reception will guide you on arrival.</div>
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
      'operating-theatre': {
        heroTitle: 'Surgical Department',
        heroText: 'Safe, specialist, and patient-centered surgical care delivered by experienced multidisciplinary teams.',
        heroImage: "{{ asset('images/services/service-five.jpg') }}",
        heroAlt: 'Operating theatre care team',
        title: 'Operating Theatre - Overview',
        text: 'Our Operating Theatre is a state-of-the-art surgical facility equipped with modern technology and staffed by experienced surgical teams to perform a wide range of operative procedures safely and efficiently.',
        image: "{{ asset('images/services/service-five.jpg') }}",
        imageAlt: 'Operating theatre care team',
        services: ['General Surgical Procedures', 'Orthopedic Surgeries', 'Gynecological Surgeries', 'Urological Surgeries', 'ENT Surgeries', 'Ophthalmic Surgeries', 'Emergency Surgeries', 'Minimally Invasive Surgeries', 'Anesthesia Services', 'Post-Operative Recovery Care', 'Sterilization &amp; Infection Control', 'Advanced Surgical Equipment'],
        hours: 'Monday - Friday: 7:00 AM - 6:00 PM<br>Saturday: 8:00 AM - 2:00 PM<br>Sunday: Emergency Surgeries Only',
        contact: '+265 (0) 1 526 266<br>theatre@zch@health.gov.mw',
        summary: 'The Surgical Department provides safe, specialized care across multiple units, including General Surgery, Orthopedics, ENT, and Urology. Our team works with modern theatre protocols and post-operative support to improve patient outcomes.',
        unitsTitle: 'Units Under Surgical Department',
        units: ['General Surgery', 'Orthopedic Surgery', 'ENT Surgery', 'Urology', 'Anesthesia &amp; Recovery']
      },
      'urology': {
        heroTitle: 'Surgical Department',
        heroText: 'Safe, specialist, and patient-centered surgical care delivered by experienced multidisciplinary teams.',
        heroImage: "{{ asset('images/services/service-four.jpg') }}",
        heroAlt: 'Urology care services',
        title: 'Urology - Overview',
        text: 'The Urology department specializes in diagnosing and treating conditions of the urinary tract and male reproductive system.',
        image: "{{ asset('images/services/service-four.jpg') }}",
        imageAlt: 'Urology care services',
        services: ['Kidney Stone Treatment', 'Prostate Care', 'Urinary Tract Infections', 'Bladder Disorder Management', 'Male Infertility Treatment', 'Urological Surgery', 'Cystoscopy Procedures', 'Pediatric Urology'],
        hours: 'Monday - Friday: 8:00 AM - 5:00 PM<br>Saturday: 8:00 AM - 1:00 PM<br>Sunday &amp; Public Holidays: Emergency Only',
        contact: '+265 (0) 1 526 266<br>urology@zch@health.gov.mw',
        summary: 'Urology services focus on diagnosis, treatment, and follow-up for urinary tract and male reproductive health conditions.',
        unitsTitle: 'Units Under Surgical Department',
        units: ['Urology Clinic', 'Minor Procedures', 'Follow-up Care']
      },
      'dental-care': {
        heroTitle: 'Surgical Department',
        heroText: 'Safe, specialist, and patient-centered surgical care delivered by experienced multidisciplinary teams.',
        heroImage: "{{ asset('images/services/service-three.jpg') }}",
        heroAlt: 'Dental care services',
        title: 'Dental Care - Overview',
        text: 'Our Dental Care department provides comprehensive oral health services for patients of all ages.',
        image: "{{ asset('images/services/service-three.jpg') }}",
        imageAlt: 'Dental care services',
        services: ['Routine Dental Checkups', 'Tooth Extractions', 'Root Canal Treatment', 'Dental Surgery', 'Teeth Cleaning &amp; Whitening', 'Orthodontics', 'Pediatric Dentistry', 'Emergency Dental Care'],
        hours: 'Monday - Friday: 8:00 AM - 5:00 PM<br>Saturday: 8:00 AM - 1:00 PM<br>Sunday &amp; Public Holidays: Emergency Only',
        contact: '+265 (0) 1 526 266<br>dental@zch@health.gov.mw',
        summary: 'Dental services support oral health, preventive care, and essential treatment for patients of all ages.',
        unitsTitle: 'Units Under Surgical Department',
        units: ['Dental Clinic', 'Surgery Support', 'Pediatric Dentistry']
      },
      'orthopedic': {
        heroTitle: 'Surgical Department',
        heroText: 'Safe, specialist, and patient-centered surgical care delivered by experienced multidisciplinary teams.',
        heroImage: "{{ asset('images/services/service-two.jpg') }}",
        heroAlt: 'Orthopedic care services',
        title: 'Orthopedic - Overview',
        text: 'The Orthopedic department provides surgical and non-surgical care for musculoskeletal conditions.',
        image: "{{ asset('images/services/service-two.jpg') }}",
        imageAlt: 'Orthopedic care services',
        services: ['Fracture Treatment', 'Joint Replacement Surgery', 'Sports Injury Management', 'Arthritis Treatment', 'Spine Surgery', 'Physiotherapy Services', 'Pediatric Orthopedics', 'Trauma Care'],
        hours: 'Monday - Friday: 8:00 AM - 5:00 PM<br>Saturday: 8:00 AM - 1:00 PM<br>Sunday &amp; Public Holidays: Emergency Only',
        contact: '+265 (0) 1 526 266<br>orthopedic@zch@health.gov.mw',
        summary: 'Orthopedic care focuses on bones, joints, muscles, and rehabilitation after trauma or surgery.',
        unitsTitle: 'Units Under Surgical Department',
        units: ['Orthopedic Ward', 'Trauma Care', 'Physiotherapy Support']
      },
      'surgery': {
        heroTitle: 'Surgical Department',
        heroText: 'Safe, specialist, and patient-centered surgical care delivered by experienced multidisciplinary teams.',
        heroImage: "{{ asset('images/services/service-one.jpg') }}",
        heroAlt: 'Surgery department services',
        title: 'Surgery - Overview',
        text: 'Our Surgery department performs various surgical procedures using modern techniques.',
        image: "{{ asset('images/services/service-one.jpg') }}",
        imageAlt: 'Surgery department services',
        services: ['General Surgery', 'Minimally Invasive Surgery', 'Emergency Surgery', 'Pre-Operative Assessment', 'Post-Operative Care', 'Surgical Consultation', 'Wound Management', 'Specialized Procedures'],
        hours: 'Monday - Friday: 8:00 AM - 5:00 PM<br>Saturday: 8:00 AM - 1:00 PM<br>Sunday: Emergency Only',
        contact: '+265 (0) 1 526 266<br>surgery@zch@health.gov.mw',
        summary: 'Surgery services provide consultation, operation, and follow-up care across a wide range of procedures.',
        unitsTitle: 'Units Under Surgical Department',
        units: ['General Surgery', 'Operating Theatre', 'Recovery']
      }
    };

    function setActiveButton(dept) {
      deptButtons.forEach(function (btn) {
        btn.classList.toggle('is-active', btn.getAttribute('data-dept') === dept);
      });
    }

    function renderDepartment(dept) {
      var active = deptMap[dept] || deptMap['operating-theatre'];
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

    var initialDept = (window.location.hash || '#operating-theatre').replace('#', '') || 'operating-theatre';
    renderDepartment(initialDept);
  })();
</script>
@endsection
