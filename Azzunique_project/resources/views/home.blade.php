@extends('layouts.main')
@section('content')
   <!-- Slider -->
<div class="carousel">
  <div class="carousel-inner">
    <!-- Slide 1 -->
    <div class="carousel-item" style="background-image:url('{{ asset('asset/css/logo1.jpg') }}')">
      <div class="overlay"></div>
      <div class="hero-content">
        <span class="small-title">Best IT Solutions</span>
        <h1>An Innovative IT Solutions Agency</h1>
        <p>Empowering businesses with cutting-edge technology, seamless digital solutions, and unmatched support for growth and success.</p>
        <div class="btn-group">
          <a href="#" class="btn-primary">Read More</a>
          <a href="#" class="btn-info">Contact Us</a>
        </div>
      </div>
    </div>

    <!-- Slide 2 -->
      <div class="carousel-item" style="background-image:url('{{ asset('asset/css/king3.jpg') }}')">
      <div class="overlay"></div>
      <div class="hero-content">
        <span class="small-title">Best IT Solutions</span>
        <h1>Quality Digital Services<br>You Really Need!</h1>
        <p>Delivering tailored digital solutions to meet your business goals.</p>
        <div class="btn-group">
          <a href="#" class="btn-primary">Read More</a>
          <a href="#" class="btn-info">Contact Us</a>
        </div>
      </div>
    </div>

    <!-- Slide 3 -->
      <div class="carousel-item" style="background-image:url('{{ asset('asset/css/king4.jpeg') }}')">
      <div class="overlay"></div>
      <div class="hero-content">
        <span class="small-title">Best IT Solutions</span>
        <h1>Quality Digital Services<br>You Really Need!</h1>
        <p>Delivering tailored digital solutions to meet your business goals.</p>
        <div class="btn-group">
          <a href="#" class="btn-primary">Read More</a>
          <a href="#" class="btn-info">Contact Us</a>
        </div>
      </div>
    </div>

  <!-- Arrows -->
  <div class="carousel-control-prev">&#10094;</div>
  <div class="carousel-control-next">&#10095;</div>

  <!-- Indicators -->
  <div class="carousel-indicators">
    <button class="active"></button>
    <button></button>
  </div>
</div>
<section class="stats-section">
  <div class="stats-container">

    <div class="stat-box">
      <h2>99</h2>
      <p>Success in getting<br>happy customer</p>
    </div>

    <div class="stat-box">
      <h2>25</h2>
      <p>Thousands of<br>successful business</p>
    </div>

    <div class="stat-box">
      <h2>120</h2>
      <p>Total clients who<br>love HighTech</p>
    </div>

    <div class="stat-box">
      <h2>5</h2>
      <p>Stars reviews given<br>by satisfied clients</p>
    </div>

  </div>
</section>

<section class="about-section">
  <div class="about-container">

    <!-- LEFT IMAGES -->
    <div class="about-images">
      <img src="{{ asset('asset/css/save4.jpeg') }}" class="img-main">
      <img src="{{ asset('asset/css/save6.jpeg') }}" class="img-overlay">
    </div>

    <!-- RIGHT CONTENT -->
    <div class="about-content">
      <span class="sub-title">About Us</span>
      <h2>About Azzunique: Transforming Ideas<br>Into Reality</h2>

      <p>
        Azzunique Software Pvt. Ltd. is a leading IT solutions provider, dedicated to empowering businesses and communities with cutting-edge technology and exceptional digital services. Since our inception, we have focused on delivering tailored solutions in web design, SEO, API development, bulk SMS, and digital financial services. By combining innovation and expertise, we strive to meet the dynamic needs of our clients and partners.
      </p>

      <p>
        Our vision is to become a catalyst for change, bridging the digital divide and driving financial inclusion across the nation. With a team of passionate professionals and a customer-centric approach, Azzunique is not just a solutions provider but a trusted partner in growth and innovation. Together, we aim to shape a future where technology serves as a force for good, uplifting lives and businesses alike.
      </p>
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

