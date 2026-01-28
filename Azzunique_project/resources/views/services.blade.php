@extends('layouts.main')
@section('content')

<!-- HERO / ABOUT BANNER -->
<section class="about-hero">
  <div class="overlay"></div>
  <div class="hero-content" style="left: 124px;
  top: 18px;">
    <h1>Services</h1>
    <p><a href="#">Home</a> / Pages / Services</p>
  </div>
</section>

<!-- STATS SECTION -->
<section class="stats-section">
  <div class="stats-container">

    <div class="stat-box">
      <h2>99%</h2>
      <p>Customer Satisfaction Rate</p>
    </div>

    <div class="stat-box">
      <h2>25+</h2>
      <p>Successful Business Projects</p>
    </div>

    <div class="stat-box">
      <h2>120+</h2>
      <p>Happy Clients Worldwide</p>
    </div>

    <div class="stat-box">
      <h2>5★</h2>
      <p>Average Client Rating</p>
    </div>

  </div>
</section>

<section class="services">
  <h5 class="small-title">Our Services</h5>
  <h2 class="main-title">Services Built Specifically For<br>Your Business</h2>

  <div class="service-grid">

    <!-- Card 1 -->
    <div class="service-card active">
      <i class="fa-solid fa-code"></i>
      <h3>Web Design</h3>
      <p>
        Create visually stunning and user-friendly websites tailored to your brand identity and business goals.
      </p>
      <a href="#">Read More</a>
    </div>

    <!-- Card 2 -->
    <div class="service-card">
      <i class="fa-solid fa-file-code"></i>
      <h3>Web Development</h3>
      <p>
        Build robust, scalable, and high-performance websites using the latest technologies and frameworks.
      </p>
      <a href="#">Read More</a>
    </div>

    <!-- Card 3 -->
    <div class="service-card">
      <i class="fa-solid fa-mobile-screen"></i>
      <h3>Android & iOS Development</h3>
      <p>
        Craft seamless mobile experiences for Android and iOS with cutting-edge technology.
      </p>
      <a href="#">Read More</a>
    </div>

    <!-- Card 4 -->
    <div class="service-card">
      <i class="fa-solid fa-user-secret"></i>
      <h3>Web Security</h3>
      <p>
        Protect your online presence with advanced security solutions to safeguard data and prevent cyber threats.
      </p>
      <a href="#">Read More</a>
    </div>

    <!-- Card 5 -->
    <div class="service-card">
      <i class="fa-solid fa-envelope-open-text"></i>
      <h3>Digital Marketing</h3>
      <p>
        Boost your online visibility with strategic campaigns, SEO, and social media management.
      </p>
      <a href="#">Read More</a>
    </div>

    <!-- Card 6 -->
    <div class="service-card">
      <i class="fa-solid fa-laptop-code"></i>
      <h3>Programming</h3>
      <p>
        Develop customized software solutions and applications to address unique business challenges.
      </p>
      <a href="#">Read More</a>
    </div>

  </div>
</section>




@endsection