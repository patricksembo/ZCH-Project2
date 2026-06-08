@extends('layouts.app')
@section('content')

<!--Page Title-->
<section class="page-title text-center" style="background-image:url({{ asset('images/background/3a.jpg') }});">
    <div class="container">
        <div class="title-text">
            <h1>DEPARTMENTS</h1>
            <ul class="title-menu clearfix">
                <li>
                    <a href="{{ route('home') }}">home &nbsp;/</a>
                </li>
                <li>DEPARTMENTS</li>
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
          <div class="dept-group" data-department="surgical">
            <a class="dept-group-title" href="#surgical">Surgical Department <i class="fas fa-arrow-right"></i></a>
            <ul class="dept-sublist dept-sublist-cards">
              <li>Operating Theatre</li>
              <li>Urology</li>
              <li>Dental Care</li>
              <li>Orthopedic</li>
              <li>Surgery</li>
            </ul>
          </div>
          <div class="dept-group" data-department="maternal-child">
            <a class="dept-group-title" href="#maternal-child">Maternal &amp; Child Department <i class="fas fa-arrow-right"></i></a>
            <ul class="dept-sublist dept-sublist-cards">
              <li>Kangaroo Care</li>
              <li>Nursery</li>
              <li>Maternity</li>
              <li>Antenatal</li>
              <li>Postnatal</li>
              <li>Obs &amp; Gynaecology</li>
              <li>Labour Ward</li>
              <li>Pediatrics</li>
            </ul>
          </div>
          <div class="dept-group" data-department="diagnostic">
            <a class="dept-group-title" href="#diagnostic">Diagnostic Department <i class="fas fa-arrow-right"></i></a>
            <ul class="dept-sublist dept-sublist-cards">
              <li>Laboratory</li>
              <li>Endoscopy</li>
              <li>Radiology</li>
            </ul>
          </div>
          <div class="dept-group" data-department="emergency">
            <a class="dept-group-title" href="#emergency">Emergency Department <i class="fas fa-arrow-right"></i></a>
            <ul class="dept-sublist dept-sublist-cards">
              <li>ICU (Intensive Care Unit)</li>
            </ul>
          </div>
          <div class="dept-group" data-department="medical">
            <a class="dept-group-title" href="#medical">Medical Department <i class="fas fa-arrow-right"></i></a>
            <ul class="dept-sublist dept-sublist-cards">
              <li>Neurology</li>
              <li>Skin Clinic</li>
              <li>Eye Clinic</li>
              <li>TB &amp; Respiratory</li>
              <li>Physiotherapy</li>
              <li>Pharmacy</li>
              <li>ODP</li>
              <li>IPD</li>
              <li>Palliative Care</li>
              <li>National Registration Bureau</li>
              <li>Mortuary</li>
              <li>Nutritionists Department</li>
              <li>One Stop Centre</li>
              <li>General Medicine</li>
              <li>Cardiology</li>
            </ul>
          </div>
        </div>
        <div class="dept-contact-box">
          <h6><i class="fas fa-phone-volume"></i> Emergency Cases</h6>
          <p>Please call our emergency line for urgent support at any time.</p>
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
        <article class="dept-content-card surgical-redesign" id="surgical" data-department="surgical">
          <div class="surgical-hero">
            <div class="surgical-hero-copy">
              <span class="surgical-kicker">Zomba Central Hospital</span>
              <h3>Surgical Department</h3>
              <p>Safe, specialist, and patient-centered surgical care delivered by experienced multidisciplinary teams.</p>
            </div>
            <img loading="lazy" src="{{ asset('images/gallery/gallery-04.jpg') }}" alt="Surgical team" class="img-fluid">
          </div>

          <div class="dept-render-box surgical-render-box">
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

          <p>The Surgical Department provides safe, specialized care across multiple units, including General Surgery, Orthopedics, ENT, and Urology. Our team works with modern theatre protocols and post-operative support to improve patient outcomes.</p>
          <div class="dept-subservices">
            <h5>Units Under Surgical Department</h5>
            <ul>
              <li>General Surgery</li>
              <li>Orthopedic Surgery</li>
              <li>ENT Surgery</li>
              <li>Urology</li>
              <li>Anesthesia & Recovery</li>
            </ul>
          </div>
        </article>

        <article class="dept-content-card surgical-redesign" id="maternal-child" data-department="maternal-child">
          <div class="surgical-hero">
            <div class="surgical-hero-copy">
              <span class="surgical-kicker">Zomba Central Hospital</span>
              <h3>Maternal &amp; Child Department</h3>
              <p>Compassionate maternal, newborn, and child care from pregnancy through early childhood follow-up.</p>
            </div>
            <img loading="lazy" src="{{ asset('images/services/mt1.jpg') }}" alt="Maternal and child care team" class="img-fluid">
          </div>
          <div class="dept-render-box"><h5>Select a unit from the sidebar</h5><p>Choose a Maternal &amp; Child sub-department to view focused details here.</p></div>
          <p>This department combines maternal health, neonatal support, and pediatric follow-up care. Services include antenatal clinics, labor and delivery, postnatal care, immunization, and child wellness monitoring.</p>
          <div class="dept-subservices">
            <h5>Units Under Maternal &amp; Child</h5>
            <ul>
              <li>Antenatal Clinic</li>
              <li>Labor Ward</li>
              <li>Postnatal Clinic</li>
              <li>Neonatal Care Unit</li>
              <li>Child Growth & Immunization</li>
            </ul>
          </div>
        </article>

        <article class="dept-content-card surgical-redesign" id="diagnostic" data-department="diagnostic">
          <div class="surgical-hero">
            <div class="surgical-hero-copy">
              <span class="surgical-kicker">Zomba Central Hospital</span>
              <h3>Diagnostic Department</h3>
              <p>Timely and accurate laboratory and imaging services that support safe clinical decision-making.</p>
            </div>
            <img loading="lazy" src="{{ asset('images/services/1doctor-lab-3a.jpg') }}" alt="Diagnostic laboratory services" class="img-fluid">
          </div>
          <div class="dept-render-box"><h5>Select a unit from the sidebar</h5><p>Choose a Diagnostic sub-department to view focused details here.</p></div>
          <p>The Diagnostic Department supports clinical decisions through laboratory, radiology, and imaging services. We focus on timely testing, quality control, and accurate reporting for all patient groups.</p>
          <div class="dept-subservices">
            <h5>Units Under Diagnostic</h5>
            <ul>
              <li>Clinical Laboratory</li>
              <li>Radiology (X-ray & Ultrasound)</li>
              <li>Sample Collection</li>
              <li>Blood Bank</li>
              <li>Quality Assurance</li>
            </ul>
          </div>
        </article>

        <article class="dept-content-card surgical-redesign" id="emergency" data-department="emergency">
          <div class="surgical-hero">
            <div class="surgical-hero-copy">
              <span class="surgical-kicker">Zomba Central Hospital</span>
              <h3>Emergency Department</h3>
              <p>24/7 emergency and ICU response for critical cases requiring fast stabilization and coordinated care.</p>
            </div>
            <img loading="lazy" src="{{ asset('images/services/1sliderslider-bg-1a.jpg') }}" alt="Emergency ICU response support" class="img-fluid">
          </div>
          <div class="dept-render-box"><h5>Select a unit from the sidebar</h5><p>Choose an Emergency sub-department to view focused details here.</p></div>
          <p>Our emergency unit operates 24/7 for trauma, acute illness, and urgent medical stabilization. Patients are triaged quickly and referred to specialist units where required.</p>
          <div class="dept-subservices">
            <h5>Units Under Emergency</h5>
            <ul>
              <li>Triage Unit</li>
              <li>Resuscitation Area</li>
              <li>Observation Beds</li>
              <li>Emergency Minor Theatre</li>
              <li>Referral & Ambulance Desk</li>
            </ul>
          </div>
        </article>

        <article class="dept-content-card surgical-redesign" id="medical" data-department="medical">
          <div class="surgical-hero">
            <div class="surgical-hero-copy">
              <span class="surgical-kicker">Zomba Central Hospital</span>
              <h3>Medical Department</h3>
              <p>Comprehensive inpatient and outpatient medical care with specialist follow-up for chronic and acute illness.</p>
            </div>
            <img loading="lazy" src="{{ asset('images/services/service-one1.jpg') }}" alt="Medical department clinical care" class="img-fluid">
          </div>
          <div class="dept-render-box"><h5>Select a unit from the sidebar</h5><p>Choose a Medical sub-department to view focused details here.</p></div>
          <p>The Medical Department delivers comprehensive inpatient and outpatient care for chronic and acute conditions. Specialist clinics support management of hypertension, diabetes, infectious disease, and internal medicine cases.</p>
          <div class="dept-subservices">
            <h5>Units Under Medical</h5>
            <ul>
              <li>Internal Medicine Ward</li>
              <li>Chronic Disease Clinic</li>
              <li>Infectious Disease Clinic</li>
              <li>Cardiology Follow-up</li>
              <li>Outpatient Consultation</li>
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


@endsection