<section class="blog">
  <div class="container">
    <h5>Our Blog</h5>
    <h2>Latest Blog & News</h2>

    <div class="blog-grid">

      <!-- CARD 1 -->
      <div class="blog-card">
        <div class="blog-img">
          <span class="tag">Web Design</span>
          <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f" alt="">
          <div class="overlay">
            <a href="#" class="btn">Read More</a>
            <div class="social">
              <i class="fab fa-facebook-f"></i>
              <i class="fab fa-instagram"></i>
              <i class="fab fa-linkedin-in"></i>
            </div>
          </div>
        </div>

        <div class="blog-content">
          <h4>By Azzunique team</h4>
          <span class="date">24 March 2024</span>
          <p>
            We design to empower your vision. At Azzunique Software, we specialize in creating impactful designs that elevate your brand and drive meaningful connections with your audience.
          </p>
        </div>

        <div class="blog-footer">
          <span><i class="fa fa-share"></i> 5324 Share</span>
          <span><i class="fa fa-comment"></i> 5 Comments</span>
        </div>
      </div>

      <!-- CARD 2 -->
      <div class="blog-card">
        <div class="blog-img">
          <span class="tag">Development</span>
          <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d" alt="">
          <div class="overlay">
            <a href="#" class="btn">Read More</a>
            <a href="#" class="btn outline">Share →</a>
          </div>
        </div>

        <div class="blog-content">
          <h4>By Azzunique team</h4>
          <span class="date">12 January 2025</span>
          <p>
            Innovative solutions for your business. Azzunique Software provides robust, custom-built software that adapts to your evolving needs, ensuring seamless operations and unmatched growth
          </p>
        </div>

        <div class="blog-footer">
          <span><i class="fa fa-share"></i> 5324 Share</span>
          <span><i class="fa fa-comment"></i> 5 Comments</span>
        </div>
      </div>

      <!-- CARD 3 -->
      <div class="blog-card">
        <div class="blog-img">
          <span class="tag">Mobile App</span>
          <img src="https://images.unsplash.com/photo-1529333166437-7750a6dd5a70" alt="">
          <div class="overlay">
            <a href="#" class="btn">Read More</a>
            <a href="#" class="btn outline">Share →</a>
          </div>
        </div>

        <div class="blog-content">
          <h4>By Azzunique team</h4>
          <span class="date">30 December 2023</span>
          <p>
        Transforming ideas into reality. Azzunique Software delivers end-to-end solutions, turning your innovative concepts into powerful reality. Azzunique Software delivers applications that drive success.
          </p>
        </div>

        <div class="blog-footer">
          <span><i class="fa fa-share"></i> 5324 Share</span>
          <span><i class="fa fa-comment"></i> 5 Comments</span>
        </div>
      </div>

    </div>
  </div>
</section>
<section class="testimonial">
  <h5 style="position: relative;
    left: 725px; font-size: 20px; color: #0bded3;">Our Testimonial</h5>
  <h2 style="position: relative;
    left: 675px;
    top: 4px;
    font-size: 36px;">Our Client Saying!</h2>

  <div class="slider-wrapper">
    <!-- <button class="nav prev"><i class="fa fa-chevron-left"></i></button> -->

    <div class="slider">
      <div class="slide">
        <img src="{{ asset('asset/css/save4.jpeg') }}" alt="Amarjeet Singh">
        <h3 style="color: #03fca9;">Amarjeet Singh</h3>
        <span>Artist</span>
        <div class="stars">★★★★★</div>
        <p>Working with Azzumique has been an inspiring journey. Their mindset and dedication truly stand out.</p>
      </div>

      <div class="slide">
        <img src="{{ asset('asset/css/save4.jpeg') }}" alt="Dr. RK Taitor">
        <h3 style="color: #03fca9;">Dr. RK Taitor</h3>
        <span>ICA Chancellor</span>
        <div class="stars">★★★★★</div>
        <p>Collaborating with Azzumique has been an absolute privilege. Their vision and trust are exceptional.</p>
      </div>


      <div class="slider">
      <div class="slide">
        <img src="{{ asset('asset/css/save4.jpeg') }}" alt="Amarjeet Singh">
        <h3 style="color: #03fca9;">Amarjeet Singh</h3>
        <span>Artist</span>
        <div class="stars">★★★★★</div>
        <p>Working with Azzumique has been an inspiring journey. Their mindset and dedication truly stand out.</p>
      </div>

      <div class="slide">
        <img src="{{ asset('asset/css/save4.jpeg') }}" alt="Dr. RK Taitor">
        <h3>Dr. RK Taitor</h3>
        <span style="color: #03fca9;">ICA Chancellor</span>
        <div class="stars">★★★★★</div>
        <p>Collaborating with Azzumique has been an absolute privilege. Their vision and trust are exceptional.</p>
      </div>

      <div class="slide">
        <img src="{{ asset('asset/css/save4.jpeg') }}" alt="Dinesh Kumar">
        <h3 style="color: #03fca9;">Dinesh Kumar</h3>
        <span>Psychologist</span>
        <div class="stars">★★★★★</div>
        <p>Their professionalism and creativity exceeded my expectations. Highly recommended.</p>
      </div>
    </div>

    

    <!-- <button class="nav next"><i class="fa fa-chevron-right"></i></button> -->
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


