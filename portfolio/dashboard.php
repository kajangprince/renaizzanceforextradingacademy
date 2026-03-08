<?php
session_start();
if(!isset($_SESSION['email'])){
   header("location:../access/login");
}
?>


<?php 

function escape($string){
   return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

?>

<?php $email = $_SESSION['email']; ?>

<!doctype html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="/images/favicon.ico"/>
    <link rel="icon" type="image/png" sizes="16x16" href="/images/favicon-16x16.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/images/favicon-32x32.png">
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
  <link href="/assets/vendor/animate.css/animate.min.css" rel="stylesheet">
  <link href="/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  
  <!-- pages styles -->
  <link rel="stylesheet" as="style" href="https://d2dqy7n9gbes77.cloudfront.net/load/css/3428/scss/home.css">
    
  <!-- font icons -->
  <link rel="stylesheet" as="style" href="https://d2dqy7n9gbes77.cloudfront.net/load/fonts/font-icons/3428/styles.css">
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

  <!-- Template Main CSS File -->
  <link href="/assets/css/style.css" rel="stylesheet">
  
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
        <!-- <a href="index"><img src="/assets/img/logo.png" alt="" class="img-fluid"></a>-->
      </div>

      <nav id="navbar" class="navbar">
        <ul>
          <li><a class="nav-link scrollto active" href="#hero">Home</a></li>
          <!--<li><a class="nav-link scrollto" href="#about">About</a></li>
          <li><a class="nav-link scrollto" href="#services">Services</a></li>
          <li class="dropdown"><a href="#"><span>Trading Community</span> <i class="bi bi-chevron-down"></i></a>
            <ul>
              <li><a href="#pricing" class="nav-link scrollto">Mentorship Plan</a></li>
              <li><a href="#testimonials" class="nav-link scrollto">Testimonial</a></li>
              <li><a href="#faq" class="nav-link scrollto">FAQs</a></li>
            </ul>
          </li>
          <li class="dropdown"><a href="#strategies"><span>Free Tools</span> <i class="bi bi-chevron-down"></i></a>
            <ul>
              <li><a href="#strategies" class="nav-link scrollto">Trading Strategies</a></li>
            </ul>
          </li>
          <li><a class="nav-link scrollto" href="#contact">Contact</a></li> -->
          <li><a href="logout">Logout</a></li>
          <!--<li class="dropdown"><a href="#"><span>Join us</span> <i class="bi bi-chevron-down"></i></a>
            <ul>
              <li><a href="logout">Logout</a></li>
            </ul>
          </li>-->
        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- .navbar -->

    </div>
  </header><!-- End Header -->


  <main id="main" style="margin-top:100px;">

        <?php
        
        $email = $_SESSION['email']; 
				
        include_once("pdoconfig.php");

        // $email = $_SESSION['email'];

        $stmt = $con->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(array('email' => $email));
        while($row = $stmt->fetch(PDO::FETCH_ASSOC))
        {
        $Validate_id = $row['id'];
        $id = escape($Validate_id);

        $Validate_firstname = $row['firstname'];	
        $firstname = escape($Validate_firstname);

        $Validate_surname = $row['lastname'];	
        $surname = escape($Validate_surname);

        $Validate_email = $row['email'];	
        $email = escape($Validate_email);
        
        }

        ?>

        
   <!-- JS Auto dismiss alert box after 6 seconds -->
   <script>
      const alert = document.getElementById('alert');
      setTimeout(() => {
         $('#alert').alert('close')
      }, 6000)
   </script>
  
    <!-- ======= Pricing Section ======= -->
    <div id="pricing" class="pricing-area area-padding" style="margin-top:-50px">
      <div class="container">
        <div class="row">
          <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="section-headline text-center">
              <!--<h2>Pricing Table</h2>-->
                <!-- SHOW registeration SUCCESSFUL MESSAGE -->
                <?php $registerationsuccessfulmsg = array("successfullyregistered=true" => 
                "<div class='alert alert-success' id='alert'><strong>SUCCESS!</strong> You have completed your registration.</div>" );                        
                if(isset($_GET['registerationSuccessful'])) echo $registerationsuccessfulmsg[$_GET['reason']]; ?>
                <h5 class="text-center">
                    Welcome back, <span class="text-gold" style="color:#D3B442;text-transform:capitalize"><?php echo "$firstname"; ?></span>
                    <p class="h5 font-weight-normal text-center" style="margin-top:20px">This is an investment in yourself and your future</p>
                </h5>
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
                      <a href="#"><i class="bi bi-facebook"></i></a>
                    </li>
                    <li>
                      <a href="#"><i class="bi bi-twitter"></i></a>
                    </li>
                    <li>
                      <a href="#"><i class="bi bi-instagram"></i></a>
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
                  <a href="#"><img src="/images/services.png" alt="Renaizzanceforextradingacademy flier" style="pointer-events: none;"></a>
                  <a href="#"><img src="/images/mentors/moses.jpg" alt="Mr Moses" style="pointer-events: none;"></a>
                  <a href="#"><img src="/images/nobg.png" alt="" style="pointer-events: none;"></a>
                  <!--<a href="#"><img src="/assets/img/portfolio/4.jpg" alt=""></a>
                  <a href="#"><img src="/assets/img/portfolio/5.jpg" alt=""></a>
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