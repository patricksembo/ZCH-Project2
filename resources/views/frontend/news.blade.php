@extends('layouts.app')
@section('content')

<!--Page Title-->
<section class="page-title text-center" style="background-image:url(images/background/3a.jpg?v=20260602);">
    <div class="container">
        <div class="title-text">
            <h1>Latest News</h1>
            <ul class="title-menu clearfix">
                <li>
                    <a href="index.html">home &nbsp;/</a>
                </li>
                <li>Latest News</li>
            </ul>
        </div>
    </div>
</section>
<!--End Page Title-->

<style>
  .recent-post-widget .post-item {
    display: flex;
    gap: 12px;
    padding: 12px 0;
    border-top: 1px solid #e9edf3;
  }
  .recent-post-widget .post-item:first-of-type {
    border-top: 0;
  }
  .recent-post-widget .thumb {
    width: 74px;
    height: 74px;
    object-fit: cover;
    border-radius: 4px;
    flex-shrink: 0;
  }
  .recent-post-widget .post-date {
    display: block;
    font-size: 13px;
    color: #7b8794;
    margin-bottom: 2px;
  }
  .recent-post-widget .post-title {
    color: #1f2f46;
    font-size: 17px;
    line-height: 1.35;
    font-weight: 700;
    text-decoration: none;
  }
  .recent-post-widget .post-title:hover {
    color: #0da8d6;
    text-decoration: none;
  }
  .featured-news-banner {
    background: linear-gradient(135deg, rgba(0, 86, 179, 0.95), rgba(0, 198, 255, 0.9));
    border-radius: 18px;
    overflow: hidden;
    margin-bottom: 38px;
    box-shadow: 0 18px 40px rgba(0, 86, 179, 0.18);
  }
  .featured-news-banner .featured-image {
    height: 100%;
    min-height: 320px;
  }
  .featured-news-banner .featured-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }
  .featured-news-banner .featured-content {
    padding: 34px 34px 30px;
    color: #ffffff;
  }
  .featured-news-banner .featured-tag {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.18);
    color: #ffffff;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.4px;
    text-transform: uppercase;
    margin-bottom: 14px;
  }
  .featured-news-banner h3 {
    color: #ffffff;
    font-size: 30px;
    line-height: 1.2;
    font-weight: 800;
    margin-bottom: 14px;
  }
  .featured-news-banner p {
    color: rgba(255, 255, 255, 0.92);
    line-height: 1.8;
    margin-bottom: 18px;
  }
  .featured-news-banner .meta {
    display: block;
    color: rgba(255, 255, 255, 0.8);
    margin-bottom: 16px;
    font-size: 14px;
  }
  .featured-news-banner .btn-style-one {
    background: #ffffff;
    color: #0056b3;
    border-color: #ffffff;
  }
  .featured-news-banner .btn-style-one:hover {
    background: transparent;
    color: #ffffff;
  }
  @media (max-width: 991px) {
    .featured-news-banner .featured-content {
      padding: 26px 22px 24px;
    }
    .featured-news-banner h3 {
      font-size: 24px;
    }
  }
</style>

<!-- Contact Section -->
<section class="blog-section style-four section">
  <div class="container">
    
    <div class="row">
      <div class="col-lg-9">
        <div class="left-side">

          @foreach ($newsPosts as $post)
            <div class="item-holder">
              <div class="image-box">
                <figure>
                  <a href="{{ route('frontend.news.show', $post) }}"><img loading="lazy" class="img-fluid" src="{{ \App\Models\HomePage::assetUrl($post->featured_image) ?? asset('images/news/news1.jpg') }}" alt="{{ $post->title }}"></a>
                </figure>
              </div>
              <div class="content-text">
                <a href="{{ route('frontend.news.show', $post) }}">
                  <h4>{{ $post->title }}</h4>
                </a>
                @if ($post->byline)
                  <span>{{ $post->byline }}</span>
                @endif
                <p>{{ $post->excerpt }}</p>
                <div class="link-btn">
                  <a href="{{ route('frontend.news.show', $post) }}" class="btn-style-one">read more</a>
                </div>
              </div>
            </div>
          @endforeach

          <div class="styled-pagination">
            <ul>
              <li><a class="prev" href="news.html"><span class="fas fa-angle-left" aria-hidden="true"></span></a></li>
              <li><a href="news.html" class="active">1</a></li>
              <li><a href="news.html">2</a></li>
              <li><a href="news.html">3</a></li>
              <li><a class="next" href="news.html"><span class="fas fa-angle-right" aria-hidden="true"></span></a></li>
            </ul>
          </div>
        </div>
      </div>

      <div class="col-lg-3">
        <div class="right-side">
          <div class="recent-post-widget">
            <div class="text-title">
              <h6>Recent Post</h6>
            </div>
            @foreach ($recentPosts as $post)
              <div class="post-item">
                <img loading="lazy" class="thumb" src="{{ \App\Models\HomePage::assetUrl($post->featured_image) ?? asset('images/news/news1.jpg') }}" alt="recent post thumbnail">
                <div>
                  <span class="post-date">{{ $post->published_at?->format('M j, Y') ?? 'Featured Story' }}</span>
                  <a class="post-title" href="{{ route('frontend.news.show', $post) }}">{{ \Illuminate\Support\Str::limit($post->title, 40) }}</a>
                </div>
              </div>
            @endforeach
          </div>
          <div class="text-title">
            <h6>Search</h6>
          </div>
          <div class="search-box">
            <form method="post" action="index.html">
              <div class="input-group">
                <input class="form-control" type="search" name="search" placeholder="Enter to Search" required="" autocomplete="off">
              </div>
            </form>
          </div>
          <div class="categorise-menu">
            <div class="text-title">
              <h6>Categories</h6>
            </div>
            <ul class="categorise-list">
              <li><a href="news.html">Alumni <span>(20)</span></a></li>
              <li><a href="news.html">Psycology <span>(4)</span></a></li>
              <li><a href="news.html">Sonogram <span>(2)</span></a></li>
              <li><a href="news.html">x-ray <span>(9)</span></a></li>
              <li><a href="news.html">Dental <span>(2)</span></a></li>
            </ul>
          </div>
          <div class="tag-list">
            <div class="text-title">
              <h6>Tags</h6>
            </div>
            <a href="news.html">Dental</a>
            <a href="news.html">Root</a>
            <a href="news.html">Clean</a>
            <a href="news.html">Rehabilitation</a>
            <a href="news.html">Surgery</a>
            <a href="news.html">Doctor</a>
            <a href="news.html">Pediatric</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- End Contact Section -->
@endsection
