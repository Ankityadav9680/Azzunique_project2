@extends('layouts.main')
@section('content')
<div id="carouselExampleDark" class="carousel carousel-dark slide">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active" data-bs-interval="10000">
      <img src="{{ asset('asset/logo1.jpeg') }}" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <!-- <h5>First slide label</h5>
        <p>Some representative placeholder content for the first slide.</p> -->
      </div>
    </div>
    <div class="carousel-item" data-bs-interval="2000">
      <img src="{{ asset('asset/logo2.webp') }}" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <!-- <h5>Second slide label</h5>
        <p>Some representative placeholder content for the second slide.</p> -->
      </div>
    </div>
    <div class="carousel-item">
      <img src="{{ asset('asset/logo3.jpg') }}" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <!-- <h1>Custom web Desing<br>
         Solution link
       </h1>
        <p>Some representative placeholder content for the third slide.</p> -->
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
<section class="about-us py-5">
  <div class="container">
    <div class="row align-items-center">

      <!-- Image -->
      <div class="col-lg-6 mb-4 mb-lg-0">
        <img src="{{ asset('asset/sam5.jpg') }}" alt="About Azzunique" class="img-fluid rounded shadow">
      </div>

      <!-- Content -->
      <div class="col-lg-6">
        <h6 class="text-primary fw-semibold">About Us</h6>
        <h2 class="fw-bold mb-3">
          We believe in helping people pay attention to what matters
        </h2>

        <p class="text-muted">
         azzunique is India’s leading azzunique company empowering merchants / nanopreneurs, called azzunique Adhikaris through technology to cater to the digital and financial needs of rural citizens in India. azzunique through its cutting edge technology and wide network of azzunique, is bridging the gaps in access to various financial services for the masses across the length and breadth of India. A 100% subsidiary azzunique,azzunique offers essential digital financial and e-retail services such as cash deposit and Aadhaar led withdrawals, mini ATM services, bill payments and recharge, money transfers, loans, tours and travel and more to the rural citizens through azzunique App (available on Google play store with an industry best rating of 4.4) and Web portal. Azzunique network, comprising more than 10 lakh Adhikaris, covers more than 18,000 pin codes, 700 districts and 5,000 blocks, serving over 10 crore households. In fact, the network now covers 95% rural pin codes in India
        </p>

       <!-- Features -->
<div class="mt-4">

  <!-- Experienced -->
  <div class="feature-box">
    <img src="{{ asset('asset/demo2.png') }}" alt="Experienced">
    <div>
      <h5>Experienced</h5>
      <p>
       In further than 10 years of innovative website, mobile apps, and online marketing solutions, we’ve built up vast skills in a wide diapason of technologies, industries, and various IT solution types..!
      </p>
    </div>
  </div>

  <!-- Satisfaction -->
  <div class="feature-box">
    <img src="{{ asset('asset/demo5.jpg') }}" alt="100% Satisfaction">
    <div>
      <h5>100% Satisfaction Guarantee</h5>
      <p>
        We require you to be fully satisfied with our website, mobile app and online marketing solutions. We’ll serve whatever it takes to make our clients happy and satisfied. No brushes, no troubles and no false commitments..!
      </p>
    </div>
       <div class="conn">
         <!-- Buttons -->
        <div class="mt-4">
          <a href="#" class="btn btn-primary me-3" style="    position: relative;
    left: -380px;
    top: 136px;
    width: 152px;">Learn More</a>
          <a href="#" class="btn btn-outline-primary me-2" style="    position: relative;
    left: -209px;
    top: 90px;
    width: 152px; font-size: 21px;">Contact Now</a>
        </div>

       </div>

      </div>
    </div>
  </div>
