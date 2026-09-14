@extends('layouts.app')
@section('content')

<style>
    .article-page .article-hero {
      margin-top: 70px;
      margin-bottom: 40px;
    }
    .article-page .article-cover {
      border-radius: 18px;
      overflow: hidden;
      box-shadow: 0 18px 36px rgba(15, 23, 42, 0.12);
    }
    .article-page .article-cover img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }
    .article-page .article-badge {
      display: inline-block;
      padding: 6px 12px;
      border-radius: 999px;
      background: #eaf4ff;
      color: #0056b3;
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 0.4px;
      text-transform: uppercase;
      margin-bottom: 14px;
    }
    .article-page .article-title {
      color: #1f2f46;
      font-size: 3rem;
      line-height: 1.15;
      font-weight: 400;
      margin-bottom: 16px;
    }
    .article-page .article-meta {
      display: block;
      color: #6b7280;
      margin-bottom: 18px;
      font-size: 15px;
    }
    .article-page .article-content {
      color: #40526b;
      font-size: 17px;
      line-height: 1.95;
    }
    .article-page .article-content p {
      margin-bottom: 18px;
    }
    .article-page .article-back {
      margin-top: 30px;
    }
    .article-page .article-back .btn-style-one {
      background: #0056b3;
      color: #ffffff;
      border-color: #0056b3;
    }
    .article-page .article-back .btn-style-one:hover {
      background: #00a8cc;
      border-color: #00a8cc;
    }
    .recent-post-widget {
      background: #ffffff;
      padding-top: 2px;
    }
    .recent-post-widget .text-title {
      border-bottom: 1px solid #e6ebf2;
      padding-bottom: 10px;
      margin-bottom: 8px;
    }
    .recent-post-widget .text-title h6 {
      color: #111827;
      font-size: 28px;
      font-weight: 600;
      line-height: 1.2;
      margin-bottom: 0;
    }
    .recent-post-widget .text-title::after {
      content: "";
      display: block;
      width: 52px;
      height: 3px;
      background: #1ea7d8;
      margin-top: 10px;
      border-radius: 999px;
    }
    .recent-post-widget .post-item {
      display: flex;
      align-items: flex-start;
      gap: 14px;
      padding: 18px 0;
      border-top: 1px solid #e6ebf2;
    }
    .recent-post-widget .post-item:first-of-type {
      border-top: 0;
      padding-top: 16px;
    }
    .recent-post-widget .thumb {
      width: 100px;
      height: 100px;
      border-radius: 6px;
      object-fit: cover;
      flex-shrink: 0;
      box-shadow: 0 8px 18px rgba(31, 47, 70, 0.10);
    }
    .recent-post-widget .post-date {
      display: block;
      color: #7f8ea6;
      font-size: 14px;
      line-height: 1.3;
      margin-bottom: 8px;
    }
    .recent-post-widget .post-title {
      color: #1f2f46;
      font-size: 19px;
      line-height: 1.4;
      font-weight: 600;
      text-decoration: none;
      display: inline-block;
    }
    .recent-post-widget .post-title:hover {
      color: #0da8d6;
      text-decoration: none;
    }
    @media (max-width: 1199px) {
      .recent-post-widget .thumb {
        width: 88px;
        height: 88px;
      }
      .recent-post-widget .post-title {
        font-size: 17px;
      }
    }
    @media (max-width: 575px) {
      .recent-post-widget .thumb {
        width: 78px;
        height: 78px;
      }
      .recent-post-widget .post-item {
        gap: 12px;
      }
      .recent-post-widget .text-title h6 {
        font-size: 24px;
      }
    }
    @media (max-width: 991px) {
      .article-page .article-title {
        font-size: 2.2rem;
      }
      .article-page .article-hero {
        margin-top: 50px;
      }
    }
  </style>
  <section class="page-title text-center" style="background-image:url(images/background/3a.jpg?v=20260602);">
      <div class="container">
        <div class="title-text">
          <h1>{{ $newsPost->title }}</h1>
          <ul class="title-menu clearfix">
            <li><a href="{{ route('home') }}">home &nbsp;/</a></li>
            <li><a href="{{ route('frontend.news') }}">latest news &nbsp;/</a></li>
            <li>article</li>
          </ul>
        </div>
      </div>
    </section>

    <section class="article-hero section">
      <div class="container">
        <div class="row">
          <div class="col-lg-8">
            <div class="article-cover mb-4">
              <img loading="lazy" src="{{ \App\Models\HomePage::assetUrl($newsPost->featured_image) ?? asset('images/news/news1.jpg') }}" alt="{{ $newsPost->title }}">
            </div>
            @if ($newsPost->is_featured)
              <span class="article-badge">Featured News</span>
            @endif
            <h3 class="article-title">{{ $newsPost->title }}</h3>
            @if ($newsPost->byline || $newsPost->published_at)
              <span class="article-meta">{{ $newsPost->byline }}{{ $newsPost->byline && $newsPost->published_at ? ' | ' : '' }}{{ $newsPost->published_at?->format('F j, Y') }}</span>
            @endif

            <div class="article-content">
              {!! nl2br(e($newsPost->body ?? $newsPost->excerpt)) !!}
            </div>

            <div class="article-back">
              <a href="{{ route('frontend.news') }}" class="btn-style-one">Back to News</a>
            </div>
          </div>

          <div class="col-lg-4">
            <div class="right-side">
              <div class="recent-post-widget">
                <div class="text-title">
                  <h6>Recent Post</h6>
                </div>
                @foreach ($recentPosts as $post)
                  <div class="post-item">
                    <img loading="lazy" class="thumb" src="{{ \App\Models\HomePage::assetUrl($post->featured_image) ?? asset('images/news/news1.jpg') }}" alt="recent post thumbnail">
                    <div>
                      <span class="post-date">{{ $post->published_at?->format('M j, Y') }}</span>
                      <a class="post-title" href="{{ route('frontend.news.show', $post) }}">{{ \Illuminate\Support\Str::limit($post->title, 40) }}</a>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

  @endsection
