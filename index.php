<?php 

session_start();

// on login screen, redirect to dashboard if already logged in
if(isset($_SESSION['email'])){
    header("location:../portfolio/dashboard");
}

?>

<!doctype html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="images/favicon.ico"/>
    <link rel="icon" type="image/png" sizes="16x16" href="images/favicon-16x16.png">
    <link rel="icon" type="image/png" sizes="32x32" href="images/favicon-32x32.png">
    <title>Best Free Forex Trading School | Signals and Strategies</title>
    <meta name="description" content="Join the biggest forex trading community and learn proven strategies from experienced trading coaches. Best forex signals, live streams and education. Try for free.">
    <meta property="og:title" content="Best Free Forex Trading School | Signals and Strategies">
    <meta property="og:description" content="Join the biggest forex trading community and learn proven strategies from experienced trading coaches. Best forex signals, live streams and education. Try for free.">
    <meta property="og:type" content="website">
    <meta property="og:image" content="https://www.renaizzanceforextradingacademy.com/images/logo.png">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Forex Signals - Best Forex Trading Signals and Strategies">
    <meta name="twitter:description" content="Join the biggest forex trading community and learn proven strategies from experienced trading coaches. Best forex signals, live streams and education. Try for free.">
    <meta name="twitter:image" content="https://www.renaizzanceforextradingacademy.com/images/logo.png">
    <link rel="canonical" href="https://www.renaizzanceforextradingacademy.com/"/>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,400i,600,700|Raleway:300,400,400i,500,500i,700,800,900" rel="stylesheet">
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/animate.css/animate.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  
  <!-- pages styles -->
  <link rel="stylesheet" as="style" href="https://d2dqy7n9gbes77.cloudfront.net/load/css/3428/scss/home.css">
    
  <!-- font icons -->
  <link rel="stylesheet" as="style" href="https://d2dqy7n9gbes77.cloudfront.net/load/fonts/font-icons/3428/styles.css">
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">
  
  <style>

    .btn-secondary{
        background-color: #CFB53B !important;
        border-radius: 200px;
        height:40px;
    }
    
    .btn-secondary:hover, .btn-secondary:active{
        background-color: #C5B358 !important;
    }
  </style>