</section>
<section id="sb-service" class="pr3-service-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="pr3-title-area text-center wow fadeInUp">
                    <div class="pr3-headline">
                        <span>Service</span>
                        <h3>Features you get in our Web Portal Development Services</h3>
                    </div>
                    <div class="pr3-pera-txt">
                        <p>
                            Your business needs powerful easy to access web and mobile solutions and guidance to navigate today’s online marketplace.
                            With our high-quality staff and customized solutions, <b>azzunique</b> is the best choice to provide your organization with IT solutions.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="pr3-service-content">
    <span class="pr3-sr-shape-1">
        <img src="../Website/assets/images/service/shape-01.png" alt="">
    </span>

    <div class="row">
        <!-- SERVICE BOX 1 -->
        <div class="col-lg-4 col-md-6">
            <div class="pr3-service-column wow fadeInUp">
                <div class="pr3-image-wrapper">
                    <img src="{{ asset('asset/icon1.jpg') }}" alt="AePS Service">
                </div>
                <h5>AePS (Aadhaar Enabled Payment System)</h5>
                <p>
                    AePS service enables the customer to use their Aadhaar card to access their Aadhaar-linked bank account and carry out basic banking transactions like withdrawals, deposits, balance enquiry, and bank transfers. These transactions can be easily done using a secure Biometric Scanner which is available with all Adhikaris at AZZUNIQUE with Digital Dukaan.
                </p>
                <a href="#" style="color:red;">Learn more...<i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>

        <!-- SERVICE BOX 2 -->
        <div class="col-lg-4 col-md-6">
            <div class="pr3-service-column color-3 wow fadeInUp">
                <div class="pr3-image-wrapper">
                    <img src="{{ asset('asset/icon3.jpg') }}" alt="Mini ATM">
                </div>
                <h5>Cash withdrawal through mini ATM</h5>
                <p>
                    With the help of AZZUNIQUE MiniATM, Adhikaris can now withdraw cash for their customers with Debit & Credit cards. You can withdraw cash with all major cards like RuPay, Master, Visa, and Maestro.
                </p>
                <a href="#">Learn more...<i class="flaticon-right-arrow"></i></a>
            </div>
        </div>

        <!-- SERVICE BOX 3 -->
        <div class="col-lg-4 col-md-6">
            <div class="pr3-service-column color-4 wow fadeInUp">
                <div class="pr3-image-wrapper">
                    <img src="{{ asset('asset/icon4.png') }}" alt="Cash Collection Point">
                </div>
                <h5>Cash Collection Point</h5>
                <p>
                    AZZUNIQUE branches are now Cash Collection Points where Agents, customers and bank representatives can deposit their premiums, EMIs etc. This service provides our Adhikaris with a unique way to expand their business and earn more at the same time. It is free for both Adhikaris and customers and is aimed at expanding customer reach by diversifying their services.
                </p>
                <a href="#" style="color:#ff04d2;">Learn more..<i class="flaticon-right-arrow"></i></a>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 my-5">
            <div class="pr3-service-column color-4 wow fadeInUp">
                <div class="pr3-image-wrapper">
                    <img src="{{ asset('asset/icon5.png') }}" alt="Cash Collection Point">
                </div>
                <h5>Bharat Bill Payment System (BBPS)</h5>
                <p>
                    its Adhikaris to accept payments for all utility bills such as water, electricity, Gas, and Broadband through the Bharat Bill Payment System (BBPS). The BBPS service also facilitates other payments for services like FasTag, Municipal Corporation Tax, LIC Premiums and much more.
                </p>
                <a href="#" style="color:#c9e112;">Learn more..<i class="flaticon-right-arrow"></i></a>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 my-5">
            <div class="pr3-service-column color-4 wow fadeInUp">
                <div class="pr3-image-wrapper">
                    <img src="{{ asset('asset/icon6.avif') }}" alt="Cash Collection Point">
                </div>
                <h5>Mobile and DTH Recharge</h5>
                <p>
                    Adhikaris can now get the mobile phones and DTH services recharged for their customers and earn attractive commission on every transaction. Recharge is now available from all operators across India. Customers also have access to all the latest offers that come with the recharge.
                </p>
                <a href="#" style="color:#00ff05;">Learn more..<i class="flaticon-right-arrow"></i></a>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 my-5">
            <div class="pr3-service-column color-4 wow fadeInUp">
                <div class="pr3-image-wrapper">
                    <img src="{{ asset('asset/icon7.webp') }}" alt="Cash Collection Point">
                </div>
                <h5>Aadhaar Pay</h5>
                <p>
                    Aadhaar Pay, Adhikaris can accept cashless payments from their customers, simply with an Aadhaar number and a fingerprint scanner. This system of fast, secure, and seamless payment management service gives both the customers and our Adhikaris the freedom from day-to-day cash management.
                </p>
                <a href="#" style="color:rgb(19, 216, 143);">Learn more..<i class="flaticon-right-arrow"></i></a>
            </div>
        </div>
    </div>
