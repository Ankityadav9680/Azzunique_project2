<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Header Design</title>

  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <!-- Custom CSS -->
  <link rel="stylesheet" href="{{ asset ('asset/css/style.css')}}">
</head>
<body>

<header class="top-header">
  <div class="header-container">

   <!-- Logo -->
<div class="logo">
  <a href="{{ url('/home') }}">
    <img src="{{ asset('asset/css/azz1.png') }}" alt="logo">
  </a>
</div>

    <!-- Navigation -->
    <nav class="nav-menu">
      <a href="home" class="active">Home</a>
      <a href="about">About</a>
      <a href="services">Services</a>
      <a href="projects">Projects</a>
      <a href="contact">Contact</a>
    </nav>

    <!-- Right Side Info -->
    <div class="header-right">
      <i class="fa-solid fa-phone"></i>
      <div class="call-text">
        <span>Have any questions?</span>
        <strong>Call: +91 7412 066 471</strong>
      </div>
      <i class="fa-solid fa-magnifying-glass search-icon"></i>
    </div>

  </div>
</header>