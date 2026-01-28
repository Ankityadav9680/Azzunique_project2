@extends('layouts.maina')
@section('content')



<button onclick="openPanel()" class="open-btn">Open Panel</button>

<div class="side-panel" id="sidePanel">
  <span class="close-btn" onclick="closePanel()">✖</span>

  <img src="{{ asset('asset/man1.avif') }}" class="logo">

  <p class="text">
    Are you investing a huge amount and still not getting your dream website?
    Azzunique offers your business a customized website design that is fully
    SEO optimized tailored to improve your conversion rates and maximize your
    revenue so that you achieve your business goals.
  </p>

  <h4>Follow us on</h4>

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

@endsection