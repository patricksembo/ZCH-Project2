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
      <h1>EMERGENCY DEPARTMENT</h1>
      <ul class="title-menu clearfix">
        <li><a href="{{ route('home') }}">home &nbsp;/</a></li>
        <li>EMERGENCY DEPARTMENT</li>
      </ul>
    </div>
  </div>
</section>

<section class="department-layout section">
  <div class="container">
    <div class="row">
      <aside class="col-lg-4 col-xl-3 mb-4 mb-lg-0">
        <div class="dept-sidebar-box">
          <h5 class="dept-sidebar-heading">Emergency Department</h5>
          <div class="dept-group">
            <a class="dept-group-title is-active" href="#triage" data-dept="triage">Triage Unit <i class="fas fa-arrow-right"></i></a>
            <ul class="dept-sublist">
              <li><a href="#triage">Triage Unit <i class="fas fa-angle-right"></i></a></li>
            </ul>
          </div>
          <div class="dept-group">
            <a class="dept-group-title" href="#resuscitation" data-dept="resuscitation">Resuscitation Area <i class="fas fa-arrow-right"></i></a>
            <ul class="dept-sublist">
              <li><a href="#resuscitation">Resuscitation Area <i class="fas fa-angle-right"></i></a></li>
            </ul>
          </div>
          <div class="dept-group">
            <a class="dept-group-title" href="#observation" data-dept="observation">Observation Beds <i class="fas fa-arrow-right"></i></a>
            <ul class="dept-sublist">
              <li><a href="#observation">Observation Beds <i class="fas fa-angle-right"></i></a></li>
            </ul>
          </div>
          <div class="dept-group">
            <a class="dept-group-title" href="#minor-theatre" data-dept="minor-theatre">Emergency Minor Theatre <i class="fas fa-arrow-right"></i></a>
            <ul class="dept-sublist">
              <li><a href="#minor-theatre">Emergency Minor Theatre <i class="fas fa-angle-right"></i></a></li>
            </ul>
          </div>
          <div class="dept-group">
            <a class="dept-group-title" href="#icu" data-dept="icu">ICU Coordination <i class="fas fa-arrow-right"></i></a>
            <ul class="dept-sublist">
              <li><a href="#icu">ICU Coordination <i class="fas fa-angle-right"></i></a></li>
            </ul>
          </div>
          <div class="dept-group">
            <a class="dept-group-title" href="#referral-desk" data-dept="referral-desk">Ambulance &amp; Referral Desk <i class="fas fa-arrow-right"></i></a>
            <ul class="dept-sublist">
              <li><a href="#referral-desk">Ambulance &amp; Referral Desk <i class="fas fa-angle-right"></i></a></li>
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
        <article class="dept-content-card" id="emergency-dept-content" data-current-dept="triage">
          <div class="surgical-hero">
            <div class="surgical-hero-copy">
              <span class="surgical-kicker">Zomba Central Hospital</span>
              <h3 id="deptHeroTitle">Emergency Department</h3>
              <p id="deptHeroText">The Emergency Department operates 24/7 for trauma, acute illness, and urgent stabilization, with fast triage and specialist referral pathways.</p>
            </div>
            <img id="deptHeroImage" loading="lazy" src="{{ asset('images/services/1sliderslider-bg-1a.jpg') }}" alt="Emergency response team" class="img-fluid">
          </div>

          <div class="dept-render-box" id="deptRenderBox">
            <h5>Triage Unit - Overview</h5>
            <p>Immediate triage and life-saving interventions help stabilize patients quickly and route them to the right level of care.</p>

            <img loading="lazy" src="{{ asset('images/services/1sliderslider-bg-1a.jpg') }}" alt="Emergency triage services" class="img-fluid">

            <h6><i class="far fa-check-circle"></i> Core Services &amp; Functions</h6>
            <ul class="operating-theatre-list">
              <li>Immediate Triage Assessment</li>
              <li>Life-Saving Interventions</li>
              <li>Vital Signs Monitoring</li>
              <li>Rapid Patient Prioritization</li>
              <li>Referral to Specialist Care</li>
              <li>Emergency Communication Support</li>
              <li>Acute Stabilization</li>
              <li>Family Update Coordination</li>
            </ul>

            <div class="surgical-info-grid">
              <div class="surgical-info-card">
                <h6><i class="far fa-clock"></i> Operating Hours</h6>
                <p>24 Hours Daily</p>
              </div>
              <div class="surgical-info-card">
                <h6><i class="fas fa-address-book"></i> Contact Information</h6>
                <p><i class="fas fa-phone-alt"></i> +265 (0) 1 526 266<br><i class="fas fa-envelope"></i> emergency@zch@health.gov.mw</p>
              </div>
            </div>
          </div>

          <p class="mt-3" id="deptSummary">The Emergency Department operates 24/7 for trauma, acute illness, and urgent stabilization, with fast triage and specialist referral pathways.</p>

          <div class="dept-subservices">
            <h5 id="deptUnitsTitle">Units Under Emergency Department</h5>
            <ul id="deptUnitsList">
              <li>Triage Unit</li>
              <li>Resuscitation Area</li>
              <li>Observation Beds</li>
              <li>Emergency Minor Theatre</li>
              <li>ICU Coordination</li>
              <li>Ambulance and Referral Desk</li>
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
                    When should I come to the emergency department?
                  </button>
                </h5>
              </div>
              <div id="faqCollapseOne" class="collapse show" aria-labelledby="faqOne" data-parent="#deptFaq">
                <div class="card-body">Come immediately for chest pain, severe bleeding, breathing difficulty, loss of consciousness, major trauma, or any life-threatening condition.</div>
              </div>
            </div>
            <div class="card">
              <div class="card-header" id="faqTwo">
                <h5 class="mb-0">
                  <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#faqCollapseTwo" aria-expanded="false" aria-controls="faqCollapseTwo">
                    What happens after triage?
                  </button>
                </h5>
              </div>
              <div id="faqCollapseTwo" class="collapse" aria-labelledby="faqTwo" data-parent="#deptFaq">
                <div class="card-body">After triage, patients are directed to resuscitation, observation, minor theatre, ICU coordination, or specialist referral depending on severity.</div>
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
      'triage': {
        heroTitle: 'Emergency Department',
        heroText: 'The Emergency Department operates 24/7 for trauma, acute illness, and urgent stabilization, with fast triage and specialist referral pathways.',
        heroImage: "{{ asset('images/services/1sliderslider-bg-1a.jpg') }}",
        heroAlt: 'Emergency response team',
        title: 'Triage Unit - Overview',
        text: 'Immediate triage and life-saving interventions help stabilize patients quickly and route them to the right level of care.',
        image: "{{ asset('images/services/1sliderslider-bg-1a.jpg') }}",
        imageAlt: 'Emergency triage services',
        services: ['Immediate Triage Assessment', 'Life-Saving Interventions', 'Vital Signs Monitoring', 'Rapid Patient Prioritization', 'Referral to Specialist Care', 'Emergency Communication Support', 'Acute Stabilization', 'Family Update Coordination'],
        hours: '24 Hours Daily',
        contact: '+265 (0) 1 526 266<br>emergency@zch@health.gov.mw',
        summary: 'The Emergency Department operates 24/7 for trauma, acute illness, and urgent stabilization, with fast triage and specialist referral pathways.',
        unitsTitle: 'Units Under Emergency Department',
        units: ['Triage Unit', 'Resuscitation Area', 'Observation Beds', 'Emergency Minor Theatre', 'ICU Coordination', 'Ambulance and Referral Desk']
      },
      'resuscitation': {
        heroTitle: 'Emergency Department',
        heroText: 'The Emergency Department operates 24/7 for trauma, acute illness, and urgent stabilization, with fast triage and specialist referral pathways.',
        heroImage: "{{ asset('images/services/service-two.jpg') }}",
        heroAlt: 'Emergency resuscitation care',
        title: 'Resuscitation Area - Overview',
        text: 'The resuscitation area is equipped for immediate stabilization of critically ill patients requiring urgent intervention.',
        image: "{{ asset('images/services/service-two.jpg') }}",
        imageAlt: 'Resuscitation care services',
        services: ['Airway Support', 'Breathing Support', 'Circulation Support', 'Shock Management', 'Urgent Procedures', 'Critical Monitoring'],
        hours: '24 Hours Daily',
        contact: '+265 (0) 1 526 266<br>resuscitation@zch@health.gov.mw',
        summary: 'The resuscitation area stabilizes the most critical patients before transfer to ICU, theatre, or another ward.',
        unitsTitle: 'Units Under Emergency Department',
        units: ['Resuscitation Bay', 'Critical Monitoring', 'Referral Support']
      },
      'observation': {
        heroTitle: 'Emergency Department',
        heroText: 'The Emergency Department operates 24/7 for trauma, acute illness, and urgent stabilization, with fast triage and specialist referral pathways.',
        heroImage: "{{ asset('images/services/service-one1.jpg') }}",
        heroAlt: 'Observation beds',
        title: 'Observation Beds - Overview',
        text: 'Observation beds provide short-term monitoring for patients who need continued review before discharge or admission.',
        image: "{{ asset('images/services/service-one1.jpg') }}",
        imageAlt: 'Observation bed services',
        services: ['Short-Term Monitoring', 'Repeat Vital Signs', 'Pain Control', 'Treatment Review', 'Discharge Preparation'],
        hours: '24 Hours Daily',
        contact: '+265 (0) 1 526 266<br>observation@zch@health.gov.mw',
        summary: 'Observation beds are used for patients who require ongoing review but do not yet need full admission.',
        unitsTitle: 'Units Under Emergency Department',
        units: ['Observation Ward', 'Monitoring Desk', 'Discharge Review']
      },
      'minor-theatre': {
        heroTitle: 'Emergency Department',
        heroText: 'The Emergency Department operates 24/7 for trauma, acute illness, and urgent stabilization, with fast triage and specialist referral pathways.',
        heroImage: "{{ asset('images/services/service-five.jpg') }}",
        heroAlt: 'Emergency minor theatre',
        title: 'Emergency Minor Theatre - Overview',
        text: 'The emergency minor theatre handles urgent procedures that can be completed safely without full theatre admission.',
        image: "{{ asset('images/services/service-five.jpg') }}",
        imageAlt: 'Emergency minor theatre services',
        services: ['Minor Surgical Procedures', 'Wound Suturing', 'Dressing and Cleaning', 'Urgent Procedure Support', 'Procedure Prep'],
        hours: '24 Hours Daily',
        contact: '+265 (0) 1 526 266<br>minor.theatre@zch@health.gov.mw',
        summary: 'The minor theatre supports urgent procedures and reduces delays for emergency patients requiring prompt intervention.',
        unitsTitle: 'Units Under Emergency Department',
        units: ['Minor Theatre', 'Procedure Support', 'Sterile Preparation']
      },
      'icu': {
        heroTitle: 'Emergency Department',
        heroText: 'The Emergency Department operates 24/7 for trauma, acute illness, and urgent stabilization, with fast triage and specialist referral pathways.',
        heroImage: "{{ asset('images/services/service-two1a.jpg') }}",
        heroAlt: 'ICU coordination',
        title: 'ICU Coordination - Overview',
        text: 'ICU coordination links emergency patients with critical care teams when advanced monitoring and support are required.',
        image: "{{ asset('images/services/service-two1a.jpg') }}",
        imageAlt: 'ICU coordination services',
        services: ['Critical Care Referral', 'Intensive Monitoring', 'Bed Coordination', 'Ventilation Support Referral', 'Specialist Handover'],
        hours: '24 Hours Daily',
        contact: '+265 (0) 1 526 266<br>icu@zch@health.gov.mw',
        summary: 'ICU coordination ensures seamless transfer of critically ill patients into advanced care settings.',
        unitsTitle: 'Units Under Emergency Department',
        units: ['ICU Coordination Desk', 'Critical Care Handover', 'Transport Support']
      },
      'referral-desk': {
        heroTitle: 'Emergency Department',
        heroText: 'The Emergency Department operates 24/7 for trauma, acute illness, and urgent stabilization, with fast triage and specialist referral pathways.',
        heroImage: "{{ asset('images/services/1doctor-lab-3a.jpg') }}",
        heroAlt: 'Ambulance and referral desk',
        title: 'Ambulance &amp; Referral Desk - Overview',
        text: 'The referral desk coordinates incoming ambulance cases, outbound transfers, and links patients to specialist services.',
        image: "{{ asset('images/services/1doctor-lab-3a.jpg') }}",
        imageAlt: 'Ambulance and referral desk',
        services: ['Ambulance Coordination', 'Patient Transfer', 'Referral Handling', 'Call Logging', 'Specialist Handover'],
        hours: '24 Hours Daily',
        contact: '+265 (0) 1 526 266<br>referrals@zch@health.gov.mw',
        summary: 'The referral desk manages transfers into and out of the emergency department and keeps the patient flow moving.',
        unitsTitle: 'Units Under Emergency Department',
        units: ['Referral Desk', 'Ambulance Support', 'Transfer Coordination']
      }
    };

    function setActiveButton(dept) {
      deptButtons.forEach(function (btn) {
        btn.classList.toggle('is-active', btn.getAttribute('data-dept') === dept);
      });
    }

    function renderDepartment(dept) {
      var active = deptMap[dept] || deptMap['triage'];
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

    var initialDept = (window.location.hash || '#triage').replace('#', '') || 'triage';
    renderDepartment(initialDept);
  })();
</script>
@endsection
