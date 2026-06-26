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

          <div class="item-holder">
            <div class="image-box">
              <figure>
                <a href="single-news.html"><img loading="lazy" class="img-fluid" src="images/news/news2.jpg" alt="Standard Bank HDU handover"></a>
              </figure>
            </div>
            <div class="content-text">
              <a href="single-news.html">
                <h4>Doctors seeks refurbishes maternity HDU at Zomba Central Hospital</h4>
              </a>
              <span>Featured article / Zomba Central Hospital</span>
              <p>Standard Bank plc has today handed over a refurbished maternity wing high dependency unit (HDU) at Zomba Central Hospital. The bank has spent K210 million in renovating the HDU into a six-bed unit with equipment for monitoring mothers and babies.</p>
              <div class="link-btn">
                <a href="single-news.html" class="btn-style-one">read more</a>
              </div>
            </div>
          </div>

          <div class="item-holder">
            <div class="image-box">
              <figure>
                <a href="single-news.html"><img loading="lazy" class="img-fluid" src="images/news/news1.jpg" alt="Standard Bank HDU handover"></a>
              </figure>
            </div>
            <div class="content-text">
              <a href="single-news.html">
                <h4>Standard Bank refurbishes maternity HDU at Zomba Central Hospital</h4>
              </a>
              <span>Featured article / Zomba Central Hospital</span>
              <p>Standard Bank plc has today handed over a refurbished maternity wing high dependency unit (HDU) at Zomba Central Hospital. The bank has spent K210 million in renovating the HDU into a six-bed unit with equipment for monitoring mothers and babies.</p>
              <div class="link-btn">
                <a href="single-news.html" class="btn-style-one">read more</a>
              </div>
            </div>
          </div>



          <div class="item-holder">
            <div class="image-box">
              <figure>
                <a href="single-news.html"><img loading="lazy" class="img-fluid" src="images/blog/5a.jpg" alt=""></a>
              </figure>
            </div>
            <div class="content-text">
              <a href="single-news.html">
                <h4>To support patients recovery and improve their experiences of care.</h4>
              </a>
              <span>By James Anderson / 08 January 2020</span>
              <p>Quisque velit nisi, pretium ut lacinia in, elementum id enim. Donec sollicitudin molestie malesuada.
                Nulla porttitor accumsan
                tincidunt. Quisque velit nisi, pretium ut lacinia in, elementum id enim.</p>
              <div class="link-btn">
                <a href="single-news.html" class="btn-style-one">read more</a>
              </div>
            </div>
          </div>

          <div class="item-holder">
            <div class="image-box">
              <figure>
                <a href="single-news.html"><img loading="lazy" class="img-fluid" src="images/blog/6a.jpg" alt=""></a>
              </figure>
            </div>
            <div class="content-text">
              <a href="single-news.html">
                <h4>A lesson in Surgery Preparedness - From Hurricane Season</h4>
              </a>
              <span>By Garry Moe / 12 January 2020</span>
              <p>Sed porttitor lectus nibh. Praesent sapien massa, convallis a pellentesque nec, egestas non nisi.
                Quisque velit nisi, pretium
                ut lacinia in, elementum id enim. Praesent sapien massa, convallis a pellentesque nec, egestas non nisi.
              </p>
              <div class="link-btn">
                <a href="single-news.html" class="btn-style-one">read more</a>
              </div>
            </div>
          </div>

          <div class="item-holder">
            <div class="image-box">
              <figure>
                <a href="single-news.html"><img loading="lazy" class="img-fluid" src="images/blog/7a.jpg" alt=""></a>
              </figure>
            </div>
            <div class="content-text">
              <a href="single-news.html">
                <h4>A lesson in Surgery Preparedness - From Hurricane Season</h4>
              </a>
              <span>By Garry Moe / 12 January 2020</span>
              <p>Sed porttitor lectus nibh. Praesent sapien massa, convallis a pellentesque nec, egestas non nisi.
                Quisque velit nisi, pretium
                ut lacinia in, elementum id enim. Praesent sapien massa, convallis a pellentesque nec, egestas non nisi.
              </p>
              <div class="link-btn">
                <a href="single-news.html" class="btn-style-one">read more</a>
              </div>
            </div>
          </div>

          <div class="item-holder">
            <div class="image-box">
              <figure>
                <a href="single-news.html"><img loading="lazy" class="img-fluid" src="images/blog/8a.jpg" alt=""></a>
              </figure>
            </div>
            <div class="content-text">
              <a href="single-news.html">
                <h4>To support patients recovery and improve their experiences of care.</h4>
              </a>
              <span>By Luis Morris / 25 January 2020</span>
              <p>Proin eget tortor risus. Vivamus magna justo, lacinia eget consectetur sed, convallis at tellus.
                Praesent sapien massa, convallis
                a pellentesque nec, egestas non nisi. Vivamus suscipit tortor eget felis porttitor volutpat.</p>
              <div class="link-btn">
                <a href="single-news.html" class="btn-style-one">read more</a>
              </div>
            </div>
          </div>

          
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
            <div class="post-item">
              <img loading="lazy" class="thumb" src="images/news/news1.jpg" alt="recent post thumbnail">
              <div>
                <span class="post-date">Featured Story</span>
                <a class="post-title" href="single-news.html">Standard Bank refurbishes maternity HDU...</a>
              </div>
            </div>
            <div class="post-item">
              <img loading="lazy" class="thumb" src="images/blog/6a.jpg" alt="recent post thumbnail">
              <div>
                <span class="post-date">May 25, 2026</span>
                <a class="post-title" href="single-news.html">Wondering if interior design is dying...</a>
              </div>
            </div>
            <div class="post-item">
              <img loading="lazy" class="thumb" src="images/blog/7a.jpg" alt="recent post thumbnail">
              <div>
                <span class="post-date">May 20, 2019</span>
                <a class="post-title" href="single-news.html">Low cost interior designing ideas for...</a>
              </div>
            </div>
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
