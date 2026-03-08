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
    <link rel="shortcut icon" href="https://renaizzanceforextradingacademy.com/images/favicon.ico"/>
    <link rel="icon" type="image/png" sizes="16x16" href="https://renaizzanceforextradingacademy.com/images/favicon-16x16.png">
    <link rel="icon" type="image/png" sizes="32x32" href="https://renaizzanceforextradingacademy.com/images/favicon-32x32.png">
    <title>Renaizzanceforextradingacademy Login</title>
    <meta name="description" content="Login to access the biggest forex trading community and learn proven strategies from experienced trading coaches. Best forex signals, live streams and education. Try for free.">
    <meta property="og:title" content="Renaizzanceforextradingacademy Login">
    <meta property="og:description" content="Login to access the biggest forex trading community and learn proven strategies from experienced trading coaches. Best forex signals, live streams and education. Try for free.">
    <meta property="og:type" content="website">
    <meta property="og:image" content="https://www.renaizzanceforextradingacademy.com/images/logo.png">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Renaizzanceforextradingacademy Login">
    <meta name="twitter:description" content="Login to access the biggest forex trading community and learn proven strategies from experienced trading coaches. Best forex signals, live streams and education. Try for free.">
    <meta name="twitter:image" content="https://www.renaizzanceforextradingacademy.com/images/logo.png">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,400i,600,700|Raleway:300,400,400i,500,500i,700,800,900" rel="stylesheet">
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

  <!-- Vendor CSS Files -->
  <link href="https://renaizzanceforextradingacademy.com/assets/vendor/animate.css/animate.min.css" rel="stylesheet">
  <link href="https://renaizzanceforextradingacademy.com/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://renaizzanceforextradingacademy.com/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  
</head>

<body>

<script>
function validateForm(){
var email,password,output = true;
	
email = document.frmChange.email;
password = document.frmChange.password;

if(!email.value){
   email.focus();
   document.getElementById("email").innerHTML = "<span class='' color:red'>Email cannot be empty</span>";
   output = false;
}
if(!password.value){
   password.focus();
   document.getElementById("password").innerHTML = "<span class='' color:red'>Password cannot be empty</span>";
   output = false;
}
return output;
}
</script>  

<section class="vh-100" style="background-color: #D3B442;">
  <div class="container py-5 h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col col-xl-10">
        <div class="card" style="border-radius: 1rem;">
          <div class="row g-0">
            <div class="col-md-6 col-lg-5 d-none d-md-block">
              <img src="/images/lady-with-cup.png" alt="login form" class="img-fluid" style="border-radius: 1rem 0 0 1rem;" />
            </div>
            <div class="col-md-6 col-lg-7 d-flex align-items-center">
              <div class="card-body p-4 p-lg-5 text-black">

                <form method="POST" action="validation" name="frmChange" onSubmit="return validateForm()">
                  <div class="d-flex align-items-center mb-3 pb-1">
                    <i class="fas fa-cubes fa-2x" style="color: #D3B442;"></i>
                    <img src="/images/logo.png" alt="Renaizzance Forex Trading Academy logo" width="50" height="50">
                    <span class="fw-normal" style="letter-spacing: 1px;"><b>RENAIZZANCEfx</b></span>
                  </div>

                  <h5 class="fw-normal mb-3 pb-3" style="letter-spacing: 1px;">Sign into your account</h5>
                
                <!-- SHOW registeration SUCCESSFUL MESSAGE -->
                <?php $registerationsuccessfulmsg = array("successfullyregistered=true" => 
                "<div class='alert alert-success' id='alert'><strong>Verify!</strong> Help us verify your email, a link has been sent to you.</div>" );                        
                if(isset($_GET['registerationSuccessful'])) echo $registerationsuccessfulmsg[$_GET['reason']]; ?>
                
                <!--<form method="POST" class="register-form" name="frmChange" onSubmit="return validateForm()" id="login-form">-->
                <?php $reason = array("wrong_logincredentials=true" => "<div class='alert alert-danger' id='alert'>
                wrong email or password!</div>"); 
                if(isset($_GET['loginFailed'])) echo $reason[$_GET['reason']]; ?>
                
                <?php $reason = array("deactivatedaccount=true" => "<div class='alert alert-danger'>Account deactivated! Contact support via live chat.</div>"); 
                if(isset($_GET['loginFailed'])) echo $reason[$_GET['reason']]; ?>

                  <div data-mdb-input-init class="form-outline mb-4">
                    <span id="email" style='color:red' class="required"></span>
                    <input type="email" class="form-control form-control-lg" name="email"/>
                    <label class="form-label" for="form2Example17">Email address</label>
                  </div>

                  <div data-mdb-input-init class="form-outline mb-4">
                    <span id="password" style='color:red' class="required"></span>
                    <input type="password" class="form-control form-control-lg" name="password" />
                    <label class="form-label" for="form2Example27">Password</label>
                  </div>

                  <div class="pt-1 mb-4">
                    <button type="submit" name="login" data-mdb-button-init data-mdb-ripple-init class="btn btn-dark btn-lg btn-block">Login</button>
                  </div>

                  <a class="small text-muted" href="forgot-password">Forgot password?</a>
                  <p class="mb-5 pb-lg-2" style="color: #393f81;">Don't have an account? <a href="signup"
                      style="color: #393f81;">Register here</a></p>
                  <a href="/terms-of-service" class="small text-muted">Terms of use</a>
                  <a href="/privacy-policy" class="small text-muted">Privacy policy</a>
                </form>

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

</body>
</html>