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
    <title>Renaizzance Privacy Policy</title>
    <meta name="description" content="This is the privacy policy governing your use of Renaizzance Forex Trading Academy">
    <meta property="og:title" content="Renaizzance Privacy Policy">
    <meta property="og:description" content="This is the privacy policy governing your use of Renaizzance Forex Trading Academy">
    <meta property="og:type" content="website">
    <meta property="og:image" content="https://www.renaizzanceforextradingacademy.com/images/logo.png">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Renaizzance Privacy Policy">
    <meta name="twitter:description" content="This is the privacy policy governing your use of Renaizzance Forex Trading Academy">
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
          <li><a class="nav-link scrollto active" href="index#hero">Home</a></li>
          <li><a class="nav-link scrollto" href="index#about">About</a></li>
          <li><a class="nav-link scrollto" href="index#services">Services</a></li>
          <li class="dropdown"><a href="#"><span>Trading Community</span> <i class="bi bi-chevron-down"></i></a>
            <ul>
              <!--class="nav-link scrollto" will make #navlink href not to show in website link-->
              <li><a href="index#pricing" class="nav-link scrollto">Mentorship Plan</a></li>
              <li><a href="index#testimonials" class="nav-link scrollto">Testimonial</a></li>
              <li><a href="index#faq" class="nav-link scrollto">FAQs</a></li>
            </ul>
          </li>
          <li class="dropdown"><a href="#strategies"><span>Free Tools</span> <i class="bi bi-chevron-down"></i></a>
            <ul>
              <li><a href="#strategies" class="nav-link scrollto">Trading Strategies</a></li>
              <!--<li><a href="#calculator">Lot Size Calculator</a></li>-->
            </ul>
          </li>
          <li><a class="nav-link scrollto" href="index#contact">Contact</a></li>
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


    <!-- contact bottom -->
    <div id="terms-page-area-margin-top">
    <div class="terms-page-area">
        <div class="container">
            <br>
            <h2 class="text-center d-block" style="margin-top: 100px">PRIVACY POLICY</h2>
            <br>
            <div class="row">
                <div class="col-lg-6">
                    <div class="terms-form">
                        <h3><span>Legal information</span> </h3>
                        <p>Please read all legal information carefully. Whether you are a visitor of the site or a registered user, your access to and use of 
                            the Renaizzanceforextradingacademy.com services are conditioned by the information contained herein. If you disagree with these terms, do not access or
                             use the website.
                           
                        <h3><span>Information Collection and Use</span></h3>
                        
                            <p> For a better experience while using our Service, we may require you to provide us with certain personally identifiable information, including but not 
                            limited to your name, email address, phone number, and country of residence. The information that we collect will be used to contact or identify you.</p>
                                 
                        <h3><span>Cookies</span></h3>
                        
                            <p> Cookies are files with a small amount of data that is commonly used as an anonymous unique identifier. These are sent to your browser from the website 
                            that you visit and are stored on your computer's hard drive.</p>
                            
                            <p>Our website uses these "cookies" to collect information and to improve our Service. You have the option to either accept or refuse these cookies and know 
                            when a cookie is being sent to your computer. If you choose to refuse our cookies, you may not be able to use some portions of our Service.</p>
                            
                        <h3><span>Third-party Disclosure</span></h3>
                        
                            <p>We do not sell, trade, or otherwise transfer to outside parties your personally identifiable information unless we provide users with advance notice. 
                            This does not include website hosting partners and other parties who assist us in operating our website, conducting our business, or serving our users, 
                            so long as those parties agree to keep this information confidential. We may also release information when it's release is appropriate to comply with the 
                            law, enforce our site policies, or protect ours or others' rights, property or safety. However, non-personally identifiable visitor information may be 
                            provided to other parties for marketing, advertising, or other uses.</p>
                            
                        <h3><span>How Do We Use Your Information?</span></h3>
                        
                            <p> We may use the information we collect from you when you register, make a purchase, sign up for our newsletter, respond to a survey or marketing communication, 
                            surf the website, or use certain other website features in the following ways:<br>
                            To quickly process your transactions.
                            To send periodic emails regarding your order or other products and services.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="terms-page-info">    
                        <h3><span>Links to Other Sites</span></h3>                   
                        <p>Our Service may contain links to other sites. If you click on a third-party link, you will be directed to that site. Note that these external sites are not 
                        operated by us. Therefore, we strongly advise you to review the Privacy Policy of these websites. We have no control over, and assume no responsibility for the 
                        content, privacy policies, or practices of any third-party sites or services.</p>
                        
                        <h3><span>Children's Privacy</span></h3>                   
                        <p>Our Services do not address anyone under the age of 13. We do not knowingly collect personal identifiable information from children under 13. In the case we 
                        discover that a child under 13 has provided us with personal information, we immediately delete this from our servers. If you are a parent or guardian and you 
                        are aware that your child has provided us with personal information, please contact us so that we will be able to take necessary actions.</p>
                        
                        <p>Except where necessary in order to view the information on this website on your browser, or as permitted under Hong Kong law or these terms and conditions, no 
                        information or content on this website may be reproduced, adapted, uploaded to a third party, linked to, framed, performed in public, distributed or transmitted 
                        in any form by any process without our specific written consent.</p>
                        
                        <h3><span>Changes to This Privacy Policy</span></h3>
                        <p>We may update our Privacy Policy from time to time. Thus, we advise you to review this page periodically for any changes. We will notify you of any changes by 
                        posting the new Privacy Policy on this page. These changes are effective immediately after they are posted on this page.</p>
                    
                </div>
            </div>
        </div>
    </div>
</div> <!-- closing of terms-page-area-margin-top div-->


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