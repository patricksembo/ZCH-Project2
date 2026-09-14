@extends('layouts.app')
@section('content')


<!--Page Title-->
<section class="page-title text-center" style="background-image:url(images/background/3a.jpg?v=20260602);">
  <div class="container">
    <div class="title-text">
      <h1>{{ $organizationPage->structure_heading }}</h1>
      <ul class="title-menu clearfix">
        <li><a href="index.html">home &nbsp;/</a></li>
        <li>Organisational Structure</li>
      </ul>
    </div>
  </div>
</section>

<main class="about-page">

  <!-- Organisational Structure -->
  <section class="about-section about-organisation" id="organisational-structure">
    <div class="container">
      <div class="about-section-heading">
        <h2 class="about-heading">{{ $organizationPage->structure_heading }}</h2>
        @if ($organizationPage->structure_intro)
          <p class="about-values-intro">{{ $organizationPage->structure_intro }}</p>
        @endif
      </div>
      <div class="about-org-chart">
        <img loading="lazy" src="{{ \App\Models\HomePage::assetUrl($organizationPage->structure_image) ?? asset('images/gallery/structure.jpg') }}" alt="{{ $organizationPage->structure_heading }}" class="img-fluid" style="width: 100%; border-radius: 16px; box-shadow: 0 14px 32px rgba(0, 168, 204, 0.15);">
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="about-section about-cta text-center" style="background: linear-gradient(rgba(0, 168, 204, 0.9), rgba(0, 168, 204, 0.9)), url('images/background/appoinment.jpg') fixed center center; background-size: cover; color: #fff; padding: 80px 0;">
    <div class="container">
      <h2 style="color: #fff; font-size: 36px; margin-bottom: 20px;">{{ $organizationPage->cta_title }}</h2>
      <p style="color: #fff; font-size: 18px; max-width: 800px; margin: 0 auto 30px; opacity: 0.9;">{{ $organizationPage->cta_text }}</p>
      <div class="cta-btns">
        @if ($organizationPage->cta_button_1_text)
          <a href="{{ \App\Models\HomePage::resolveUrl($organizationPage->cta_button_1_url) }}" class="btn-style-one" style="background: #fff; color: #00a8cc; border-color: #fff;">{{ $organizationPage->cta_button_1_text }}</a>
        @endif
        @if ($organizationPage->cta_button_2_text)
          <a href="{{ \App\Models\HomePage::resolveUrl($organizationPage->cta_button_2_url) }}" class="btn-style-two" style="background: transparent; color: #fff; border-color: #fff; margin-left: 15px;">{{ $organizationPage->cta_button_2_text }}</a>
        @endif
      </div>
    </div>
  </section>

</main>
@endsection