</div>
    <div class="pr3-primary-btn mt-60 text-center wow fadeInUp">
        <a href="#">Load more</a>
          </div>
            </div>
               </div>
                  </section>

                  <section class="hero">
    <div class="containers">

        <!-- LEFT CONTENT -->
        <div class="hero-content">
            <span class="small-title mx-5">Get In Touch</span>

            <h1 class="mx-5">
                Preparing for your business <br>
                success with IT Solution
            </h1>

            <p class="mx-5">
                <strong>azzunique</strong> Software develops, markets, sells and supports
                over 20 product families in the area of Automation, Digital Solutions,
                Data Management, Marketing & Commerce and Mainframes.
            </p>

           <a href="#get-in-touch" class="hero-btn mx-5">Get in Touch</a>
        </div>

        <!-- RIGHT IMAGE -->
        <div class="hero-image">
            <img src="{{ asset('asset/loop1.jpeg') }}" alt="IT Solution">
        </div>

    </div>
</section>


     <!-- HERO -->
 <section class="heroes" role="banner" aria-label="Hero section with background image">
  <div class="content text-center">
    <h1>Our Latest Portfolio For<br/>Your Business</h1>
    <p class="lead">
      Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
      Quis ipsum suspendisse ultrices gravida.
    </p>
  </div>

</section>

<section class="pr3-portfolio-slider" >
  <div class="pr3-pf-track" >
    <!-- Card 1 -->
    <div class="pr3-pf-item" style="position: relative;
    left: 126px;
    width: 577px;
    top: -22px;">
      <div class="pr3-pf-image-track">
        <img src="{{ asset('asset/loop1.jpeg') }}" alt="">
        <!-- <img src="../Website/assets/images/portfolio/02.jpg" alt="">
        <img src="../Website/assets/images/portfolio/03.jpg" alt=""> -->
      </div>
      <div class="pr3-pf-content">
        <h4>Sass Software App</h4>
        <span>Ideas / Technology</span>
        <a href="#" class="pr3-pf-readmore">→</a>
      </div>
    </div>

    <!-- Card 2 -->
    <div class="pr3-pf-item" style="position: relative;
    left: 744px;
    width: 577px;
    top: -347px; ">
      <div class="pr3-pf-image-track">
        <img src="{{ asset('asset/icon7.webp') }}" alt="">
        <!-- <img src="../Website/assets/images/portfolio/05.jpg" alt="">
        <img src="../Website/assets/images/portfolio/06.jpg" alt=""> -->
      </div>
      <div class="pr3-pf-content">
        <h4>Social Media App</h4>
        <span>Ideas / Technology</span>
        <a href="#" class="pr3-pf-readmore">→</a>
      </div>
    </div>

  </div>
</section>
  <!-- content below hero to see spacing -->
  <!-- <main class="below" role="main">
    <h2>More content below</h2>
    <p>Page content continues here. The hero is built to be responsive and the cards overlap the hero area.</p>
  </main> -->
  <section class="why-choose">
  <div class="containerres">

    <!-- LEFT CONTENT -->
    <div class="left">
      <span class="sub-title">Why Choose Us</span>
      <h2>Some of reason for choose our <br> IT solutions</h2>

      <div class="feature">
        <div class="iconb pink">📞</div>
        <div class="text">
          <h4>1000+ satisfied customers across the globe</h4>
          <p>
            we pride ourselves as one of the best SEO Company,
            that hold the records of successful delivery for SEO services.
          </p>
        </div>
      </div>

      <div class="feature">
        <div class="iconb blue">📊</div>
        <div class="text">
          <h4>Services backed by the latest technology</h4>
          <p>
            in additional to using industry leading seo tools to manage all
            campaigns, we've built our own proprietary tools.
          </p>
        </div>
      </div>

      <div class="feature">
        <div class="iconb green">📈</div>
        <div class="text">
          <h4>Maintain web data</h4>
          <p>
            Website maintenance is the practice of monitoring your website's
            overall health and performance.
          </p>
        </div>
      </div>
    </div>

    <!-- RIGHT IMAGE -->
    <div class="right">
      <img src="{{ asset('asset/save2.avif') }}" alt="IT Illustration">
    </div>

  </div>
