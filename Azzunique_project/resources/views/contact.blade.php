@extends('layouts.main')
@section('content')

<!-- HERO / ABOUT BANNER -->
<section class="about-hero">
  <div class="overlay"></div>
  <div class="hero-content" style="left: 124px;
  top: 18px;">
    <h1>Contact Us</h1>
    <p><a href="#">Home</a> / Pages / Contact</p>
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

<section class="contact">
  <h5>Get In Touch</h5>
  <h2 style="color: #000000ff;">Contact for any query</h2>

  <!-- INFO BOXES -->
  <div class="info-row">

    <div class="info-box">
      <div class="icon"><i class="fa fa-location-dot"></i></div>
      <div>
        <h4>Address</h4>
        <p>78, Tech Bhawan, Jaipur</p>
      </div>
    </div>

    <div class="info-box">
      <div class="icon"><i class="fa fa-phone"></i></div>
      <div>
        <h4>Call Us</h4>
        <p>+91 7412 066 471</p>
      </div>
    </div>

    <div class="info-box">
      <div class="icon"><i class="fa fa-envelope"></i></div>
      <div>
        <h4>Email Us</h4>
        <p>info@azzunique.com</p>
      </div>
    </div>

  </div>

  <!-- MAIN CONTENT -->
  <div class="contact-wrapper">

    <!-- MAP -->
    <div class="map-box">
      <iframe
        src="https://www.google.com/maps?q=Jaipur&output=embed"
        allowfullscreen=""
        loading="lazy">
      </iframe>
    </div>

    <!-- FORM -->
    <div class="form-box">
      <form>
        <input type="text" placeholder="Your Name">
        <input type="email" placeholder="Your Email">
        <input type="text" placeholder="Project">
        <textarea placeholder="Message"></textarea>
        <button type="submit">Send Message</button>
      </form>
    </div>

  </div>
</section>




@endsection