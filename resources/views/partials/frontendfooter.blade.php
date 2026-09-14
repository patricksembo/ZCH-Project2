<style>
  .footer-main .footer-top .footer-grid {
    display: flex;
    flex-wrap: wrap;
  }
  .footer-main .footer-top .footer-grid > [class*="col-"] {
    margin-bottom: 30px;
  }
  .footer-main .footer-top .footer-widget-title {
    display: flex;
    align-items: center;
    gap: 14px;
    color: #00a8cc;
    font-size: 28px;
    font-weight: 700;
    line-height: 1.2;
    margin-bottom: 14px;
  }
  .footer-main .footer-top .footer-widget-title i {
    font-size: 28px;
  }
  .footer-main .footer-top .footer-title-rule {
    width: 70px;
    height: 4px;
    background: #00a8cc;
    border-radius: 999px;
    margin-bottom: 36px;
  }
  .footer-main .footer-top .footer-ombudsman-text {
    color: #d0d7e2;
    font-size: 15px;
    line-height: 1.9;
    margin-bottom: 22px;
    max-width: 360px;
  }
  .footer-main .footer-top .footer-contact-list {
    list-style: none;
    padding: 0;
    margin: 0;
  }
  .footer-main .footer-top .footer-contact-list li {
    position: relative;
    padding-left: 34px;
    margin-bottom: 18px;
    color: #d0d7e2;
    line-height: 1.8;
  }
  .footer-main .footer-top .footer-contact-list li i {
    position: absolute;
    left: 0;
    top: 5px;
    color: #00a8cc;
    font-size: 18px;
  }
  .footer-main .footer-top .visitor-card {
    background: transparent;
    border: 0;
    border-radius: 0;
    padding: 0;
    min-height: 100%;
    box-shadow: none;
  }
  .footer-main .footer-top .visitor-card-title {
    display: flex;
    align-items: center;
    gap: 14px;
    color: #00a8cc;
    font-size: 28px;
    font-weight: 700;
    line-height: 1.2;
    margin-bottom: 14px;
    text-transform: none;
    letter-spacing: 0;
    font-family: "Source Sans Pro", sans-serif;
  }
  .footer-main .footer-top .visitor-card-title i {
    font-size: 28px;
  }
  .footer-main .footer-top .visitor-hero {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 10px;
  }
  .footer-main .footer-top .visitor-bars {
    display: flex;
    align-items: flex-end;
    gap: 8px;
    height: 82px;
    margin-left: 8px;
  }
  .footer-main .footer-top .visitor-bars span {
    display: block;
    width: 14px;
    background: #00a8cc;
  }
  .footer-main .footer-top .visitor-bars .bar-1 { height: 28px; }
  .footer-main .footer-top .visitor-bars .bar-2 { height: 44px; }
  .footer-main .footer-top .visitor-bars .bar-3 { height: 62px; }
  .footer-main .footer-top .visitor-bars .bar-4 { height: 80px; }
  .footer-main .footer-top .visitor-bars .bar-5 { height: 38px; }
  .footer-main .footer-top .visitor-word {
    color: #ffffff;
    font-size: 42px;
    line-height: 1;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  .footer-main .footer-top .visitor-stats {
    margin-top: 8px;
  }
  .footer-main .footer-top .visitor-stats .visitor-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 14px;
    color: #d0d7e2;
    font-size: 19px;
    font-weight: 400;
    font-family: "Source Sans Pro", sans-serif;
    line-height: 1.2;
    text-transform: uppercase;
    margin-bottom: 6px;
  }
  .footer-main .footer-top .visitor-stats .visitor-row span:last-child {
    min-width: 92px;
    text-align: right;
    font-size: 22px;
    font-weight: 700;
    color: #ffffff;
  }
  .footer-main .footer-top .visitor-stats .visitor-row:last-child {
    margin-bottom: 0;
  }
  .footer-main .footer-top .visitor-stats .visitor-online {
    font-size: 16px;
  }
  .footer-main .footer-top .visitor-stats .visitor-online span:last-child {
    min-width: 72px;
  }
  .footer-main .footer-top .visitor-note {
    color: #ababab;
    font-size: 13px;
    line-height: 1.6;
    margin-bottom: 0;
  }
  @media (max-width: 991px) {
    .footer-main .footer-top .footer-widget-title {
      font-size: 24px;
    }
    .footer-main .footer-top .visitor-card-title {
      font-size: 24px;
    }
    .footer-main .footer-top .visitor-word {
      font-size: 36px;
    }
  }
  @media (max-width: 767px) {
    .footer-main .footer-top .footer-title-rule {
      margin-bottom: 28px;
    }
  }