</section>

<section class="pricing-section">
  <div class="container" style="    position: relative;
    top: 291px;">

    <span class="sub-title">Pricing Plan</span>
    <h1>Our Awesome pricing</h1>
    <p class="desc">
      suspendisse ultrices gravida. Risus commodo viverra maecenas accumsan
      gravida lacus vel facilisis.
    </p>

    <div class="pricing-wrapper">

      <!-- Card 1 -->
      <div class="pricing-card">
        <h3>Basic Plan</h3>
        <div class="price">59$ <span>/Month</span></div>

        <div class="icons pink">
          ☁️
        </div>

        <ul>
          <li>30 Days Trial Features</li>
          <li>Synced To Cloud Database</li>
          <li>10 Hours Of Support</li>
          <li>Social Media Integration</li>
          <li>Unlimited Features</li>
        </ul>

        <a href="#" class="btn-outline">Choose Plan</a>
      </div>

      <!-- Card 2 (Active) -->
      <div class="pricing-card active">
        <h3>Basic Plan</h3>
        <div class="price">59$ <span>/Month</span></div>

        <div class="icons blue">
          💾
        </div>

        <ul>
          <li>30 Days Trial Features</li>
          <li>Synced To Cloud Database</li>
          <li>10 Hours Of Support</li>
          <li>Social Media Integration</li>
          <li>Unlimited Features</li>
        </ul>

        <a href="#" class="btn-primary">Choose Plan</a>
      </div>

      <!-- Card 3 -->
      <div class="pricing-card">
        <h3>Basic Plan</h3>
        <div class="price">59$ <span>/Month</span></div>

        <div class="icons green">
          🗄️
        </div>

        <ul>
          <li>30 Days Trial Features</li>
          <li>Synced To Cloud Database</li>
          <li>10 Hours Of Support</li>
          <li>Social Media Integration</li>
          <li>Unlimited Features</li>
        </ul>

        <a href="#" class="btn-outline">Choose Plan</a>
      </div>

    </div>
  </div>
</section>

     

<section class="testimonial-section">
  <div class="containera" style="position: relative;
    top: -68px;">

    <!-- Left card -->
    <div class="testimonial-card" >
      <div class="user">
        <img src="{{ asset('asset/girl1.webp') }}" alt="User">
        <div>
          <h4>Wilson Mojika</h4>
          <span>Managing Director</span>
          <div class="stars">★★★★★</div>
        </div>
      </div>

      <p class="review">
        Our support team will get assistance from AI-powered suggestions,
        making it quicker than ever to handle support requests.
      </p>
    </div>

    <!-- Right content -->
    <div class="testimonial-content">
      <span class="small-title">Testimonial</span>
      <h2>What Our client say?</h2>
      <p>
        Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod
        tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim
        veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea
        commodo consequat.
      </p>

      <div class="nav-btns">
        <button>&larr;</button>
        <button>&rarr;</button>
      </div>
    </div>

  </div>
</section>

 <section class="faq-section">
    <div class="containerl" style="position: relative;
    top: 293px;">

        <div class="faq-left">
            <span class="tag">FAQ</span>
            <h2>Frequently Asked Questions</h2>
            <p class="desc">
               Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum suspendisse ultrices gravida. Risus commodo viverra maecenas accumsan lacus vel facilisis.
            </p>

            <div class="faq-item active">
                <div class="faq-question">
                    <span>1. Can you explain what are the steps of marketing research?</span>
                    <span class="icon">−</span>
                </div>
                <div class="faq-answer">
                    There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don’t look even slightly believable
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>2. In my financial marketing loss can i get insurance?</span>
                    <span class="icon">+</span>
                </div>
                <div class="faq-answer">
                    There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don’t look even slightly believable.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>3. How I can contact with your advisor in strategic issue?</span>
                    <span class="icon">+</span>
                </div>
                <div class="faq-answer">
                    There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don’t look even slightly believable.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>4. Can you provide tips for invest money in stock market?</span>
                    <span class="icon">+</span>
                </div>
                <div class="faq-answer">
                    There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don’t look even slightly believable.
                </div>
            </div>

        </div>

        <div class="faq-right">
            <img src="{{ asset('asset/conn3.png') }}" alt="">
        </div>

    </div>
