@extends('layouts.main')
@section('content')

<!-- HERO / ABOUT BANNER -->
<section class="about-hero">
  <div class="overlay"></div>
  <div class="hero-content" style="left: 124px;
  top: 18px;">
    <h1>Projects</h1>
    <p><a href="#">Home</a> / Pages / Projects</p>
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

<section class="projects">
  <h5>Our Project</h5>
  <h2>Our Recently Completed<br>Projects</h2>

  <div class="project-grid">

    <div class="project-card">
      <span class="corner green"></span>
      <span class="corner blue"></span>
      <img src="{{ asset('asset/css/man1.jpeg') }}" alt="">
      <a href="#" class="text-center">
      <h4 class="text-secondary" style="color: #0be5daff;">Dance Website</h4>
      <p class="m-0 text-white">Dynamic</p>
      </a>
    </div>
    

    <div class="project-card">
      <span class="corner green"></span>
      <span class="corner blue"></span>
      <img src="{{ asset('asset/css/man2.jpg') }}" alt="">
      <a href="#" class="text-center">
      <h4 class="text-secondary" style="color: #0be5daff;">Astology</h4>
      <p class="m-0 text-white">Chat</p>
      </a>
    </div>

    <div class="project-card">
      <span class="corner green"></span>
      <span class="corner blue"></span>
      <img src="{{ asset('asset/css/man3.avif') }}" alt="">
      <a href="#" class="text-center">
      <h4 class="text-secondary" style="color: #0be5daff;">ICA</h4>
      <p class="m-0 text-white">Organization</p>
      </a>
    </div>

    <div class="project-card">
      <span class="corner green"></span>
      <span class="corner blue"></span>
      <img src="{{ asset('asset/css/man7.avif') }}" alt="">
      <a href="#" class="text-center">
      <h4 class="text-secondary"style="color: #0be5daff;">Web Development</h4>
      <p class="m-0 text-white">Web Analysis</p>
      </a>
    </div>

    <div class="project-card">
      <span class="corner green"></span>
      <span class="corner blue"></span>
      <img src="{{ asset('asset/css/man5.jpg') }}" alt="">
      <a href="#" class="text-center">
      <h4 class="text-secondary" style="color: #0be5daff;">Digital Marketing</h4>
      <p class="m-0 text-white">Marketing Analysis</p>
      </a>
    </div>

    <div class="project-card">
      <span class="corner green"></span>
      <span class="corner blue"></span>
      <img src="{{ asset('asset/css/man6.jpg') }}" alt="">
      <a href="#" class="text-center">
      <h4 class="text-secondary" style="color: #0be5daff;">Fintech Software</h4>
      <p class="m-0 text-white">keyword Analysis</p>
      </a>
    </div>

  </div>
</section>




@endsection