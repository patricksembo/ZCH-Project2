@extends('layouts.app')
@section('content')

<!-- Page Title -->
<section class="page-title text-center" style="background-image:url(images/background/3a.jpg?v=20260602);">
    <div class="container">
        <div class="title-text">
            <h1>Contact</h1>
            <ul class="title-menu clearfix">
                <li>
                    <a href="{{ route('home') }}">home &nbsp;/</a>
                </li>
                <li>Contact</li>
            </ul>
        </div>
    </div>
</section>
<!--End Page Title-->

<section class="section contact">
  <div class="container">
    <div class="row">
      <div class="col-lg-4 col-md-5">
        <div class="address-block">
          <div class="media">
            <i class="far fa-map"></i>
            <div class="media-body">
              <h3>Location</h3>
              <p>{!! nl2br(e($contactPage->address)) !!}</p>
            </div>
          </div>
          <div class="media">
            <i class="fas fa-phone"></i>
            <div class="media-body">
              <h3>Phone</h3>
              <p>
                {{ $contactPage->phone_1 }}
                @if ($contactPage->phone_2)
                  <br>{{ $contactPage->phone_2 }}
                @endif
              </p>
            </div>
          </div>
          <div class="media">
            <i class="far fa-envelope"></i>
            <div class="media-body">
              <h3>Email</h3>
              <p>
                {{ $contactPage->email_1 }}
                @if ($contactPage->email_2)
                  <br>{{ $contactPage->email_2 }}
                @endif
              </p>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-8 col-md-7">
        <div class="contact-form">
          @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
          @endif
          <form action="{{ route('frontend.contact.submit') }}" method="POST" class="row">
            @csrf
            <div class="col-lg-6">
              <input type="text" name="name" value="{{ old('name') }}" class="form-control main" placeholder="Name" required>
            </div>
            <div class="col-lg-6">
              <input type="email" name="email" value="{{ old('email') }}" class="form-control main" placeholder="Email" required>
            </div>
            <div class="col-lg-12">
              <input type="text" name="phone" value="{{ old('phone') }}" class="form-control main" placeholder="Phone">
            </div>
            <div class="col-lg-12">
              <textarea name="message" rows="10" class="form-control main" placeholder="Your message" required>{{ old('message') }}</textarea>
            </div>
            <div class="col-md-12 text-right">
              <button class="btn btn-style-one" type="submit">Send Message</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
<!--====  End of Contact Form  ====-->

<section class="map">
  <iframe
    src="{{ $contactPage->map_embed_url }}"
    width="1450"
    height="450"
    style="border:0;"
    allowfullscreen=""
    loading="lazy"
    referrerpolicy="no-referrer-when-downgrade"></iframe>
</section>
<!--====  End of Google Map  ====-->

@endsection