</section>

<section class="process-section" style="    position: relative;
    top: 297px;">
    <div class="process-container">

        <span class="subtitle">How It works</span>
        <h2>Three Step For Started Working Process</h2>
        <p class="description">
            Lorem ipsum dolor sit amet, consectetur adipiscing elit. 
            Risus commodo viverra maecenas accumsan.
        </p>

        <div class="steps">

            <!-- Step 1 -->
            <div class="step">
                <div class="iconl pink">
                    🧠
                </div>
                <div class="content">
                    <h4>01 Step</h4>
                    <h3>Analyse Clients Business And Needs</h3>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="step">
                <div class="iconl orange">
                    🎨
                </div>
                <div class="content">
                    <h4>02 Step</h4>
                    <h3>Work On The Design</h3>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="step">
                <div class="iconl blue">
                    💻
                </div>
                <div class="content">
                    <h4>03 Step</h4>
                    <h3>Final Round Of Corrections If Any</h3>
                </div>
            </div>

            <!-- Step 4 -->
            <div class="step">
                <div class="iconl green">
                    🚀
                </div>
                <div class="content">
                    <h4>04 Step</h4>
                    <h3>Finally Deliver The Assigned Work To Client</h3>
                </div>
            </div>

        </div>

    </div>
</section> 
<!-- <section class="cta-section" style="position: relative;
    top: 297px;">
    <div class="overlay">
        <h2>Have a Project Mind?</h2>
        <a href="#" class="btn">Get Started</a>
    </div>
</section> -->

<section class="cta-section" style="position: relative;
    top: 297px;">
    <div class="cta-content">
        <h2>Have a Project Mind?</h2>
        <a href="#" class="cta-btn">Get Started</a>
    </div>
</section>
<section class="blog-section" style="position: relative;
    top: 297px;">
    <div class="blog-container">

        <!-- Header -->
        <div class="blog-header">
            <div>
                <span class="blog-tag">Blog</span>
                <h2>Resource & latest news</h2>
                <p>
                    azzunique gets featured on list of THE BEST APP MARKETING COMPANIES OF<br>
                    2021 by Azzunique
                </p>
            </div>

            <div class="blog-arrows">
                <span>&larr;</span>
                <span>&rarr;</span>
            </div>
        </div>

        <!-- Content -->
        <div class="blog-content">

            <!-- Left Big Card -->
            <div class="blog-card big">
                <div class="overlay">
                    <small>How to Improve Your Brand azzunique</small>
                    <h3>
                        Brand azzunique is the way in which consumers recognize and remember your business.
                    </h3>
                    <p>Harmeek Kaur - 21 Jan 2021</p>
                </div>
            </div>

            <!-- Right Cards -->
            <div class="blog-right">

                <div class="blog-card wide">
                    <div class="overlay">
                        <small>Benefits of having an online website for your business?</small>
                        <h3>
                            If you are into business that means you want sell products or services.
                        </h3>
                    </div>
                </div>

                <div class="blog-bottom">

                    <div class="blog-card small">
                        <div class="overlay">
                            <small>What Is Branding And Why Is It Important For Your Business?</small>
                            <h3>
                                Branding is what people hear your company's name and imagine,
                            </h3>
                        </div>
                    </div>

                    <div class="blog-card small">
                        <div class="overlay">
                            <small>Web Design</small>
                            <h3>
                                Define world best IT solution
                            </h3>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>
</section>

@endsection


<script>
document.querySelectorAll(".faq-question").forEach(q => {
    q.addEventListener("click", () => {
        const item = q.parentElement;
        item.classList.toggle("active");

        document.querySelectorAll(".faq-item").forEach(i => {
            if(i !== item){
                i.classList.remove("active");
            }
        });
    });
});

</script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  