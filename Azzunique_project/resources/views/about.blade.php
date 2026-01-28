@extends('layouts.main')
@section('content')

<!-- HERO / ABOUT BANNER -->
<section class="about-hero">
  <div class="overlay"></div>
  <div class="hero-content" style="left: 124px;
  top: 18px;">
    <h1>About Us</h1>
    <p><a href="#">Home</a> / Pages / About</p>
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


<section class="about-section">
  <div class="containers">

    <!-- LEFT IMAGE -->
    <div class="about-img">
      <img src="{{ asset('asset/css/loop1.webp') }}" alt="About Image">
    </div>

    <!-- RIGHT CONTENT -->
    <div class="about-content">
      <h6>About Us</h6>
      <h2>About Azzunique: Transforming Ideas Into Reality</h2>

      <p>
        Azzunique Software Pvt. Ltd. is a leading IT solutions provider, dedicated
        to empowering businesses and communities with cutting-edge technology
        and exceptional digital services.
      </p>

      <p>
        Our vision is to become a catalyst for change, bridging the digital divide
        and driving financial inclusion across the nation.
      </p>

      <a href="#" class="btn">More Details</a>
    </div>

  </div>
</section>


@endsection