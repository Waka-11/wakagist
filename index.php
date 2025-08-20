<?php
//connect to DB
//include_once("config.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Index - Wakagist</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="assets/img/IMG_0046.JPG" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Inter:wght@100;200;300;400;500;600;700;800;900&family=Barlow:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">

</head>

<body class="index-page">

  <header id="header" class="header fixed-top">

    <div class="topbar d-flex align-items-center dark-background">
      <div class="container d-flex justify-content-center justify-content-md-between">
        <div class="contact-info d-flex align-items-center">
          <i class="bi bi-envelope d-flex align-items-center"><a href="mailto:contact@example.com">Wakagist@gmail.com</a></i>
          <i class="bi bi-phone d-flex align-items-center ms-4"><span>+2348132508147</span></i>
        </div>
        <div class="social-links d-none d-md-flex align-items-center">
          <a href="#" class="twitter"><i class="bi bi-twitter-x"></i></a>
          <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
          <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
          <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
        </div>
      </div>
    </div><!-- End Top Bar -->

    <div class="branding d-flex align-items-cente">

      <div class="container position-relative d-flex align-items-center justify-content-between">
        <a href="index.html" class="logo d-flex align-items-center">
          <!-- Uncomment the line below if you also wish to use an image logo -->
          <!-- <img src="assets/img/logo.webp" alt=""> -->
          <h1 class="sitename">Wakagist</h1>
        </a>

        <nav id="navmenu" class="navmenu">
          <ul>
            <li><a href="#hero" class="active">Home</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#services">Services</a></li>
            <li><a href="#portfolio">Project</a></li>
            <li><a href="#team">Team</a></li>
            

            <li><a href="#contact">Contact</a></li>

          </ul>
          <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

      </div>

    </div>

  </header>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section dark-background">

      <div class="hero-background">
        <img src="assets/img/bg/bg-14.webp" alt="" data-aos-duration="1000">
        <div class="overlay"></div>
      </div>

      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6">
            <div class="hero-content">
              <span class="hero-badge" style="background-color: gold;">Technology Solutions</span>
              <h1>We help you build responsive website for your business and firms</h1>
              <div class="hero-actions">
                <a href="#services" class="btn-primary" style="background-color: gold;">Explore Services</a>
                <a href="https://www.youtube.com/watch?v=Y7f98aduVJ8" class="btn-secondary glightbox">
                  <i class="bi bi-play-circle"></i>
                  <span style="color: gold;">Watch Demo</span>
                </a>
              </div>
              <div class="hero-stats">
                <div class="stat-item">
                  <span class="stat-number" style="color: white;">500+</span>
                  <span class="stat-label" style="color: gold;">Projects Completed</span>
                </div>
                <div class="stat-item">
                  <span class="stat-number" style="color: white;">98%</span>
                  <span class="stat-label" style="color: gold;">Customers Satisfaction</span>
                </div>
                <div class="stat-item">
                  <span class="stat-number" style="color: white;">24/7</span>
                  <span class="stat-label" style="color: gold;">We are Available</span>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="hero-visual">
              <div class="row g-3">
                <div class="col-6">
                  <div class="feature-card">
                    <i class="bi bi-shield-check" style="color: gold;"></i>
                    <span>Secure &amp; Reliable</span>
                  </div>
                  <div class="feature-card">
                    <i class="bi bi-people" style="color: gold;"></i>
                    <span>Expert Team</span>
                  </div>
                </div>
                <div class="col-6">
                  <div class="feature-card">
                    <i class="bi bi-speedometer2" style="color: gold;"></i>
                    <span>High Performance</span>
                  </div>
                  <div class="feature-card">
                    <i class="bi bi-award" style="color: gold;"></i>
                    <span>Award Winning</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </section><!-- /Hero Section -->

    <!-- About Section -->
    <section id="about" class="about section">

      <div class="container">

        <div class="row align-items-center">
          <div class="col-lg-6">
            <div class="content">
              <h2>Bring Ideas Into Reality Since 2020</h2>
              <p class="lead">We help people build brands and superior website for their business. Our perspective is to furnish outstanding captivating Services.</p>
              <p>We are the best website builder, but we never lost sight of our core values. we believe in collaboration,inovation and customer satisfaction.</p>
              <p>Through collaborative partnerships and innovative solutions, we've helped hundreds of organizations achieve their goals while building lasting relationships founded on trust, transparency, and exceptional results.</p>

              <div class="stats-container">
                <div class="row">
                  <div class="col-md-4">
                    <div class="stat-item">
                      <div class="number" style="color: gold;">5+</div>
                      <div class="label">Years Experience</div>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="stat-item">
                      <div class="number" style="color: gold;">450+</div>
                      <div class="label">Projects Completed</div>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="stat-item">
                      <div class="number" style="color: gold;">15</div>
                      <div class="label">Team Members</div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="cta-wrapper">
                <a href="#portfolio" class="btn btn-primary" style="background-color: gold;">View Our Work</a>
                <a href="#team" class="btn btn-outline">Meet Our Team</a>
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="image-wrapper">
              <img src="assets/img/about/about-square-8.webp" alt="About Us" class="img-fluid main-image">
              <div class="floating-card">
                <div class="card-content">
                  <i class="bi bi-award" style="color: gold;"></i>
                  <div class="text">
                    <h5>Excellence Award</h5>
                    <span>Senior Developer 2023</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /About Section -->

    <!-- Clients Section -->
    <section id="clients" class="clients section">

      <div>

        <div class="clients-slider swiper init-swiper">
          <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 6000,
              "autoplay": {
                "delay": 1,
                "disableOnInteraction": false
              },
              "centeredSlides": true,
              "slideToClickedSlide": true,
              "slidesPerView": "auto",
              "spaceBetween": 40,
              "breakpoints": {
                "320": {
                  "slidesPerView": 2,
                  "spaceBetween": 20
                },
                "640": {
                  "slidesPerView": 3,
                  "spaceBetween": 20
                },
                "992": {
                  "slidesPerView": 4,
                  "spaceBetween": 30
                },
                "1200": {
                  "slidesPerView": 6,
                  "spaceBetween": 40
                }
              }
            }
          </script>

          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <div class="client-logo">
                <img src="assets/img/clients/clients-1.webp" class="img-fluid" alt="">
              </div>
            </div><!-- End Client Item -->

            <div class="swiper-slide">
              <div class="client-logo">
                <img src="assets/img/clients/clients-2.webp" class="img-fluid" alt="">
              </div>
            </div><!-- End Client Item -->

            <div class="swiper-slide">
              <div class="client-logo">
                <img src="assets/img/clients/clients-3.webp" class="img-fluid" alt="">
              </div>
            </div><!-- End Client Item -->

            <div class="swiper-slide">
              <div class="client-logo">
                <img src="assets/img/clients/clients-4.webp" class="img-fluid" alt="">
              </div>
            </div><!-- End Client Item -->

            <div class="swiper-slide">
              <div class="client-logo">
                <img src="assets/img/clients/clients-5.webp" class="img-fluid" alt="">
              </div>
            </div><!-- End Client Item -->

            <div class="swiper-slide">
              <div class="client-logo">
                <img src="assets/img/clients/clients-6.webp" class="img-fluid" alt="">
              </div>
            </div><!-- End Client Item -->

            <div class="swiper-slide">
              <div class="client-logo">
                <img src="assets/img/clients/clients-1.webp" class="img-fluid" alt="">
              </div>
            </div><!-- End Client Item -->

            <div class="swiper-slide">
              <div class="client-logo">
                <img src="assets/img/clients/clients-2.webp" class="img-fluid" alt="">
              </div>
            </div><!-- End Client Item -->

            <div class="swiper-slide">
              <div class="client-logo">
                <img src="assets/img/clients/clients-3.webp" class="img-fluid" alt="">
              </div>
            </div><!-- End Client Item -->

            <div class="swiper-slide">
              <div class="client-logo">
                <img src="assets/img/clients/clients-4.webp" class="img-fluid" alt="">
              </div>
            </div><!-- End Client Item -->

            <div class="swiper-slide">
              <div class="client-logo">
                <img src="assets/img/clients/clients-5.webp" class="img-fluid" alt="">
              </div>
            </div><!-- End Client Item -->

            <div class="swiper-slide">
              <div class="client-logo">
                <img src="assets/img/clients/clients-6.webp" class="img-fluid" alt="">
              </div>
            </div><!-- End Client Item -->

          </div>

        </div>

      </div>

    </section><!-- /Clients Section -->

    <!-- Featured Services Section -->
    <section id="featured-services" class="featured-services section light-background">

      <!-- Section Title -->
      <div class="container section-title">
        <h2>Our Services</h2>
        <p>Our Services</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row">
          <div class="col-lg-6">
            <div class="services-content" data-aos-duration="900">
              <span class="subtitle" style="color: gold;">Professional Services</span>
              <h2>Elevating Business Performance Through Strategic Solutions</h2>
              <p data-aos-duration="800">Wakagist is dedicated to providing top-notch professional services that drive business success.</p>
              <div class="mt-4" data-aos-duration="1100">
                <a href="#" class="btn-consultation" style="background-color: gold;"><span>Request a Consultation</span><i class="bi bi-arrow-right"></i></a>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="services-image">
              <img src="assets/img/services/services-9.webp" alt="Business Services" class="img-fluid">
              <div class="shape-circle"></div>
              <div class="shape-accent"></div>
            </div>
          </div>
        </div>

        <div class="row mt-5" data-aos-duration="1000">
          <div class="col-12">
            <div class="services-slider swiper init-swiper">
              <script type="application/json" class="swiper-config">
                {
                  "slidesPerView": 3,
                  "spaceBetween": 20,
                  "loop": true,
                  "speed": 600,
                  "autoplay": {
                    "delay": 5000
                  },
                  "navigation": {
                    "nextEl": ".swiper-nav-next",
                    "prevEl": ".swiper-nav-prev"
                  },
                  "breakpoints": {
                    "320": {
                      "slidesPerView": 1
                    },
                    "768": {
                      "slidesPerView": 2
                    },
                    "992": {
                      "slidesPerView": 3
                    }
                  }
                }
              </script>
              <div class="swiper-wrapper">

                <div class="swiper-slide">
                  <div class="service-card">
                    <div class="icon-box" style="background-color: gold;">
                      <i class="bi bi-bar-chart-fill"></i>
                    </div>
                    <a href="#" class="arrow-link"><i class="bi bi-arrow-right"></i></a>
                    <div class="content">
                      <h4><a href="#">website Development</a></h4>
                      <p>We help you create a responsive and stunning website tailor to your bussiness needs.</p>
                      <div class="service-number">01</div>
                    </div>
                  </div>
                </div>

                <div class="swiper-slide">
                  <div class="service-card">
                    <div class="icon-box" style="background-color: gold;">
                      <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <a href="#" class="arrow-link"><i class="bi bi-arrow-right"></i></a>
                    <div class="content">
                      <h4><a href="#">SEO</a></h4>
                      <p>We help you improve your website visibility on search engines with our SEO Strategies.</p>
                      <div class="service-number">02</div>
                    </div>
                  </div>
                </div>

                <div class="swiper-slide">
                  <div class="service-card">
                    <div class="icon-box" style="background-color: gold;">
                      <i class="bi bi-shield-check"></i>
                    </div>
                    <a href="#" class="arrow-link"><i class="bi bi-arrow-right"></i></a>
                    <div class="content">
                      <h4><a href="#">Cyber Security</a></h4>
                      <p>We train you to become certified cyber Security within 3 month.</p>
                      <div class="service-number">03</div>
                    </div>
                  </div>
                </div>

                <div class="swiper-slide">
                  <div class="service-card">
                    <div class="icon-box" style="background-color: gold;">
                      <i class="bi bi-lightbulb-fill"></i>
                    </div>
                    <a href="#" class="arrow-link"><i class="bi bi-arrow-right"></i></a>
                    <div class="content">
                      <h4><a href="#">Data science &amp; Analytics</a></h4>
                      <p>We can help you get data &amp; Analytics for you business using machine learning.</p>
                      <div class="service-number">04</div>
                    </div>
                  </div>
                </div>

                <div class="swiper-slide">
                  <div class="service-card">
                    <div class="icon-box" style="background-color: gold;">
                      <i class="bi bi-people-fill"></i>
                    </div>
                    <a href="#" class="arrow-link"><i class="bi bi-arrow-right"></i></a>
                    <div class="content">
                      <h4><a href="#">Graphic Design</a></h4>
                      <p>We can help you design a responsive flyers for you business.</p>
                      <div class="service-number">05</div>
                    </div>
                  </div>
                </div>

              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-12">
            <div class="swiper-navigation">
              <button class="swiper-nav-prev" style="background-color: gold;"><i class="bi bi-chevron-left"></i></button>
              <button class="swiper-nav-next" style="background-color: gold;"><i class="bi bi-chevron-right"></i></button>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /Featured Services Section -->

    <!-- How We Work Section -->
    <section id="how-we-work" class="how-we-work section">

      <!-- Section Title -->
      <div class="container section-title">
        <h2>How We Work</h2>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="steps-grid">
          <div class="step-card">
            <div class="step-icon">
              <i class="bi bi-search"></i>
            </div>
            <div class="step-number">Step 1</div>
            <h3>Data &amp; Analytics</h3>
            <p>Wakagist leverages data analytics to drive informed decision-making and optimize business performance.</p>
            <div class="step-arrow">
              <i class="bi bi-arrow-right"></i>
            </div>
          </div>

          <div class="step-card">
            <div class="step-icon">
              <i class="bi bi-lightbulb"></i>
            </div>
            <div class="step-number">Step 2</div>
            <h3>Cyber Security</h3>
            <p>Wakagist ensures the highest level of security for your data and transactions.</p>
            <div class="step-arrow">
              <i class="bi bi-arrow-right"></i>
            </div>
          </div>

          <div class="step-card">
            <div class="step-icon">
              <i class="bi bi-gear"></i>
            </div>
            <div class="step-number">Step 3</div>
            <h3> Web Development</h3>
            <p>Wakagist specializes in creating responsive and user-friendly websites tailored to your business needs.</p>
            <div class="step-arrow">
              <i class="bi bi-arrow-right"></i>
            </div>
          </div>

          <div class="step-card">
            <div class="step-icon">
              <i class="bi bi-rocket-takeoff"></i>
            </div>
            <div class="step-number">Step 4</div>
            <h3>SEO</h3>
            <p>Wakagist employs the latest SEO strategies to enhance your online visibility and drive organic traffic.</p>
          </div>
        </div>

      </div>

    </section>
    <!-- /How We Work Section -->

    
    <!-- Services Section -->
    <section id="services" class="services section light-background">

      <!-- Section Title -->
      <div class="container section-title">
        <h2>Services</h2>
        <p>CHECK OUR SERVICES</p>
      </div>
      <!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-6 col-md-6">
            <div class="service-card featured">
              <div class="service-icon">
                <i class="bi bi-code-slash"></i>
              </div>
              <div class="service-content">
                <h3><a href="service-details.html">Web Development</a></h3>
                <p>We help you create a resonsive and stunning website tailor to your business needs.</p>
                <div class="service-meta">
                  <span class="badge popular">Most Popular</span>
                </div>
                <a href="service-details.html" class="btn-cta">
                  <span>Get Started</span>
                  <i class="bi bi-arrow-right"></i>
                </a>
              </div>
              <div class="service-bg"></div>
            </div>
          </div>

          <div class="col-lg-6 col-md-6">
            <div class="service-card">
              <div class="service-icon">
                <i class="bi bi-palette"></i>
              </div>
              <div class="service-content">
                <h3><a href="service-details.html">UI/UX Design</a></h3>
                <p>Vestibulum ac diam sit amet quam vehicula elementum sed sit amet dui. Mauris blandit aliquet elit, eget tincidunt nibh pulvinar.</p>
                <div class="service-meta">
                </div>
                <a href="service-details.html" class="btn-cta">
                  <span>Learn More</span>
                  <i class="bi bi-arrow-right"></i>
                </a>
              </div>
              <div class="service-bg"></div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6">
            <div class="service-card compact">
              <div class="service-icon">
                <i class="bi bi-graph-up-arrow"></i>
              </div>
              <div class="service-content">
                <h3><a href="service-details.html">Digital Marketing</a></h3>
                <p>Boost your online presence with our expert digital service.</p>
                <a href="service-details.html" class="btn-cta">
                  <span>Explore</span>
                  <i class="bi bi-arrow-right"></i>
                </a>
              </div>
              <div class="service-bg"></div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6">
            <div class="service-card compact">
              <div class="service-icon">
                <i class="bi bi-shield-check"></i>
              </div>
              <div class="service-content">
                <h3><a href="service-details.html"> Cyber Security</a></h3>
                <p>We train you to become certified cyber security within 3 month.</p>
                <a href="service-details.html" class="btn-cta">
                  <span>Discover</span>
                  <i class="bi bi-arrow-right"></i>
                </a>
              </div>
              <div class="service-bg"></div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6">
            <div class="service-card compact">
              <div class="service-icon">
                <i class="bi bi-cloud-upload"></i>
              </div>
              <div class="service-content">
                <h3><a href="service-details.html">SEO Service</a></h3>
                <p> We help you improve your website visibility with search engine with our SEO Service.</p>
                <a href="service-details.html" class="btn-cta">
                  <span>Get Quote</span>
                  <i class="bi bi-arrow-right"></i>
                </a>
              </div>
              <div class="service-bg"></div>
            </div>
          </div>

        </div>

        <div class="stats-highlight">
          <div class="row">
            <div class="col-lg-3 col-md-6">
              <div class="stat-item">
                <div class="stat-number">450+</div>
                <div class="stat-label">Projects Completed</div>
              </div>
            </div>
            <div class="col-lg-3 col-md-6">
              <div class="stat-item">
                <div class="stat-number">98%</div>
                <div class="stat-label">Client Satisfaction</div>
              </div>
            </div>
            <div class="col-lg-3 col-md-6">
              <div class="stat-item">
                <div class="stat-number">24/7</div>
                <div class="stat-label">We are available</div>
              </div>
            </div>
            <div class="col-lg-3 col-md-6">
              <div class="stat-item">
                <div class="stat-number">5+</div>
                <div class="stat-label">Years Experience</div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </section>
    <!-- /Services Section -->


    <!-- Call To Action Section -->
    <section id="call-to-action" class="call-to-action section light-background">

      <div class="container">

        <div class="cta-wrapper">
          <div class="cta-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
          </div>

          <div class="row g-0">
            <div class="col-lg-7">
              <div class="cta-content p-5">
                <span class="badge-custom">Premium Offer</span>
                <h2 class="mt-4 mb-4">Transform Your Experience With Our Solution</h2>
                <p class="mb-4">Wakagist is a skilled developer with a knack for solving complex problems and delivering high-quality software solutions.</p>

                <div class="row benefits-row mb-5">
                  <div class="col-md-6">
                    <div class="benefit-item">
                      <div class="icon-box">
                        <i class="bi bi-lightning-charge-fill"></i>
                      </div>
                      <div class="benefit-content">
                        <h5>Quick Setup</h5>
                        <p>Get started in no time with our easy onboarding process.</p>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="benefit-item">
                      <div class="icon-box">
                        <i class="bi bi-shield-check"></i>
                      </div>
                      <div class="benefit-content">
                        <h5>Full Security</h5>
                        <p>Wakagist ensures the highest level of security for your data and transactions.</p>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="action-buttons">
                  <a href="#" class="btn btn-primary">Start Now</a>
                  <a href="#" class="btn btn-outline">Learn More</a>
                  <div class="guarantee-badge">
                    <i class="bi bi-patch-check-fill"></i>
                    <span>30-Day Money Back</span>
                  </div> 
                </div>
              </div>
            </div>

            <div class="col-lg-5">
              <div class="cta-image-container">
                <img src="assets/img/illustration/illustration-3.webp" alt="Illustration" class="img-fluid main-image">
                <div class="floating-element element-1" style="background-color: #ffd700;">
                  <i class="bi bi-star-fill"></i>
                  <span>4.9 Rating</span>
                </div>
                <div class="floating-element element-2" style="background-color: #ffd700;">
                  <i class="bi bi-people-fill"></i>
                  <span>10k+ Users</span>
                </div>
                <div class="pattern-dots"></div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </section>
    <!-- /Call To Action Section -->

    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials section">

      <div class="container">

        <div class="swiper init-swiper">
          <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 600,
              "autoplay": {
                "delay": 5000
              },
              "slidesPerView": "auto",
              "pagination": {
                "el": ".swiper-pagination",
                "type": "bullets",
                "clickable": true
              },
              "breakpoints": {
                "320": {
                  "slidesPerView": 1,
                  "spaceBetween": 40
                },
                "1200": {
                  "slidesPerView": 3,
                  "spaceBetween": 1
                }
              }
            }
          </script>
          <div class="swiper-wrapper">

            <div class="swiper-slide">
              <div class="testimonial-item">
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>Wakagist is a skilled developer with a knack for solving complex problems and delivering high-quality software solutions.</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
                <img src="assets/img/IMG_0046.JPG" class="testimonial-img" alt="">
                <h3>Olamide Toheeb</h3>
                <h4>Ceo &amp; Founder</h4>
              </div>
            </div>
            <!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>Wakagist is a creative UI/UX designer with a passion for creating user-friendly interfaces.</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
                <img src="assets/img/person/person-f-5.webp" class="testimonial-img" alt="">
                <h3>Sara Wilsson</h3>
                <h4>Designer</h4>
              </div>
            </div>
            <!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>Wakagist is a skilled developer with a knack for solving complex problems and delivering high-quality software solutions.</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
                <img src="assets/img/person/person-f-12.webp" class="testimonial-img" alt="">
                <h3>Jena Karlis</h3>
                <h4>Store Owner</h4>
              </div>
            </div>
            <!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>Wakagist is a talented graphic designer with a keen eye for aesthetics and a passion for visual storytelling.</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
                <img src="assets/img/person/person-m-12.webp" class="testimonial-img" alt="">
                <h3>Matt Brandon</h3>
                <h4>Freelancer</h4>
              </div>
            </div>
            <!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>we provide innovative solutions to help businesses thrive in the digital age.</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
                <img src="assets/img/person/person-m-13.webp" class="testimonial-img" alt="">
                <h3>John Larson</h3>
                <h4>Entrepreneur</h4>
              </div>
            </div>
            <!-- End testimonial item -->

          </div>
          <div class="swiper-pagination"></div>
        </div>

      </div>

    </section>
    <!-- /Testimonials Section -->

    <!-- Portfolio Section -->
    <section id="portfolio" class="portfolio section">

      <!-- Section Title -->
      <div class="container section-title">
        <h2>Projects</h2>
        <p>This is little of our projects</p>
      </div>
      <!-- End Section Title -->

      <div class="container">

        <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

          <div class="row">
            <div class="col-lg-12 d-flex justify-content-center mt-4">
              <ul class="portfolio-filters isotope-filters">
                <li data-filter="*" class="filter-active">All</li>
                <li data-filter=".filter-photography">Website Development</li>
                <li data-filter=".filter-design">Graphic Design</li>
                <li data-filter=".filter-automotive">Cyber Security</li>
                <li data-filter=".filter-nature">SEO</li>
              </ul>
            </div>
          </div>

          <div class="row gy-4 portfolio-container isotope-container">

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-photography">
              <div class="portfolio-wrap">
                <img src="assets/img/pro 4.png" class="img-fluid" alt="Portfolio Image" loading="lazy">
                <div class="portfolio-info">
                  <h4>Web Development</h4>
                  <p>School Web</p>
                  <div class="portfolio-links">
                    <a href="assets/img/portfolio/portfolio-portrait-1.webp" class="glightbox" title="Capturing Moments"><i class="bi bi-zoom-in"></i></a>
                    <a href="portfolio-details.html" title="More Details"><i class="bi bi-link-45deg"></i></a>
                  </div>
                </div>
              </div>
            </div>
            <!-- End Portfolio Item -->

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-design">
              <div class="portfolio-wrap">
                <img src="assets/img/pro 2.png" class="img-fluid" alt="Portfolio Image" loading="lazy">
                <div class="portfolio-info">
                  <h4>Web Development</h4>
                  <p>Business Web</p>
                  <div class="portfolio-links">
                    <a href="assets/img/portfolio/portfolio-2.webp" class="glightbox" title="Woodcraft Design"><i class="bi bi-zoom-in"></i></a>
                    <a href="portfolio-details.html" title="More Details"><i class="bi bi-link-45deg"></i></a>
                  </div>
                </div>
              </div>
            </div>
            <!-- End Portfolio Item -->

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-automotive">
              <div class="portfolio-wrap">
                <img src="assets/img/pro 6.png" class="img-fluid" alt="Portfolio Image" loading="lazy">
                <div class="portfolio-info">
                  <h4>Data Analytics</h4>
                  <p>For School</p>
                  <div class="portfolio-links">
                    <a href="assets/img/portfolio/portfolio-portrait-2.webp" class="glightbox" title="Classic Beauty"><i class="bi bi-zoom-in"></i></a>
                    <a href="portfolio-details.html" title="More Details"><i class="bi bi-link-45deg"></i></a>
                  </div>
                </div>
              </div>
            </div>
            <!-- End Portfolio Item -->

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-nature">
              <div class="portfolio-wrap">
                <img src="assets/img/s 3.jpeg" class="img-fluid" alt="Portfolio Image" loading="lazy">
                <div class="portfolio-info">
                  <h4>Business website</h4>
                  <p>For resturant</p>
                  <div class="portfolio-links">
                    <a href="assets/img/portfolio/portfolio-portrait-4.webp" class="glightbox" title="Natural Growth"><i class="bi bi-zoom-in"></i></a>
                    <a href="portfolio-details.html" title="More Details"><i class="bi bi-link-45deg"></i></a>
                  </div>
                </div>
              </div>
            </div>
            <!-- End Portfolio Item -->

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-photography">
              <div class="portfolio-wrap">
                <img src="assets/img/s 2.jpeg" class="img-fluid" alt="Portfolio Image" loading="lazy">
                <div class="portfolio-info">
                  <h4>School website</h4>
                  <p>For institution</p>
                  <div class="portfolio-links">
                    <a href="assets/img/portfolio/portfolio-5.webp" class="glightbox" title="Urban Stories"><i class="bi bi-zoom-in"></i></a>
                    <a href="portfolio-details.html" title="More Details"><i class="bi bi-link-45deg"></i></a>
                  </div>
                </div>
              </div>
            </div>
            <!-- End Portfolio Item -->

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-design">
              <div class="portfolio-wrap">
                <img src="assets/img/s 1.jpeg" class="img-fluid" alt="Portfolio Image" loading="lazy">
                <div class="portfolio-info">
                  <h4>UL/UX</h4>
                  <p>Design Development</p>
                  <div class="portfolio-links">
                    <a href="assets/img/portfolio/portfolio-6.webp" class="glightbox" title="Digital Experience"><i class="bi bi-zoom-in"></i></a>
                    <a href="portfolio-details.html" title="More Details"><i class="bi bi-link-45deg"></i></a>
                  </div>
                </div>
              </div>
            </div>
            <!-- End Portfolio Item -->

          </div>
          <!-- End Portfolio Container -->

        </div>

      </div>

    </section>
    <!-- /Portfolio Section -->

    <!-- Team Section -->
    <section id="team" class="team section">
      <!-- Section Title -->
      <div class="container section-title">
        <h2>Team</h2>
        <p>Meet our talented team members who make it all happen.</p>
      </div>
      <!-- End Section Title -->

      <div class="container">

        <div class="team-slider swiper init-swiper">
          <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 800,
              "autoplay": {
                "delay": 5000
              },
              "slidesPerView": 1,
              "spaceBetween": 30,
              "pagination": {
                "el": ".swiper-pagination",
                "type": "bullets",
                "clickable": true
              },
              "navigation": {
                "nextEl": ".swiper-button-next",
                "prevEl": ".swiper-button-prev"
              },
              "breakpoints": {
                "576": {
                  "slidesPerView": 2
                },
                "992": {
                  "slidesPerView": 3
                },
                "1200": {
                  "slidesPerView": 4
                }
              }
            }
          </script>
          <div class="swiper-wrapper">

            <div class="swiper-slide">
              <div class="team-card">
                <div class="team-image">
                  <img src="assets/img/IMG_0046.JPG" class="img-fluid" alt="" loading="lazy">
                  <div class="team-overlay">
                    <div class="social-links">
                      <a href="#"><i class="bi bi-twitter-x"></i></a>
                      <a href="#"><i class="bi bi-facebook"></i></a>
                      <a href="#"><i class="bi bi-instagram"></i></a>
                      <a href="#"><i class="bi bi-linkedin"></i></a>
                    </div>
                  </div>
                </div>
                <div class="team-content">
                  <h3>Olamide Toheeb</h3>
                  <span>Chief Technology Officer</span>
                  <p>Wakagist is a skilled developer with a knack for solving complex problems and delivering high-quality software solutions.</p>
                </div>
              </div>
              <!-- End Team Card -->
            </div>
            <!-- End slide item -->

            <div class="swiper-slide">
              <div class="team-card">
                <div class="team-image">
                  <img src="assets/img/person/person-f-5.webp" class="img-fluid" alt="" loading="lazy">
                  <div class="team-overlay">
                    <div class="social-links">
                      <a href="#"><i class="bi bi-twitter-x"></i></a>
                      <a href="#"><i class="bi bi-facebook"></i></a>
                      <a href="#"><i class="bi bi-instagram"></i></a>
                      <a href="#"><i class="bi bi-linkedin"></i></a>
                    </div>
                  </div>
                </div>
                <div class="team-content">
                  <h3>Sophia Reynolds</h3>
                  <span>Graphic Designer</span>
                  <p>Wakagist is a talented graphic designer with a keen eye for aesthetics and a passion for visual storytelling.</p>
                </div>
              </div>
              <!-- End Team Card -->
            </div>
            <!-- End slide item -->

            <div class="swiper-slide">
              <div class="team-card">
                <div class="team-image">
                  <img src="assets/img/person/person-m-8.webp" class="img-fluid" alt="" loading="lazy">
                  <div class="team-overlay">
                    <div class="social-links">
                      <a href="#"><i class="bi bi-twitter-x"></i></a>
                      <a href="#"><i class="bi bi-facebook"></i></a>
                      <a href="#"><i class="bi bi-instagram"></i></a>
                      <a href="#"><i class="bi bi-linkedin"></i></a>
                    </div>
                  </div>
                </div>
                <div class="team-content">
                  <h3>Daniel Chen</h3>
                  <span>Digital Marketing</span>
                  <p>Wakagist is a digital marketing expert with a proven track record of driving online growth.</p>
                </div>
              </div>
              <!-- End Team Card -->
            </div>
            <!-- End slide item -->

            <div class="swiper-slide">
              <div class="team-card">
                <div class="team-image">
                  <img src="assets/img/person/person-f-9.webp" class="img-fluid" alt="" loading="lazy">
                  <div class="team-overlay">
                    <div class="social-links">
                      <a href="#"><i class="bi bi-twitter-x"></i></a>
                      <a href="#"><i class="bi bi-facebook"></i></a>
                      <a href="#"><i class="bi bi-instagram"></i></a>
                      <a href="#"><i class="bi bi-linkedin"></i></a>
                    </div>
                  </div>
                </div>
                <div class="team-content">
                  <h3>Olivia Thompson</h3>
                  <span>Lead Developer</span>
                  <p>Wakagist is a skilled developer with a knack for solving complex problems and delivering high-quality software solutions.</p>
                </div>
              </div>
              <!-- End Team Card -->
            </div>
            <!-- End slide item -->

            <div class="swiper-slide">
              <div class="team-card">
                <div class="team-image">
                  <img src="assets/img/person/person-m-12.webp" class="img-fluid" alt="" loading="lazy">
                  <div class="team-overlay">
                    <div class="social-links">
                      <a href="#"><i class="bi bi-twitter-x"></i></a>
                      <a href="#"><i class="bi bi-facebook"></i></a>
                      <a href="#"><i class="bi bi-instagram"></i></a>
                      <a href="#"><i class="bi bi-linkedin"></i></a>
                    </div>
                  </div>
                </div>
                <div class="team-content">
                  <h3>Jason Parker</h3>
                  <span>UI/UX Designer</span>
                  <p>Wakagist is a creative UI/UX designer with a passion for creating user-friendly interfaces.</p>
                </div>
              </div>
              <!-- End Team Card -->
            </div>
            <!-- End slide item -->

          </div>
          <div class="swiper-pagination"></div>
          <div class="swiper-button-prev"></div>
          <div class="swiper-button-next"></div>
        </div>

      </div>

    </section>
    <!-- /Team Section -->

    <!-- Contact Section -->
    <section id="contact" class="contact section">
      <!-- Section Title -->
      <div class="container section-title">
        <h2>Contact</h2>
      </div>
      <!-- End Section Title -->

      <div class="container">
        <div class="contact-main-wrapper">
          <div class="map-wrapper">
            <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d48389.78314118045!2d-74.006138!3d40.710059!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25a22a3bda30d%3A0xb89d1fe6bc499443!2sDowntown%20Conference%20Center!5e0!3m2!1sen!2sus!4v1676961268712!5m2!1sen!2sus" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>

          <div class="contact-content">
            <div class="contact-cards-container">
              <div class="contact-card">
                <div class="icon-box">
                  <i class="bi bi-geo-alt"></i>
                </div>
                <div class="contact-text">
                  <h4>Location</h4>
                  <p>Opposite enyo filling station,danjuma,Akure,ondo state.</p>
                </div>
              </div>

              <div class="contact-card">
                <div class="icon-box">
                  <i class="bi bi-envelope"></i>
                </div>
                <div class="contact-text">
                  <h4>Email</h4>
                  <p>wakagist@gmail.com</p>
                </div>
              </div>

              <div class="contact-card">
                <div class="icon-box">
                  <i class="bi bi-telephone"></i>
                </div>
                <div class="contact-text">
                  <h4>Call</h4>
                  <p>+2348132508147</p>
                </div>
              </div>

              <div class="contact-card">
                <div class="icon-box">
                  <i class="bi bi-clock"></i>
                </div>
                <div class="contact-text">
                  <h4>Open Hours</h4>
                  <p>Monday-Saturday: 9AM - 6PM</p>
                  <p>Sunday:12pm-5pm</p>
                </div>
              </div>
            </div>
             <?php
            //connect tp DB
            //include_once("config.php");
            if(isset($_POST["submit"])){
              $name=$_POST["name"];
              $email=$_POST["email"];
              $subject=$_POST["subject"];
              $message=$_POST["message"];
              {
                mysqli_query($connect,"INSERT into newsletter (`name`,`email`,`subject`,`message`)VALUES('$name','$email','$subject','$message');");
              }
            }
            ?>
            <div class="contact-form-container">
              <h3>Get Started</h3>
              <form method="post" action="<?php echo $_SERVER["PHP_SELF"];?>">
                <div class="row">
                  <div class="col-md-6 form-group">
                    <input type="text" name="name" class="form-control" id="name" placeholder="Your Name" required="">
                  </div>
                  <div class="col-md-6 form-group mt-3 mt-md-0">
                    <input type="email" class="form-control" name="email" id="email" placeholder="Your Email" required="">
                  </div>
                </div>
                <div class="form-group mt-3">
                  <input type="text" class="form-control" name="subject" id="subject" placeholder="Subject" required="">
                </div>
                <div class="form-group mt-3">
                  <textarea class="form-control" name="message" rows="5" placeholder="Message" required=""></textarea>
                </div>

                <div class="my-3">
                  <div class="loading">Loading</div>
                  <div class="error-message"></div>
                  <div class="sent-message">Your message has been sent. Thank you!</div>
                </div>

                <div class="form-submit">
                  <button type="submit">submit</button>
                  <div class="social-links">
                    <a href="#"><i class="bi bi-twitter"></i></a>
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-linkedin"></i></a>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- /Contact Section -->

  </main>

  <footer id="footer" class="footer position-relative dark-background">

    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-5 col-md-12 footer-about">
          <a href="index.html" class="logo d-flex align-items-center">
            <span class="sitename">Wakagist</span>
          </a>
          <p>We provide top-notch web development services to help you establish a strong online presence.</p>
          <div class="social-links d-flex mt-4">
            <a href=""><i class="bi bi-twitter-x"></i></a>
            <a href=""><i class="bi bi-facebook"></i></a>
            <a href=""><i class="bi bi-instagram"></i></a>
            <a href=""><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

        <div class="col-lg-2 col-6 footer-links">
          <h4>Useful Links</h4>
          <ul>
            <li><a href="#">Home</a></li>
            <li><a href="#">About us</a></li>
            <li><a href="#">Services</a></li>
            <li><a href="#">Terms of service</a></li>
            <li><a href="#">Privacy policy</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-6 footer-links">
          <h4>Our Services</h4>
          <ul>
            <li><a href="#">Cyber Security</a></li>
            <li><a href="#">Web Development</a></li>
            <li><a href="#">SEO</a></li>
            <li><a href="#">Marketing</a></li>
            <li><a href="#">Graphic Design</a></li>
          </ul>
        </div>

        <div class="col-lg-3 col-md-12 footer-contact text-center text-md-start">
          <h4>Contact Us</h4>
          <p>Opposite enyo filling station,</p>
          <p>Akure,  535022</p>
          <p>Ondo States</p>
          <p class="mt-4"><strong>Phone:</strong> <span>+2348132508147</span></p>
          <p><strong>Email:</strong> <span>wakagist@gmail.com</span></p>
        </div>

      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">Wakagist</strong> <span>All Rights Reserved</span></p>
      <div class="credits">
        Designed by <a href="https://wakagist.com/" style="color: #ffd700;">Wakagist</a>
      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader">
    <div></div>
    <div></div>
    <div></div>
    <div></div>
  </div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>