<script>
const slider = document.querySelector('.slider');
const slides = Array.from(document.querySelectorAll('.slide'));
const prevBtn = document.querySelector('.prev');
const nextBtn = document.querySelector('.next');

const slideCount = slides.length;

// Clone slides for infinite loop
slides.forEach(slide => {
  const cloneFirst = slide.cloneNode(true);
  const cloneLast = slide.cloneNode(true);
  slider.appendChild(cloneFirst);
  slider.insertBefore(cloneLast, slider.firstChild);
});

let currentIndex = slideCount; // start at the real first slide
let slideWidth = slides[0].offsetWidth + 20; // 20px gap

slider.style.transform = `translateX(-${slideWidth * currentIndex}px)`;

// Move slider function
function moveTo(index) {
  slider.style.transition = '0.6s ease';
  slider.style.transform = `translateX(-${slideWidth * index}px)`;
  currentIndex = index;
}

// Infinite looping logic
slider.addEventListener('transitionend', () => {
  if (currentIndex >= slideCount * 2) {
    slider.style.transition = 'none';
    currentIndex = slideCount;
    slider.style.transform = `translateX(-${slideWidth * currentIndex}px)`;
  }
  if (currentIndex < slideCount) {
    slider.style.transition = 'none';
    currentIndex = slideCount * 2 - 1;
    slider.style.transform = `translateX(-${slideWidth * currentIndex}px)`;
  }
});

// Button events
nextBtn.addEventListener('click', () => moveTo(currentIndex + 1));
prevBtn.addEventListener('click', () => moveTo(currentIndex - 1));

// Autoplay
setInterval(() => moveTo(currentIndex + 1), 5000);
</script>





<script>
document.addEventListener("DOMContentLoaded", () => {
  const slides = document.querySelectorAll('.carousel-item');
  const indicators = document.querySelectorAll('.carousel-indicators button');
  const prev = document.querySelector('.carousel-control-prev');
  const next = document.querySelector('.carousel-control-next');
  const inner = document.querySelector('.carousel-inner');

  let index = 0;

  // Add smooth transition
  inner.style.transition = 'transform 0.5s ease-in-out';

  function updateCarousel() {
    const slideWidth = slides[0].offsetWidth;
    inner.style.transform = `translateX(-${index * slideWidth}px)`;

    indicators.forEach((btn, i) => {
      btn.classList.toggle('active', i === index);
    });
  }

  function nextSlide() {
    index++;
    if (index >= slides.length) {
      // Jump back to first slide smoothly
      index = 0;
    }
    updateCarousel();
  }

  function prevSlide() {
    index--;
    if (index < 0) {
      index = slides.length - 1;
    }
    updateCarousel();
  }

  prev.addEventListener('click', prevSlide);
  next.addEventListener('click', nextSlide);

  indicators.forEach((btn, i) => {
    btn.addEventListener('click', () => {
      index = i;
      updateCarousel();
    });
  });

  // Auto slide every 5 seconds
  setInterval(nextSlide, 5000);

  // Initial display
  updateCarousel();

  // Optional: handle window resize
  window.addEventListener('resize', updateCarousel);
});
</script>



@endsection
   