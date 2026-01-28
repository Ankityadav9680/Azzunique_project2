<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Azzunique website</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="js.js">
  </head>
  <body>
  <nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">
    <img src="{{ asset('asset/azz1.png') }}" alt="Azzunique" height="60">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll" aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarScroll" >
      <ul class="navbar-nav me-auto my-2 my-lg-0 navbar-nav-scroll" style="--bs-scroll-height: 100px; ">
        <li class="nav-item mx-3" style="position: relative;
    left: 271px;">
          <a class="nav-link active" aria-current="page" href="#Home">Home</a>
        </li>
        <li class="nav-item mx-3" style="position: relative;
    left: 271px;">
          <a class="nav-link active" aria-current="page" href="#About">About</a>
        </li>
        <li class="nav-item mx-3" style="position: relative;
    left: 271px;">
          <a class="nav-link active" aria-current="page" href="#Service">Service</a>
        </li>
        <li class="nav-item mx-3" style="position: relative;
    left: 271px;">
          <a class="nav-link active" aria-current="page" href="#Portfolio">Portfolio</a>
        </li>
        <li class="nav-item mx-3" style="position: relative;
    left: 271px;">
          <a class="nav-link active" aria-current="page" href="#peicing">peicing</a>
        </li>
        <li class="nav-item mx-3" style="position: relative;
    left: 271px;">
          <a class="nav-link active" aria-current="page" href="#Blog">Blog</a>
        </li>
      </ul>
    <!-- <a href="{{ url('demo') }}" class="grid-btn" style="position: relative; right: 100px;"> -->
  <!-- <span></span><span></span><span></span>
  <span></span><span></span><span></span>
  <span></span><span></span><span></span> -->
  <button onclick="openPanel()" class="grid-btn" style="position: relative; right: 100px; background: none; border: raddis;">
  <span></span><span></span><span></span>
  <span></span><span></span><span></span>
  <span></span><span></span><span></span>
</button>


<div class="side-panel" id="sidePanel">
  <span class="close-btn" onclick="closePanel()">✖</span>

  <img src="{{ asset('asset/azz1.png') }}" class="logo" style="margin-left: 69px;">

  <p class="text" style="color: #0a2540;">
    Are you investing a huge amount and still not getting your dream website?
    Azzunique offers your business a customized website design that is fully
    SEO optimized tailored to improve your conversion rates and maximize your
    revenue so that you achieve your business goals.
  </p>

  <h5>Follow us on</h5>

  <div class="social">
    <i class="fab fa-facebook-f"></i>
    <i class="fab fa-twitter"></i>
    <i class="fab fa-linkedin-in"></i>
    <i class="fab fa-pinterest-p"></i>
  </div>

  <div class="copyright">
    © Copyright By Azzunique Software Private Limited
  </div>
</div>

<script>
function openPanel(){
  document.getElementById("sidePanel").classList.add("active");
}
function closePanel(){
  document.getElementById("sidePanel").classList.remove("active");
}
</script>
</a>



<button type="button"
        class="btn btn-primary"
        onclick="window.location='{{ url('login') }}'">
    Login
</button>

    </div>
  </div>
</nav>