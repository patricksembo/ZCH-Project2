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
            <h2 class="about-heading">{{ $aboutPage->history_heading }}</h2>
            @if ($aboutPage->history_tagline)
              <p class="about-tagline">{{ $aboutPage->history_tagline }}</p>
            @endif
            @if ($aboutPage->history_paragraph_1)
              <p>{{ $aboutPage->history_paragraph_1 }}</p>
            @endif
            @if ($aboutPage->history_paragraph_2)
              <p>{{ $aboutPage->history_paragraph_2 }}</p>
            @endif
            @if ($aboutPage->history_highlight_title || $aboutPage->history_highlight_text)
              <div class="about-highlight">
                <i class="fas fa-shield-alt"></i>
                <div>
                  <strong>{{ $aboutPage->history_highlight_title }}</strong>
                  <span>{{ $aboutPage->history_highlight_text }}</span>
                </div>
              </div>
            @endif
          </div>
        </div>
        <div class="col-lg-6">
          <figure class="about-figure">
            <img loading="lazy" class="img-fluid" src="{{ \App\Models\HomePage::assetUrl($aboutPage->history_image) ?? asset('images/about/1a.jpg') }}" alt="Zomba Central Hospital building">
            @if ($aboutPage->history_image_caption)
              <figcaption>{{ $aboutPage->history_image_caption }}</figcaption>
            @endif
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
        @foreach ($aboutPage->compass_cards ?? [] as $card)
          <div class="about-compass-card">
            @if (! empty($card['icon']))
              <i class="{{ $card['icon'] }}"></i>
            @endif
            <h3>{{ $card['title'] }}</h3>
            <p>{{ $card['text'] }}</p>
          </div>
        @endforeach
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
        @foreach ($aboutPage->core_values ?? [] as $value)
          <span class="about-value-tag">
            @if (! empty($value['icon']))
              <i class="{{ $value['icon'] }}"></i>
            @endif
            {{ $value['label'] }}
          </span>
        @endforeach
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
              <img loading="lazy" class="img-fluid about-training-image" src="{{ \App\Models\HomePage::assetUrl($aboutPage->training_image) ?? asset('images/services/nu.jpg') }}" alt="{{ $aboutPage->training_image_caption }}">
              @if ($aboutPage->training_image_caption)
                <figcaption>{{ $aboutPage->training_image_caption }}</figcaption>
              @endif
            </figure>
          </div>
          <div class="col-lg-7">
            <div class="about-section-content">
              <h2 class="about-heading"><i class="fas fa-school"></i> {{ $aboutPage->training_heading }}</h2>
              @if ($aboutPage->training_paragraph_1)
                <p>{{ $aboutPage->training_paragraph_1 }}</p>
              @endif
              @if ($aboutPage->training_paragraph_2)
                <p>{{ $aboutPage->training_paragraph_2 }}</p>
              @endif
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
        @foreach ($aboutPage->milestones ?? [] as $milestone)
          <article class="about-milestone-card">
            <div class="about-milestone-year">{{ $milestone['year'] }}</div>
            <div class="about-milestone-body">
              @if (! empty($milestone['icon']))
                <i class="{{ $milestone['icon'] }}"></i>
              @endif
              <div>
                <h3>{{ $milestone['title'] }}</h3>
                <p>{{ $milestone['text'] }}</p>
              </div>
            </div>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="about-section about-cta text-center" style="background: linear-gradient(rgba(0, 168, 204, 0.9), rgba(0, 168, 204, 0.9)), url('images/background/appoinment.jpg') fixed center center; background-size: cover; color: #fff; padding: 80px 0;">
    <div class="container">
      <h2 style="color: #fff; font-size: 36px; margin-bottom: 20px;">{{ $aboutPage->bottom_cta_title }}</h2>
      <p style="color: #fff; font-size: 18px; max-width: 800px; margin: 0 auto 30px; opacity: 0.9;">{{ $aboutPage->bottom_cta_text }}</p>
      <div class="cta-btns">
        @if ($aboutPage->bottom_cta_button_1_text)
          <a href="{{ \App\Models\HomePage::resolveUrl($aboutPage->bottom_cta_button_1_url) }}" class="btn-style-one" style="background: #fff; color: #00a8cc; border-color: #fff;">{{ $aboutPage->bottom_cta_button_1_text }}</a>
        @endif
        @if ($aboutPage->bottom_cta_button_2_text)
          <a href="{{ \App\Models\HomePage::resolveUrl($aboutPage->bottom_cta_button_2_url) }}" class="btn-style-two" style="background: transparent; color: #fff; border-color: #fff; margin-left: 15px;">{{ $aboutPage->bottom_cta_button_2_text }}</a>
        @endif
      </div>
    </div>
  </section>

</main>


@endsection