</style>
<!--footer-main-->
@php($siteSetting = \App\Models\SiteSetting::current())
<footer class="footer-main">
  <div class="footer-top">
    <div class="container">
      <div class="row footer-grid">
        <div class="col-lg-3 col-md-6">
          <div class="about-widget">
            <div class="footer-logo">
              <figure>
                <a href="{{ route('home') }}">
                  <img loading="lazy" class="img-fluid" src="{{ \App\Models\HomePage::assetUrl($siteSetting->footer_logo) ?? asset('images/logo4.png') }}" alt="medic">
                </a>
              </figure>
            </div>
            <p>{{ $siteSetting->footer_about_text }}</p>
            <ul class="location-link">
              <li class="item">
                <i class="fas fa-map-marker-alt"></i>
                <p>{{ $siteSetting->address }}</p>
              </li>
              <li class="item">
                <i class="far fa-envelope" aria-hidden="true"></i>
                <a href="mailto:{{ $siteSetting->email }}">
                  <p>{{ $siteSetting->email }}</p>
                </a>
              </li>
              <li class="item">
                <i class="fas fa-phone" aria-hidden="true"></i>
                <p>{{ $siteSetting->emergency_phone }}</p>
              </li>
            </ul>
            <ul class="list-inline social-icons">
              @if ($siteSetting->facebook_url)
                <li class="list-inline-item"><a href="{{ $siteSetting->facebook_url }}" aria-label="facebook"><i class="fab fa-facebook-f"></i></a></li>
              @endif
              @if ($siteSetting->twitter_url)
                <li class="list-inline-item"><a href="{{ $siteSetting->twitter_url }}" aria-label="twitter"><i class="fab fa-twitter"></i></a></li>
              @endif
              @if ($siteSetting->instagram_url)
                <li class="list-inline-item"><a href="{{ $siteSetting->instagram_url }}" aria-label="instagram"><i class="fab fa-instagram"></i></a></li>
              @endif
              @if ($siteSetting->github_url)
                <li class="list-inline-item"><a href="{{ $siteSetting->github_url }}" aria-label="github"><i class="fab fa-github"></i></a></li>
              @endif
            </ul>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <h2 class="footer-widget-title"><i class="fas fa-link"></i>Quick Links</h2>
          <div class="footer-title-rule"></div>
          <ul class="menu-link">
            <li>
              <a href="{{ route('home') }}">
                <i class="fa fa-angle-right" aria-hidden="true"></i>Home</a>
            </li>
            <li>
              <a href="{{ route('frontend.news') }}">
                <i class="fa fa-angle-right" aria-hidden="true"></i>News &amp; Ads</a>
            </li>
            <li>
              <a href="{{ route('frontend.about') }}">
                <i class="fa fa-angle-right" aria-hidden="true"></i>Our History</a>
            </li>
            <li>
              <a href="{{ route('frontend.departments') }}">
                <i class="fa fa-angle-right" aria-hidden="true"></i>Departments</a>
            </li>
            <li>
              <a href="{{ route('frontend.vacancies') }}">
                <i class="fa fa-angle-right" aria-hidden="true"></i>Careers</a>
            </li>
            <li>
              <a href="{{ route('frontend.doctors') }}">
                <i class="fa fa-angle-right" aria-hidden="true"></i>Our Doctors</a>
            </li>
          </ul>
        </div>
        <div class="col-lg-3 col-md-6">
          <h2 class="footer-widget-title"><i class="fas fa-headset"></i>Ombudsman</h2>
          <div class="footer-title-rule"></div>
          <p class="footer-ombudsman-text">If not satisfied with the service, contact our ombudsman for help, complaints, or follow-up on service delivery concerns.</p>
          <ul class="footer-contact-list">
            <li>
              <i class="fas fa-phone-volume"></i>
              {{ $siteSetting->ombudsman_phone }}
            </li>
            <li>
              <i class="fas fa-envelope"></i>
              {{ $siteSetting->ombudsman_email }}
            </li>
          </ul>
        </div>
        <br>
        <div class="col-lg-3 col-md-6">
          <div class="visitor-card">
            <div class="visitor-card-title"><i class="fas fa-users"></i>Visitor Counter</div>
            <div class="visitor-hero">
              <div class="visitor-bars" aria-hidden="true">
                <span class="bar-1"></span>
                <span class="bar-2"></span>
                <span class="bar-3"></span>
                <span class="bar-4"></span>
                <span class="bar-5"></span>
              </div>
              <div class="visitor-word">Visitors</div>
            </div>
            <div class="visitor-stats">
              <div class="visitor-row visitor-online">
                <span>Online</span>
                <span id="visitorOnline">001</span>
              </div>
              <div class="visitor-row">
                <span>Today</span>
                <span id="visitorToday">0000</span>
              </div>
              <div class="visitor-row">
                <span>Yesterday</span>
                <span id="visitorYesterday">0000</span>
              </div>
              <div class="visitor-row">
                <span>All Time</span>
                <span id="visitorAllTime">0000</span>
              </div>
            </div>
            <p class="visitor-note mt-3">Counts are stored in this browser and styled to match your reference card.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="container clearfix">
      <div class="copyright-text">
        <p>{{ $siteSetting->copyright_text }}</p>
      </div>
      <ul class="footer-bottom-link">
        <li>
          <a href="{{ route('home') }}">HOME</a>
        </li>
        <li>
          <a href="{{ route('frontend.about') }}">About</a>
        </li>
        <li>
          <a href="{{ route('frontend.contact') }}">CONTACT</a>
        </li>
      </ul>
    </div>
  </div>
</footer>
<!--End footer-main-->

<!-- scroll-to-top -->
<div id="back-to-top" class="back-to-top">
  <i class="fa fa-angle-up"></i>
</div>

</div>
<!--End pagewrapper-->


<!--Scroll to top-->
<div class="scroll-to-top scroll-to-target" data-target=".header-top">
  <span class="icon fa fa-angle-up"></span>
</div>
