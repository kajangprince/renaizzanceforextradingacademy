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
    <title>Renaizzance Terms And Conditions</title>
    <meta name="description" content="This is the terms and conditions governing your use of Renaizzance Forex Trading Academy">
    <meta property="og:title" content="Renaizzance Terms And Conditions">
    <meta property="og:description" content="This is the terms and conditions governing your use of Renaizzance Forex Trading Academy">
    <meta property="og:type" content="website">
    <meta property="og:image" content="https://www.renaizzanceforextradingacademy.com/images/logo.png">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Renaizzance Terms And Conditions">
    <meta name="twitter:description" content="This is the terms and conditions governing your use of Renaizzance Forex Trading Academy">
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
          <li class="dropdown"><a href="index#strategies"><span>Free Tools</span> <i class="bi bi-chevron-down"></i></a>
            <ul>
              <li><a href="index#strategies" class="nav-link scrollto">Trading Strategies</a></li>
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


    <!-- contact bottom -->
    <div id="terms-page-area-margin-top">
    <div class="terms-page-area">
        <div class="container">
            <br>
            <h2 class="text-center d-block" style="margin-top: 100px">TERMS & CONDITIONS</h2>
            <br>
            <div class="row">
                <div class="col-lg-6">
                    <div class="terms-form">
                        <h3><span>Legal information</span> </h3>
                        <p>Please read all legal information carefully. Whether you are a visitor of the site or a registered user, your access to and use of 
                            the Renaizzanceforextradingacademy.com services are conditioned by the information contained herein. If you disagree with these terms, do not access or
                             use the website.
                           
                        <h3><span>Interpretation and Definitions</span></h3>
                        
                            <p> The following terminology applies to these Terms and Conditions, Privacy Statement, and Disclaimer Notice and any or all Agreements: 
                            "Client", "You", and "Your" refers to you, the person accessing this website and accepting the Company's terms and conditions. 
                            "The Company", "Ourselves", "We", "Our", and "Us", refers to Renaizzance Forex Trading Academy. "Party", "Parties", or "Us", refers to both the 
                            Client and ourselves, or either the Client or ourselves. All terms refer to the offer, acceptance, and consideration of payment necessary 
                            to undertake the process of our assistance to the Client in the most appropriate manner, whether by formal meetings of a fixed duration, 
                            or any other means, for the express purpose of meeting the Client's needs in respect of provision of the Company's stated services/products, 
                            in accordance with and subject to, prevailing law of Nigeria. Any use of the above terminology or other words in the singular, plural, 
                            capitalization, and/or he/she or they, are taken as interchangeable and therefore as referring to the same.</p>
                                 
                        <h3><span>Products and Services</span></h3>
                        
                            <p> Not all products and services referred to on this website are necessarily provided by us. The identification or use of any third party products, 
                            services, websites or networks is not an endorsement of such products, services or websites or networks. This website may allow you to access websites 
                            and networks provided by persons other than us via a hypertext or other link. We accept no responsibility or liability of any kind in respect of any 
                            materials on any website or network that is not under our direct control. You acknowledge that your access to such other websites or networks via such 
                            a link may require us to provide certain information about you to the proprietor of that website or network. Nothing in this website is intended to be 
                            nor should it be understood by you as being investment advice from or by us.</p>
                            
                        <h3><span>Privacy</span></h3>
                        
                            <p> We will comply with obligations imposed on us by applicable Data Protection legislation. Our Privacy Policy can be found 
                            <a hredf="privacy-policy" style="color:#D3B442">here.</a></p>
                            
                        <h3><span>Confidentiality</span></h3>
                        
                            <p> You acknowledge and agree that any instruction or communication transmitted by you or on your behalf via this website is made at your own risk. 
                            You authorise us to rely and act on, and treat as fully authorised and binding upon you, any instruction given to us that we believe to have been given 
                            by you.</p>
                            
                        <h3><span>Intellectual Property Rights</span></h3>
                        
                            <p> Unless otherwise stated, Renaizzance Forex Trading Academy and/or its licensors own the intellectual property rights for all material on Firepips Forex Academy. 
                            All intellectual property rights are reserved. You may view and/or print pages from https://renaizzanceforextradingacademy.com for your own personal use subject to 
                            restrictions set in these terms and conditions. <b>You must not republish, sell, rent, sub-license, reproduce, duplicate, or copy materials from this website.</b></p>

                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="terms-page-info">    
                        <h3><span>Intellectual Property Rights</span></h3>                   
                        <p>To the maximum extent permitted by law, we will not be liable in any way for any loss or damage suffered by you through use of or access to this website, or our 
                        failure to provide this website. Our liability for negligence, breach of contract or contravention of any law as a result of our failure to provide this website or 
                        any part of it, or for any problems with this website, which cannot be lawfully excluded, is limited, at our option and to the maximum extent permitted by law, to 
                        resupplying this website or any part of it to you, or to paying for the resupply of this website or any part of it to you.</p>
                        <p>Any third party intellectual property used by us in the content of our website should not be interpreted as meaning that the third party owner sponsors, endorses 
                        or is in any way affiliated with us or with our business, nor that they make any representation regarding the advisability of betting on or trading in our products.</p>
                        
                        <h3><span>Governing Law & Jurisdiction</span></h3>                   
                        <p>These terms will be governed by and construed in accordance with the laws of Nigeria, and you submit to the non-exclusive jurisdiction of the state and federal 
                        courts located in Nigeria for the resolution of any disputes.</p>
                        
                        <p>Except where necessary in order to view the information on this website on your browser, or as permitted under Hong Kong law or these terms and conditions, no 
                        information or content on this website may be reproduced, adapted, uploaded to a third party, linked to, framed, performed in public, distributed or transmitted 
                        in any form by any process without our specific written consent.</p>
                        
                        <h3><span>Notices</span></h3>
                        <p>We may send notices to the email address provided to us by you. It is your responsibility to ensure that you notify us of any change to your email address. Any
                        notice sent by us to your email address shall be deemed to have been delivered at the time of sending.</p>
                        
                        <h3><span>Termination</span></h3>
                        <p>We have the right to terminate your use of this website if we determine in our sole discretion that you have breached the terms and conditions.</p>

                        <h3><span>Acceptable Use Policy - Our Trading Room</span></h3>
                        <p>Site moderators reserve the right to refuse, or cancel your subscription without notice and at our discretion.
                        We are dedicated to improving the trading capabilities of our community. Should you negatively impact that pursuit, we reserve the right to delete your 
                        messages and forum posts or impose a temporary ban on your participation. Promotion of 3rd party websites and social media links is only allowed through 
                        express permission given by site moderators. Any complaints about Renaizzance Forex Trading Academy and or any other members inside the community should not be written in the 
                        public community chat. Any feedback should be sent to Renaizzance Forex Trading Academy Whatsapp. Any negative/incorrect/insulting/confidential/service complaints in the 
                        public chat may be deleted and result in the posting member being muted for 24 hours or more. Further breaches may result in membership suspension with 
                        no obligation by Renaizzance Forex Trading Academy to refund the remainder of the membership plan.</p>
                        <p><b>We will revise these terms at any time as it sees fit, and by using this website you are expected to review such terms regularly to ensure you understand all terms and
                        conditions governing the use of this website.</b></p>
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