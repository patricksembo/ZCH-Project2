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
      <h1>DIAGNOSTIC DEPARTMENT</h1>
      <ul class="title-menu clearfix">
        <li><a href="{{ route('home') }}">home &nbsp;/</a></li>
        <li>DIAGNOSTIC DEPARTMENT</li>
      </ul>
    </div>
  </div>
</section>

<section class="department-layout section">
  <div class="container">
    <div class="row">
      <aside class="col-lg-4 col-xl-3 mb-4 mb-lg-0">
        <div class="dept-sidebar-box">
          <h5 class="dept-sidebar-heading">Diagnostic Department</h5>
          <div class="dept-group">
            <a class="dept-group-title is-active" href="#laboratory" data-dept="laboratory">Laboratory <i class="fas fa-arrow-right"></i></a>
            <ul class="dept-sublist">
              <li><a href="#laboratory">Laboratory <i class="fas fa-angle-right"></i></a></li>
            </ul>
          </div>
          <div class="dept-group">
            <a class="dept-group-title" href="#radiology" data-dept="radiology">Radiology <i class="fas fa-arrow-right"></i></a>
            <ul class="dept-sublist">
              <li><a href="#radiology">Radiology <i class="fas fa-angle-right"></i></a></li>
            </ul>
          </div>
          <div class="dept-group">
            <a class="dept-group-title" href="#endoscopy" data-dept="endoscopy">Endoscopy <i class="fas fa-arrow-right"></i></a>
            <ul class="dept-sublist">
              <li><a href="#endoscopy">Endoscopy <i class="fas fa-angle-right"></i></a></li>
            </ul>
          </div>
          <div class="dept-group">
            <a class="dept-group-title" href="#sample-collection" data-dept="sample-collection">Sample Collection <i class="fas fa-arrow-right"></i></a>
            <ul class="dept-sublist">
              <li><a href="#sample-collection">Sample Collection <i class="fas fa-angle-right"></i></a></li>
            </ul>
          </div>
          <div class="dept-group">
            <a class="dept-group-title" href="#blood-bank" data-dept="blood-bank">Blood Bank Support <i class="fas fa-arrow-right"></i></a>
            <ul class="dept-sublist">
              <li><a href="#blood-bank">Blood Bank Support <i class="fas fa-angle-right"></i></a></li>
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
        <article class="dept-content-card" id="diagnostic-dept-content" data-current-dept="laboratory">
          <div class="surgical-hero">
            <div class="surgical-hero-copy">
              <span class="surgical-kicker">Zomba Central Hospital</span>
              <h3 id="deptHeroTitle">Diagnostic Department</h3>
              <p id="deptHeroText">Timely and accurate laboratory and imaging services that support safe clinical decision-making.</p>
            </div>
            <img id="deptHeroImage" loading="lazy" src="{{ asset('images/services/1doctor-lab-3a.jpg') }}" alt="Diagnostic laboratory services" class="img-fluid">
          </div>

          <div class="dept-render-box" id="deptRenderBox">
            <h5>Laboratory - Overview</h5>
            <p>Laboratory services support diagnosis through timely testing, quality assurance, and reliable reporting for inpatient and outpatient care.</p>

            <img loading="lazy" src="{{ asset('images/services/1doctor-lab-3a.jpg') }}" alt="Laboratory diagnostic services" class="img-fluid">

            <h6><i class="far fa-check-circle"></i> Core Services &amp; Functions</h6>
            <ul class="operating-theatre-list">
              <li>Clinical Chemistry</li>
              <li>Hematology</li>
              <li>Microbiology</li>
              <li>Sample Processing</li>
              <li>Result Verification</li>
              <li>Quality Control</li>
              <li>Emergency Test Support</li>
              <li>Referral Testing Coordination</li>
            </ul>

            <div class="surgical-info-grid">
              <div class="surgical-info-card">
                <h6><i class="far fa-clock"></i> Operating Hours</h6>
                <p>Monday - Friday: 8:00 AM - 5:00 PM<br>Saturday: 8:00 AM - 1:00 PM<br>Sunday: Emergency Only</p>
              </div>
              <div class="surgical-info-card">
                <h6><i class="fas fa-address-book"></i> Contact Information</h6>
                <p><i class="fas fa-phone-alt"></i> +265 (0) 1 526 266<br><i class="fas fa-envelope"></i> diagnostic@zch@health.gov.mw</p>
              </div>
            </div>
          </div>

          <p class="mt-3" id="deptSummary">The Diagnostic Department delivers reliable test results and imaging services that guide timely clinical decisions and treatment planning.</p>

          <div class="dept-subservices">
            <h5 id="deptUnitsTitle">Units Under Diagnostic Department</h5>
            <ul id="deptUnitsList">
              <li>Laboratory</li>
              <li>Radiology</li>
              <li>Endoscopy</li>
              <li>Sample Collection</li>
              <li>Blood Bank Support</li>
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
                    How long do test results take?
                  </button>
                </h5>
              </div>
              <div id="faqCollapseOne" class="collapse show" aria-labelledby="faqOne" data-parent="#deptFaq">
                <div class="card-body">Turnaround depends on the test type, but urgent results are prioritized and shared with the clinical team as soon as they are verified.</div>
              </div>
            </div>
            <div class="card">
              <div class="card-header" id="faqTwo">
                <h5 class="mb-0">
                  <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#faqCollapseTwo" aria-expanded="false" aria-controls="faqCollapseTwo">
                    Do I need a referral for imaging?
                  </button>
                </h5>
              </div>
              <div id="faqCollapseTwo" class="collapse" aria-labelledby="faqTwo" data-parent="#deptFaq">
                <div class="card-body">Most imaging services are accessed through a clinician’s request. Reception will direct you to the correct unit on arrival.</div>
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
      'laboratory': {
        heroTitle: 'Diagnostic Department',
        heroText: 'Timely and accurate laboratory and imaging services that support safe clinical decision-making.',
        heroImage: "{{ asset('images/services/1doctor-lab-3a.jpg') }}",
        heroAlt: 'Diagnostic laboratory services',
        title: 'Laboratory - Overview',
        text: 'Laboratory services support diagnosis through timely testing, quality assurance, and reliable reporting for inpatient and outpatient care.',
        image: "{{ asset('images/services/1doctor-lab-3a.jpg') }}",
        imageAlt: 'Laboratory diagnostic services',
        services: ['Clinical Chemistry', 'Hematology', 'Microbiology', 'Sample Processing', 'Result Verification', 'Quality Control', 'Emergency Test Support', 'Referral Testing Coordination'],
        hours: 'Monday - Friday: 8:00 AM - 5:00 PM<br>Saturday: 8:00 AM - 1:00 PM<br>Sunday: Emergency Only',
        contact: '+265 (0) 1 526 266<br>diagnostic@zch@health.gov.mw',
        summary: 'The Diagnostic Department delivers reliable test results and imaging services that guide timely clinical decisions and treatment planning.',
        unitsTitle: 'Units Under Diagnostic Department',
        units: ['Laboratory', 'Radiology', 'Endoscopy', 'Sample Collection', 'Blood Bank Support']
      },
      'radiology': {
        heroTitle: 'Diagnostic Department',
        heroText: 'Timely and accurate laboratory and imaging services that support safe clinical decision-making.',
        heroImage: "{{ asset('images/services/doctor-lab-1a.jpg') }}",
        heroAlt: 'Radiology imaging services',
        title: 'Radiology - Overview',
        text: 'Radiology delivers imaging services to support clinical decisions, including routine scans and urgent diagnostic imaging.',
        image: "{{ asset('images/services/service-three.jpg') }}",
        imageAlt: 'Radiology imaging services',
        services: ['X-ray Imaging', 'Ultrasound Services', 'Radiology Reporting', 'Urgent Imaging Support', 'Referral Imaging Coordination'],
        hours: 'Monday - Friday: 8:00 AM - 5:00 PM<br>Saturday: 8:00 AM - 1:00 PM<br>Sunday: Emergency Only',
        contact: '+265 (0) 1 526 266<br>radiology@zch@health.gov.mw',
        summary: 'Radiology supports diagnosis and treatment planning through imaging that is reviewed and reported by the clinical team.',
        unitsTitle: 'Units Under Diagnostic Department',
        units: ['X-ray', 'Ultrasound', 'Radiology Reporting']
      },
      'endoscopy': {
        heroTitle: 'Diagnostic Department',
        heroText: 'Timely and accurate laboratory and imaging services that support safe clinical decision-making.',
        heroImage: "{{ asset('images/services/service-fivea.jpg') }}",
        heroAlt: 'Endoscopy services',
        title: 'Endoscopy - Overview',
        text: 'Endoscopy services provide minimally invasive internal examinations for early detection, diagnosis, and guided intervention.',
        image: "{{ asset('images/services/service-fivea.jpg') }}",
        imageAlt: 'Endoscopy services',
        services: ['Diagnostic Endoscopy', 'Minimally Invasive Examination', 'Procedure Preparation', 'Specimen Support', 'Post-Procedure Observation'],
        hours: 'Monday - Friday: 8:00 AM - 4:00 PM<br>Saturday: 8:00 AM - 12:00 PM<br>Sunday: Emergency Only',
        contact: '+265 (0) 1 526 266<br>endoscopy@zch@health.gov.mw',
        summary: 'Endoscopy helps clinicians inspect internal structures and provide targeted interventions where required.',
        unitsTitle: 'Units Under Diagnostic Department',
        units: ['Endoscopy Suite', 'Recovery Observation', 'Referral Coordination']
      },
      'sample-collection': {
        heroTitle: 'Diagnostic Department',
        heroText: 'Timely and accurate laboratory and imaging services that support safe clinical decision-making.',
        heroImage: "{{ asset('images/services/service-one.jpg') }}",
        heroAlt: 'Sample collection services',
        title: 'Sample Collection - Overview',
        text: 'Sample collection ensures proper patient identification, specimen handling, and transportation for dependable test results.',
        image: "{{ asset('images/services/service-one.jpg') }}",
        imageAlt: 'Sample collection services',
        services: ['Specimen Registration', 'Blood Sample Collection', 'Transport Preparation', 'Patient Identification', 'Quality Handling'],
        hours: 'Monday - Friday: 8:00 AM - 5:00 PM<br>Saturday: 8:00 AM - 1:00 PM<br>Sunday: Emergency Only',
        contact: '+265 (0) 1 526 266<br>samples@zch@health.gov.mw',
        summary: 'Sample collection supports the rest of the department by ensuring specimens are collected and handled correctly.',
        unitsTitle: 'Units Under Diagnostic Department',
        units: ['Collection Desk', 'Lab Reception', 'Transport Support']
      },
      'blood-bank': {
        heroTitle: 'Diagnostic Department',
        heroText: 'Timely and accurate laboratory and imaging services that support safe clinical decision-making.',
        heroImage: "{{ asset('images/services/service-two.jpg') }}",
        heroAlt: 'Blood bank support',
        title: 'Blood Bank Support - Overview',
        text: 'Blood bank support provides safe storage, testing coordination, and transfusion support for patients who need blood products.',
        image: "{{ asset('images/services/service-two.jpg') }}",
        imageAlt: 'Blood bank support',
        services: ['Blood Grouping', 'Cross Matching', 'Inventory Support', 'Transfusion Coordination', 'Emergency Supply Support'],
        hours: '24 Hours Daily',
        contact: '+265 (0) 1 526 266<br>bloodbank@zch@health.gov.mw',
        summary: 'Blood bank support ensures safe transfusion processes and emergency blood availability for patient care.',
        unitsTitle: 'Units Under Diagnostic Department',
        units: ['Blood Bank', 'Transfusion Support', 'Emergency Coordination']
      }
    };

    function setActiveButton(dept) {
      deptButtons.forEach(function (btn) {
        btn.classList.toggle('is-active', btn.getAttribute('data-dept') === dept);
      });
    }

    function renderDepartment(dept) {
      var active = deptMap[dept] || deptMap['laboratory'];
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

    var initialDept = (window.location.hash || '#laboratory').replace('#', '') || 'laboratory';
    renderDepartment(initialDept);
  })();
</script>
@endsection