</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="fixed-top d-flex align-items-center">
    <div class="container d-flex justify-content-between">

      <div class="logo">
        <h1><a href="index"><span>R</span>enaizzancefxtrading</a></h1>
        <!-- Uncomment below if you prefer to use an image logo -->
        <!-- <a href="index"><img src="assets/img/logo.png" alt="" class="img-fluid"></a>-->
      </div>

      <nav id="navbar" class="navbar">
        <ul>
          <li><a class="nav-link scrollto active" href="#hero">Home</a></li>
          <li><a class="nav-link scrollto" href="#about">About</a></li>
          <li><a class="nav-link scrollto" href="#services">Services</a></li>
          <li class="dropdown"><a href="#"><span>Trading Community</span> <i class="bi bi-chevron-down"></i></a>
            <ul>
              <!--class="nav-link scrollto" will make #navlink href not to show in website link-->
              <li><a href="#pricing" class="nav-link scrollto">Mentorship Plan</a></li>
              <li><a href="#testimonials" class="nav-link scrollto">Testimonial</a></li>
              <li><a href="#faq" class="nav-link scrollto">FAQs</a></li>
            </ul>
          </li>
          <li class="dropdown"><a href="#strategies"><span>Free Tools</span> <i class="bi bi-chevron-down"></i></a>
            <ul>
              <li><a href="#strategies" class="nav-link scrollto">Trading Strategies</a></li>
              <!--<li><a href="#calculator">Lot Size Calculator</a></li>-->
            </ul>
          </li>
          <li><a class="nav-link scrollto" href="#contact">Contact</a></li>
          <li class="dropdown"><a href="#"><span>Join us</span> <i class="bi bi-chevron-down"></i></a>
            <ul>
              <li><a href="access/signup">Sign up</a></li>
              <li><a href="access/login">Login</a></li>
            </ul>
          </li>
        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- .navbar -->

    </div>
  </header><!-- End Header -->

  <!-- ======= hero Section ======= -->
  <section id="hero">
    <div class="hero-container">
      <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">

        <ol id="hero-carousel-indicators" class="carousel-indicators"></ol>

        <div class="carousel-inner" role="listbox">

          <div class="carousel-item active" style="background-image: url(assets/img/hero-carousel/1.jpg)">
            <div class="carousel-container">
              <div class="container">
                <h2 class="animate__animated animate__fadeInDown">Renaizzance Forex Trading Academy</h2>
                <p class="animate__animated animate__fadeInUp">Getting trading signals alone is not enough.</p>
                <a href="#about" class="btn-get-started scrollto animate__animated animate__fadeInUp">Get Started</a>
              </div>
            </div>
          </div>

          <div class="carousel-item" style="background-image: url(assets/img/hero-carousel/2.jpg)">
            <div class="carousel-container">
              <div class="container">
                <h2 class="animate__animated animate__fadeInDown">Read and forecast the markets</h2>
                <p class="animate__animated animate__fadeInUp">Pathway to Mastering the Art of Profitable Fx Trading.</p>
                <a href="#about" class="btn-get-started scrollto animate__animated animate__fadeInUp">Get Started</a>
              </div>
            </div>
          </div>

          <div class="carousel-item" style="background-image: url(assets/img/hero-carousel/3.jpg)">
            <div class="carousel-container">
              <div class="container">
                <h2 class="animate__animated animate__fadeInDown">Milk the markets with Renaizzance</h2>
                <p class="animate__animated animate__fadeInUp">Discover how to find trade opportunities and manage risk.</p>
                <a href="#about" class="btn-get-started scrollto animate__animated animate__fadeInUp">Get Started</a>
              </div>
            </div>
          </div>

        </div>

        <a class="carousel-control-prev" href="#heroCarousel" role="button" data-bs-slide="prev">
          <span class="carousel-control-prev-icon bi bi-chevron-left" aria-hidden="true"></span>
        </a>

        <a class="carousel-control-next" href="#heroCarousel" role="button" data-bs-slide="next">
          <span class="carousel-control-next-icon bi bi-chevron-right" aria-hidden="true"></span>
        </a>

      </div>
    </div>
  </section><!-- End Hero Section -->

  <main id="main">

    <!-- ======= About Section ======= -->
    <div id="about" class="about-area area-padding">
      <div class="container">
        <div class="row">
          <div class="col-md-12 col-sm-12 col-xs-12">                                    
            <h4 class="title text-center">
                Trusted by over 7,000 Forex Traders worldwide<br/>Renaizzance Forex Trading Academy - now it's your turn
            </h4>
            <div class="section-headline text-center">
              <h2><span class="text-gold" style="color:#D3B442">Renaizzance</span> forex trading academy</h2>
            </div>
          </div>
        </div>
        <div class="row">
          <!-- single-well start-->
          <div class="col-md-6 col-sm-6 col-xs-12">
            <div class="well-left">
              <div class="single-well">
                 <img src="images/signals.png" alt="forex traders, live stream" width="531" height="363" style="pointer-events:none">
              </div>
            </div>
          </div>
          <!-- single-well end-->
          <div class="col-md-6 col-sm-6 col-xs-12">
            <div class="well-middle">
              <div class="single-well">
                  <h4 class="sec-head">Milk the markets with us like a pro</h4>
                <p>
                  If you are serious about Forex, you need more than just signals. 
                  Elevate your forex trading skills with our mentorship programme.
                </p>
                <ul>
                  <li>
                    <i class="bi bi-check"></i> Learn and receive market analysis with our mentorship programme
                  </li>
                  <li>
                    <i class="bi bi-check"></i> Review Forex pairs in real-time from well-seasoned Forex trading coaches
                  </li>
                  <li>
                    <i class="bi bi-check"></i> Share your own trade ideas with other traders inside of the Trading Room
                  </li>
                  <li>
                    <i class="bi bi-check"></i> Learn how to read and interpret different types of charts (line, bar, and candlestick charts)
                  </li>
                  <li>
                    <i class="bi bi-check"></i> Learn how to choose a reputable broker and understand the importance of regulatory compliance
                  </li>
                  <li>
                    <i class="bi bi-check"></i> Access a wealth of resources including ebooks, articles, and other tools on forex trading
                  </li>
                  <li>
                    <i class="bi bi-check"></i> Understand technical indicators (moving averages, Bollinger Bands, RSI, MACD, etc.)
                  </li>
                  <li>
                    <i class="bi bi-check"></i> Learn about risk/reward ratios, position sizing, and portfolio management to protect your capital
                  </li>
                </ul>
              </div>
            </div>
          </div>
          <!-- End col-->
        </div>
      </div>
    </div><!-- End About Section -->

    <!-- ======= Services Section ======= -->
    <div id="services" class="services-area area-padding">
      <div class="container">
        <div class="row">
          <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="section-headline services-head text-center">
              <h2>Our Services</h2>
            </div>
          </div>
        </div>
        <div class="row text-center">
          <!-- Start Left services -->
          <div class="col-md-4 col-sm-4 col-xs-12">
            <div class="about-move">
              <div class="services-details">
                <div class="single-services">
                  <a class="services-icon" href="#">
                    <i class="bi bi-briefcase"></i>
                  </a>
                  <h4>Educational Courses</h4>
                  <p>
                     Introduction to forex trading, covering the basics of the forex market, terminology, and foundational concepts.
                  </p>
                </div>
              </div>
              <!-- end about-details -->
            </div>
          </div>
          <div class="col-md-4 col-sm-4 col-xs-12">
            <div class="about-move">
              <div class="services-details">
                <div class="single-services">
                  <a class="services-icon" href="#">
                    <i class="bi bi-card-checklist"></i>
                  </a>
                  <h4>Online Seminars/Webinars</h4>
                  <p>
                    Virtual classes covering various aspects of forex trading, often featuring guest speakers and experts.
                  </p>
                </div>
              </div>
              <!-- end about-details -->
            </div>
          </div>
          <div class="col-md-4 col-sm-4 col-xs-12">
            <!-- end col-md-4 -->
            <div class=" about-move">
              <div class="services-details">
                <div class="single-services">
                  <a class="services-icon" href="#">
                    <i class="bi bi-bar-chart"></i>
                  </a>
                  <h4>Mentorship and Coaching</h4>
                  <p>
                    Personalized and collaborative sessions where traders can learn from mentors and each other.
                  </p>
                </div>
              </div>
              <!-- end about-details -->
            </div>
          </div>
          <div class="col-md-4 col-sm-4 col-xs-12">
            <!-- end col-md-4 -->
            <div class=" about-move">
              <div class="services-details">
                <div class="single-services">
                  <a class="services-icon" href="#">
                    <i class="bi bi-binoculars"></i>
                  </a>
                  <h4>Simulated Trading Environments</h4>
                  <p>
                    <b>Demo Accounts:</b> Practice trading with virtual money to apply theoretical knowledge without financial risk.
                  </p>
                </div>
              </div>
              <!-- end about-details -->
            </div>
          </div>
          <!-- End Left services -->
          <div class="col-md-4 col-sm-4 col-xs-12">
            <!-- end col-md-4 -->
            <div class=" about-move">
              <div class="services-details">
                <div class="single-services">
                  <a class="services-icon" href="#">
                    <i class="bi bi-brightness-high"></i>
                  </a>
                  <h4>Technical and Fundamental Analysis Training</h4>
                  <p>
                    Training on how to read and interpret various types of charts and technical indicators.
                  </p>
                </div>
              </div>
              <!-- end about-details -->
            </div>
          </div>
          <!-- End Left services -->
          <div class="col-md-4 col-sm-4 col-xs-12">
            <!-- end col-md-4 -->
            <div class=" about-move">
              <div class="services-details">
                <div class="single-services">
                  <a class="services-icon" href="#">
                    <i class="bi bi-calendar4-week"></i>
                  </a>
                  <h4>Risk Management Techniques</h4>
                  <p>
                    Lessons on money management, position sizing, and preserving trading capital.
                  </p>
                </div>
              </div>
              <!-- end about-details -->
            </div>
          </div>
        </div>
      </div>
    </div><!-- End Services Section -->
    
          <!-- trading tools section -->
            <section class="container columns-grid bigger-md pt-lg-7 pt-4">
                <div>
                    <h2 class="h3 text-center text-lg-left">
                        Let our <span class="text-gold" style="color:#D3B442">powerful tools</span>
                        optimise your trading
                    </h2>
                    <p class="font-size-1_25 mt-1 text-center text-lg-left">Our premium proprietary Forex tools can take your trading to the next level.</p>
                    <div class="d-flex font-size-1_15 font-weight-semibold mt-2">
                        <p class="h6 font-weight-normal font-size-1_15">
                            <span class="font-weight-bold">Risk Manager EA</span>
                            - Monitor your trading account with this easy-to-use EA tool.
                        </p>
                    </div>
                    <div class="d-flex font-size-1_15 font-weight-semibold mt-2">
                        <p class="h6 font-weight-normal font-size-1_15">
                            <span class="font-weight-bold">Momentum Meter</span>
                            - An incredibly useful tool that will allow you to see the strength of currencies.
                        </p>
                    </div>
                    <div class="d-flex align-items-center font-size-1_15 font-weight-semibold mt-2">
                        <p class="h6 font-weight-normal font-size-1_15">
                            <span class="font-weight-bold">Naked Trading EA</span>
                            - A brilliantly simple but powerful tool. Identify opportunities in the markets and be notified in real-time.
                        </p>
                    </div>
                    <div class="d-flex align-items-center font-size-1_15 font-weight-semibold mt-2">
                        <p class="h6 font-weight-normal font-size-1_15">
                            <span class="font-weight-bold">Support & Resistance EA</span>
                            - Take away the guesswork with our custom-built tool. Know exactly where to draw your key areas of supply & demand.
                        </p>
                    </div>
                </div>
            </section>
            <!-- END trading tools section -->

    <!-- ======= Pricing Section ======= -->
    <div id="pricing" class="pricing-area area-padding">
      <div class="container">
        <div class="row">
          <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="section-headline text-center">
              <!--<h2>Pricing Table</h2>-->
                <h2 class="text-center">
                
                    What's becoming a <span class="text-gold" style="color:#D3B442">confident Forex trader</span>
                    worth to you?
                    <p class="h5 font-weight-normal text-center" style="margin-top:20px">This is an investment in yourself and your future</p>
                </h2>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4 col-sm-4 col-xs-12">
            <div class="pri_table_list">
              <h3>Beginners Plan <br /> <span>$300 / month</span></h3>
              <ol>
                <li class="check"><i class="bi bi-check"></i><span>Trading room access</span></li>
                <li class="check"><i class="bi bi-check"></i><span>Full Access to Training videos</span></li>
                <li class="check"><i class="bi bi-check"></i><span>Daily live trading sessions</span></li>
                <li class="check"><i class="bi bi-check"></i><span>Free trade signals (Bonus)</span></li>
                <li class="check"><i class="bi bi-check"></i><span>Weekly hot-pick analysis</span></li>
                <li class="check"><i class="bi bi-check"></i><span>Real-time global news stream</span></li>
                <li class="check"><i class="bi bi-check"></i><span>Live interactive workshops</span></li>
                <li class="check"><i class="bi bi-check"></i><span>Access to pro trading tools</span></li>
                <li class="check"><i class="bi bi-x"></i><span>Exclusive brokerage access</span></li>
                <li class="check"><i class="bi bi-x"></i><span>Direction from trading coaches</span></li>
                <li class="check"><i class="bi bi-x"></i><span>Direct Line to trading coaches</span></li>
              </ol>
              <center><a href="https://wa.me/+2348065009657?text=Hello, I am ready to start with 3-day trial for Beginners Mentorship Plan." 
              target="_blank" class="btn btn-secondary mb-3 w-50">Start 3-day trial</a></center>
            </div>
          </div>
          <div class="col-md-4 col-sm-4 col-xs-12">
            <div class="pri_table_list">
              <h3>Intermediatel Plan<br /> <span>$400 / month</span></h3>
              <ol>
                <li class="check"><i class="bi bi-check"></i><span>Trading room access</span></li>
                <li class="check"><i class="bi bi-check"></i><span>Full Access to Training videos</span></li>
                <li class="check"><i class="bi bi-check"></i><span>Daily live trading sessions</span></li>
                <li class="check"><i class="bi bi-check"></i><span>Free trade signals (Bonus)</span></li>
                <li class="check"><i class="bi bi-check"></i><span>Weekly hot-pick analysis</span></li>
                <li class="check"><i class="bi bi-check"></i><span>Real-time global news stream</span></li>
                <li class="check"><i class="bi bi-check"></i><span>Live interactive workshops</span></li>
                <li class="check"><i class="bi bi-check"></i><span>Access to pro trading tools</span></li>
                <li class="check"><i class="bi bi-check"></i><span>Exclusive brokerage access</span></li>
                <li class="check"><i class="bi bi-check"></i><span>Direction from trading coaches</span></li>
                <li class="check"><i class="bi bi-x"></i><span>Direct Line to trading coaches</span></li>
              </ol>
              <center><a href="https://wa.me/+2348065009657?text=Hello, I am ready to start with 3-day trial for Intermediate mentorship Plan."
              target="_blank" class="btn btn-secondary mb-3 w-50">Start 3-day trial</a></center>
            </div>
          </div>
          <div class="col-md-4 col-sm-4 col-xs-12">
            <div class="pri_table_list active">
              <span class="saleon">top sale</span>
              <h3>Advanced plan <br /> <span>$500 / month</span></h3>
              <ol>
                <li class="check"><i class="bi bi-check"></i><span>Trading room access</span></li>
                <li class="check"><i class="bi bi-check"></i><span>Full Access to Training videos</span></li>
                <li class="check"><i class="bi bi-check"></i><span>Daily live trading sessions</span></li>
                <li class="check"><i class="bi bi-check"></i><span>Free trade signals (Bonus)</span></li>
                <li class="check"><i class="bi bi-check"></i><span>Weekly hot-pick analysis</span></li>
                <li class="check"><i class="bi bi-check"></i><span>Real-time global news stream</span></li>
                <li class="check"><i class="bi bi-check"></i><span>Live interactive workshops</span></li>
                <li class="check"><i class="bi bi-check"></i><span>Access to pro trading tools</span></li>
                <li class="check"><i class="bi bi-check"></i><span>Exclusive brokerage access</span></li>
                <li class="check"><i class="bi bi-check"></i><span>Direction from trading coaches</span></li>
                <li class="check"><i class="bi bi-check"></i><span>Direct Line to trading coaches</span></li>
              </ol>
              <center><a href="https://wa.me/+2348065009657?text=Hello, I am ready to start with 3-day trial for Advanced Mentorship Plan." 
              target="_blank" class="btn btn-secondary mb-3 w-50">Start 3-day trial</a></center>
              <!--<button>sign up now</button>-->
            </div>
          </div>
        </div>
      </div>
    </div><!-- End Pricing Section -->

    <!-- ======= Testimonials Section ======= -->
    <div id="testimonials" class="testimonials">
      <div class="container">
        <div class="testimonials-slider swiper">
          <div class="swiper-wrapper">

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="images/testimonials/default.png" class="testimonial-img" alt="">
                <h3>Louis Kabir</h3>
                <h4>2022-03-04</h4>
                <p>
                  <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                  I like the mentorship programmes they do. They are very informative and is a great learning to partake.
                  <i class="bx bxs-quote-alt-right quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="images/testimonials/omotola.png" class="testimonial-img" alt="Linda">
                <h3>Linda Omotola</h3>
                <h4>2023-09-23</h4>
                <p>
                  <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                  The platform provides detailed information, explaining broad and technical concepts with 24/7 customer support.
                  <i class="bx bxs-quote-alt-right quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="images/testimonials/tizi.png" class="testimonial-img" alt="" style="pointer-events:none">
                <h3>Tizi Prince</h3>
                <h4>CEO Vibeclip</h4>
                <p>
                  <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                  <b>In his words:</b> I'm sending special thanks to Renaizzanceforextradingacademy for helping me understand the market. Teaching in depth with high level of expertise.
                  <i class="bx bxs-quote-alt-right quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="images/testimonials/anne.png" class="testimonial-img" alt="">
                <h3>Tshivhula Anne</h3>
                <h4>2021-06-13</h4>
                <p>
                  <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                  Renaizzanceforextradingacademy is sure a platform to recommend. Their strategies are best in the market.
                  <i class="bx bxs-quote-alt-right quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="images/testimonials/makata.png" class="testimonial-img" alt="">
                <h3>Adekunle Makata</h3>
                <h4>2020-12-02</h4>
                <p>
                  <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                  Starting my forex journey with Renaizzance Forex Trading Academy has been a game changer for me, all thanks to Mr Moses.
                  <i class="bx bxs-quote-alt-right quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

          </div>
          <div class="swiper-pagination"></div>
        </div>

      </div>
    </div><!-- End Testimonials Section -->

    <!-- ======= Blog Section ======= -->
    <div id="strategies" class="strategies-area">
      <div class="blog-inner area-padding">
        <div class="blog-overly"></div>
        <div class="container ">
          <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
              <div class="section-headline text-center">
                <h2>A Strategy For Every Type of Trading</h2>
              </div>
            </div>
          </div>
          <div class="row">
            <!-- Start Left Blog -->
            <div class="col-md-4 col-sm-4 col-xs-12">
              <div class="single-blog">
                <div class="single-blog-img">
                  <a href="javascript:void()">
                    <img src="images/price-action-trading-strategy.png" alt="Price Action Trading Strategy" style="pointer-events:none">
                  </a>
                </div>
                <div class="blog-meta">
                  <span class="comments-type">
                    <i class="fa fa-comment-o"></i>
                    <a href="javascript:void()">Over 2,000 traders</a>
                  </span>
                  <span class="date-type">
                    <i class="fa fa-calendar"></i>2023 - <script>document.write(new Date().getFullYear());</script>
                  </span>
                </div>
                <div class="blog-text">
                  <h4>
                    <a href="javascript:void()">Price action trading</a>
                  </h4>
                  <p>
                    Price action trading involves the study of historical prices to formulate technical trading strategies. 
                    Price action can be used as a stand-alone technique or in conjunction with an indicator. Fundamentals 
                    are seldom used; however, it is not unheard of to incorporate economic events as a substantiating factor. 
                    There are several other strategies that fall within the price action strategy.
                  </p>
                </div>
                <span>
                  <a href="access/signup" class="ready-btn">Discover more strategies</a>
                </span>
              </div>
              <!-- Start single blog -->
            </div>
            <!-- End Left Blog-->
            <!-- Start Left Blog -->
            <div class="col-md-4 col-sm-4 col-xs-12">
              <div class="single-blog">
                <div class="single-blog-img">
                  <a href="javascript:void()">
                    <img src="images/range-trading-strategy.png" alt="Range trading strategy" style="pointer-events:none">
                  </a>
                </div>
                <div class="blog-meta">
                  <span class="comments-type">
                    <i class="fa fa-comment-o"></i>
                    <a href="javascript:void()">Over 3,000 traders</a>
                  </span>
                  <span class="date-type">
                    <i class="fa fa-calendar"></i>2022 - <script>document.write(new Date().getFullYear());</script>
                  </span>
                </div>
                <div class="blog-text">
                  <h4>
                    <a href="javascript:void()">Range trading strategy</a>
                  </h4>
                  <p>
                    Range trading includes identifying support and resistance points whereby traders will place trades around these key levels. This strategy works well in market without significant volatility and no discernible trend. Technical analysis is the primary tool used with this strategy.
                  </p>
                </div>
                <span>
                  <a href="access/signup" class="ready-btn">Discover more strategies</a>
                </span>
              </div>
              <!-- Start single blog -->
            </div>
            <!-- End Left Blog-->
            <!-- Start Right Blog-->
            <div class="col-md-4 col-sm-4 col-xs-12">
              <div class="single-blog">
                <div class="single-blog-img">
                  <a href="javascript:void()">
                    <img src="images/trend-trading-strategy.png" alt="Trend Trading Strategy.png" style="pointer-events:none">
                  </a>
                </div>
                <div class="blog-meta">
                  <span class="comments-type">
                    <i class="fa fa-comment-o"></i>
                    <a href="javascript:void()">Over 6,000 traders</a>
                  </span>
                  <span class="date-type">
                    <i class="fa fa-calendar"></i>2024 - <script>document.write(new Date().getFullYear());</script>
                  </span>
                </div>
                <div class="blog-text">
                  <h4>
                    <a href="javascript:void()">Trend trading strategy</a>
                  </h4>
                  <p>
                     Trend trading is a simple forex strategy used by many traders of all experience levels. 
                     Trend trading attempts to yield positive returns by exploiting a markets directional momentum.
                     <br><b>Length of trade and Entry/Exit points</b> are considered the primary factors in this 
                     type of trading.
                  </p> 
                </div>
                <span>
                  <a href="access/signup" class="ready-btn">Discover more strategies</a>
                </span>
              </div>
            </div>
            <!-- End Right Blog-->
          </div>
        </div>
      </div>
    </div><!-- End Blog Section -->

    <!-- ======= Suscribe Section ======= -->
    <div class="suscribe-area">
      <div class="container">
        <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs=12">
            <div class="suscribe-text text-center">
              <h3>One community <span class="text-gold" style="color:#D3B442">over a million trading ideas shared</span></h3>
              <a class="sus-btn" href="https://wa.me/+2348065009657?text=Hello, I want to join your free trading room.">Get Started</a>
            </div>
          </div>
        </div>
      </div>
    </div><!-- End Suscribe Section -->

    <!-- ======= Contact Section ======= -->
    <div id="contact" class="contact-area">
      <div class="contact-inner area-padding">
        <div class="contact-overly"></div>
        <div class="container ">
          <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
              <div class="section-headline text-center">
                <h2>Contact us</h2>
              </div>
            </div>
          </div>
          <div class="row">
            <!-- Start contact icon column -->
            <div class="col-md-4">
              <div class="contact-icon text-center">
                <div class="single-icon">
                  <i class="bi bi-phone"></i>
                  <p>
                    Call: +2348065009657<br>
                    <span>Monday-Friday (9am-5pm)</span>
                  </p>
                </div>
              </div>
            </div>
            <!-- Start contact icon column -->
            <div class="col-md-4">
              <div class="contact-icon text-center">
                <div class="single-icon">
                  <i class="bi bi-envelope"></i>
                  <p>
                    Email: renaizzancepips@gmail.com<br>
                    <span>Web: renaizzanceforextradingacademy.com</span>
                  </p>
                </div>
              </div>
            </div>
            <!-- Start contact icon column -->
            <div class="col-md-4">
              <div class="contact-icon text-center">
                <div class="single-icon">
                  <i class="bi bi-whatsapp"></i>
                  <p>
                    <a href="https://wa.me/+2348065009657?text=Hello, I want to join your free trading room." target="_blank">https://wa.me/+2348065009657</a><br>
                  </p>
                </div>
              </div>
            </div>
          </div>
          <div class="row">

            <!-- Start Google Map -->
            <!--<div class="col-md-6">-->
              <!-- Start Map -->
              <!--<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d22864.11283411948!2d-73.96468908098944!3d40.630720240038435!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c24fa5d33f083b%3A0xc80b8f06e177fe62!2sNew+York%2C+NY%2C+USA!5e0!3m2!1sen!2sbg!4v1540447494452" width="100%" height="380" frameborder="0" style="border:0" allowfullscreen></iframe>-->
              <!-- End Map -->
            <!--</div>-->
            <!-- End Google Map -->

            <!-- Start  contact -->
            <!--<div class="col-md-6">
              <div class="form contact-form">
                <form action="forms/contact.php" method="post" role="form" class="php-email-form">
                  <div class="form-group">
                    <input type="text" name="name" class="form-control" id="name" placeholder="Your Name" required>
                  </div>
                  <div class="form-group mt-3">
                    <input type="email" class="form-control" name="email" id="email" placeholder="Your Email" required>
                  </div>
                  <div class="form-group mt-3">
                    <input type="text" class="form-control" name="subject" id="subject" placeholder="Subject" required>
                  </div>
                  <div class="form-group mt-3">
                    <textarea class="form-control" name="message" rows="5" placeholder="Message" required></textarea>
                  </div>
                  <div class="my-3">
                    <div class="loading">Loading</div>
                    <div class="error-message"></div>
                    <div class="sent-message">Your message has been sent. Thank you!</div>
                  </div>
                  <div class="text-center"><button type="submit">Send Message</button></div>
                </form>
              </div>
            </div>-->
            <!-- End Left contact -->
          </div>
        </div>
      </div>
    </div><!-- End Contact Section -->

  </main><!-- End #main -->
  
              <!-- contact bottom -->
            <div class="bg-light">
            <div id="faq" class="container">
            <br>
            <h2 class="text-center d-block" style="margin-bottom:20px">Frequently Asked Questions</h2>
            <div class="accordion" id="accordionExample">
              <div class="accordion-item">
                <h2 class="accordion-header" id="headingOne">
                  <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                    <p>How do I get started with Renaizzanceforextradingacademy.com?</p>
                  </button>
                </h2>
                <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                  <div class="accordion-body">
                    Click the <strong>'free trial'</strong> button above and set up your account. Thereafter, join any of the mentorship plan.
                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <h2 class="accordion-header" id="headingTwo">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                    <p>I've paid for the mentorship, what's next?</p>
                  </button>
                </h2>
                <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                  <div class="accordion-body">
                    We're excited to have you in the mentorship! After your payment, watch your inbox for an email titled "Your Renaizzanceforextradingacademy order has been received." 
                    In this email, you'll find all the access links to the mentorship course and groups: WhatsApp (for three, six and twelve months) or Telegram (for one month). But if 
                    you don't see it within an hour of your payment, don't worry. Simply forward your proof of payment and registered email address to us via live chat or contact us page, 
                    and our team will assist you promptly.
                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <h2 class="accordion-header" id="headingThree">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                    <p>Who is Renaizzanceforextradingacademy.com for?</p>
                  </button>
                </h2>
                <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                  <div class="accordion-body">
                     We're for traders that are tired of trading alone, and want to be part of a community; to get direction from experienced trading coaches so they can refine their trading performance. Remember, we offer so much more than just trading signals and if you're looking for signals only, then we're probably not the right place for you; signals alone will not make you a successful trader.
                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <h2 class="accordion-header" id="headingFour">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                    <p>Is it a lifetime mentorship?</p>
                  </button>
                </h2>
                <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                  <div class="accordion-body">
                     No, it is not. Our mentorship is subscription-based. We offer monthly, three-month and six-month mentorship subscriptions that can be renewed upon expiration.
                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <h2 class="accordion-header" id="headingFive">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                    <p>Which broker do you recommend?</p>
                  </button>
                </h2>
                <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                  <div class="accordion-body">
                     Our recommended broker is <a href="https://track.deriv.com/_yvfr4VhPgylBMfcXPt5VjGNd7ZgqdRLk/1/">Deriv.com</a>
                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <h2 class="accordion-header" id="headingSix">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                    <p>Do you provide Forex signals?</p>
                  </button>
                </h2>
                <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                  <div class="accordion-body">
                     Despite our name, we are not a pure forex signals provider. We are very transparent and tell all of our traders that using forex signals alone is not 
                     enough to make you a consistently successful trader. Our community shares its best forex signals and trade ideas - and you will get trading alerts every 
                     day as the free forex signals are published. You can also share your best forex signals for community feedback, so you can take your trade with confidence. 
                     Signals providers in recent years have exploded in presence on social media, but please make sure if you are looking for forex signal services that you do 
                     your due diligence.
                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <h2 class="accordion-header" id="headingSeven">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
                    <p>What's inside the Forex Signals trading community/room?</p>
                  </button>
                </h2>
                <div id="collapseSeven" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                  <div class="accordion-body">
                    Our trading community has thousands of traders, and every day, at any given time, hundreds of traders are active and helping each other. 
                    We have four experienced trading coaches that live stream throughout the day, share trade bias, help you evaluate your own trades, discuss 
                    opportunities in the markets, educate you on trading strategies, and much more.
                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <h2 class="accordion-header" id="headingEight">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEight" aria-expanded="false" aria-controls="collapseEight">
                    <p>How do you become a successful trader?</p>
                  </button>
                </h2>
                <div id="collapseEight" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                  <div class="accordion-body">
                    Discipline. Focus. Hard-work. Dedication. Patience. Realistic expectations. Also, control of your trading mindset and strategy takes you on the right path.
                    Find a trading strategy that suits your trading style and then, stick to it. If you don't stick to a trading strategy and plan, you will most likely end up in the cycle of doom.
                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <h2 class="accordion-header" id="headingNine">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNine" aria-expanded="false" aria-controls="collapseNine">
                    <p>Why is my own strategy not delivering results?</p>
                  </button>
                </h2>
                <div id="collapseNine" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                  <div class="accordion-body">
                    We see the same thing time and time again; traders that end up in the cycle of doom, don't backtest and simply burn through trading strategies. Based on research, we've found that traders tend to fail 
                    for a number of reasons but the most common is lack of discipline. When you have found a strategy
                    that suits your style of trading, stick to it! Set rules, print your strategy rules off, and follow them! No matter how hard it is, do not let your emotions get in the way and control your forex trades.
                    Inside the trading room, we have a number of strategies we can educate you on.
                  </div>
                </div>
              </div>
            </div>
         </div>

  <!-- ======= Footer ======= -->
  <footer>
    <div class="footer-area">
      <div class="container">
        <div class="row">
          <div class="col-md-4">
            <div class="footer-content">
              <div class="footer-head">
                <div class="footer-logo">
                  <h2>Renaizzancefx</h2>
                </div>

                <p>We foster a trading community where high quality signals, trading resources and tools are shared for free. Signup or contact us to get started.</p>
                <div class="footer-icons">
                  <ul>
                    <li>
                      <a href="https://www.facebook.com/renaizzancepips?mibextid=ZbWKwL" target="_blank"><i class="bi bi-facebook"></i></a>
                    </li>
                    <li>
                      <a href="https://x.com/Renaizzance_pip" target="_blank"><i class="bi bi-twitter"></i></a>
                    </li>
                    <li>
                      <a href="https://www.instagram.com/renaizzance_pips/" target="_blank"><i class="bi bi-instagram"></i></a>
                    </li>
                    <li>
                      <a href="https://wa.me/+2348065009657?text=Hello, I am ready to start with 3-day trial for Beginners Mentorship Plan." 
                      target="_blank"><i class="bi bi-whatsapp"></i></a>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
          <!-- end single footer -->
          <div class="col-md-4">
            <div class="footer-content">
              <div class="footer-head">
                <h4>information</h4>
                <p>
                  Do you have a question, idea or suggestion? Feel free to contact us.
                  </p>
                <div class="footer-contacts">
                  <p><span>Tel:</span> +2348065009657</p>
                  <p><span>Email:</span> renaizzancepips@gmail.com</p>
                  <p><span>Working Hours:</span> 9am-5pm</p>
                </div>
              </div>
            </div>
          </div>
          <!-- end single footer -->
          <div class="col-md-4">
            <div class="footer-content">
              <div class="footer-head">
                <h4>Renaizzancefxtrading</h4>
                <div class="flicker-img">
                  <a href="#"><img src="images/services.png" alt="Renaizzanceforextradingacademy flier" style="pointer-events: none;"></a>
                  <a href="#"><img src="images/mentors/moses.jpg" alt="Mr Moses" style="pointer-events: none;"></a>
                  <a href="#"><img src="images/nobg.png" alt="" style="pointer-events: none;"></a>
                  <!--<a href="#"><img src="assets/img/portfolio/4.jpg" alt=""></a>
                  <a href="#"><img src="assets/img/portfolio/5.jpg" alt=""></a>
                  <a href="#"><img src="assets/img/portfolio/6.jpg" alt=""></a>-->
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="footer-area-bottom">
      <div class="container">
        <div class="row">
          <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="copyright text-center">
              <p>
                &copy; <script>document.write(new Date().getFullYear());</script> <strong>Renaizzanceforextradingacademy</strong> | All Rights Reserved 
              </p>
            </div>
            <div class="credits">
              <span style="color:#000000">Designed by</span> <a href="vibeclipdevelopers.com">Vibeclip Developers</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </footer><!-- End  Footer -->

  <!--<div id="preloader"></div>-->
  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

</body>
</html>