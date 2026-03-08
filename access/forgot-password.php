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
var email,output = true;
	
email = document.frmChange.email;

if(!email.value){
   email.focus();
   document.getElementById("email").innerHTML = "<span class='' color:red'>Email cannot be empty</span>";
   output = false;
}
return output;
}
</script>  

	  <?php

      //error_reporting(0);

      include("config.php");

      //This code runs if the form has been submitted
      if (isset($_POST['submit']))
      {
      
      // check for valid email address
      $email = mysqli_real_escape_string($con,$_POST['email']);
      if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
          $invalid_email = "<div class='' style='font-size:15px;color:red;font-family:monospace;'></div>";
      }
      
      // checks if the email is in use
      $check = mysqli_query($con,"SELECT email FROM users WHERE email = '$email' LIMIT 1");
      $check2 =$check->num_rows;

      mysqli_real_escape_string($con,$email);
      
      //if the name exists it gives an error
      if ($check2 == 0) {
        $errormsg = "<div class='' style='font-size:15px;color:green;font-family:monospace;'>You will receive a reset link if this email exist in our system.</div>";
      }else{
        //$successmsg = "<div class='' style='font-size:15px;color:green;font-family:monospace;'>A reset link has been sent to $email</div>";
        $resettoken = substr(md5(uniqid(rand(),1)),3,30);
        $pass = ($resettoken); //encrypted version for database entry
        //insert resettoken code to db column 
        $insert = mysqli_query($con,"UPDATE users SET resettoken = '$resettoken' WHERE email = '$email' LIMIT 1"); 
            
        $email = "$email";
        $body = "<!DOCTYPE html>
        <head>
        <meta charset='utf-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1'>
        <title>Password Reset Instructions</title>
        <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css' rel='stylesheet'>
        <script type='text/javascript' src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js'></script>
        <meta http-equiv='Content-Type' content='text/html; charset=utf-8' /> 
        <meta name='viewport' content='width=device-width, initial-scale=1'> 
        <meta http-equiv='X-UA-Compatible' content='IE=edge' /> 
        <style type='text/css'> 
            @media screen { 
            @font-face { 
            font-family: 'Lato'; 
            font-style: normal; 
            font-weight: 400; 
            src: local('Lato Regular'), local('Lato-Regular'),
            url(https://fonts.gstatic.com/s/lato/v11/qIIYRU-oROkIk8vfvxw6QvesZW2xOQ-xsNqO47m55DA.woff) 
            format('woff'); } @font-face { font-family: 'Lato'; font-style: normal; font-weight: 700; 
            src: local('Lato Bold'), local('Lato-Bold'), 
            url(https://fonts.gstatic.com/s/lato/v11/qdgUG4U09HnJwhYI-uK18wLUuEpTyoUstqEm5AMlJo4.woff) 
            format('woff'); } @font-face { font-family: 'Lato'; font-style: italic; font-weight: 400; 
            src: local('Lato Italic'), local('Lato-Italic'),
            url(https://fonts.gstatic.com/s/lato/v11/RYyZNoeFgb0l7W3Vu1aSWOvvDin1pK8aKteLpeZ5c0A.woff) 
            format('woff'); } @font-face { font-family: 'Lato'; font-style: italic; font-weight: 700; 
            src: local('Lato Bold Italic'), local('Lato-BoldItalic'), 
            url(https://fonts.gstatic.com/s/lato/v11/HkF_qI1x_noxlxhrhMQYELO3LdcAZYWl9Si6vvxL-qU.woff) format('woff'); } }                
        
            ::-webkit-scrollbar {
              width: 8px;
            }

            ::-webkit-scrollbar-track {
              background: #f1f1f1; 
            }
        
            ::-webkit-scrollbar-thumb {
              background: #888; 
            }
        
            ::-webkit-scrollbar-thumb:hover {
              background: #555; 
            } 
        </style>
        </head>
        
        <body className='snippet-body' style='background-color: #F8F9FD; margin: 0 !important; padding: 0 !important;'> <!-- HIDDEN PREHEADER TEXT -->  
          <table border='0' cellpadding='0' cellspacing='0' width='100%'> <!-- LOGO --> 
          <tr> <td bgcolor='#F8F9FD' align='center'> 
          <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'> 
          
          <tr> <td align='center'> </td> </tr> 
          
          </table> </td> </tr> <tr> <td bgcolor='#F8F9FD' align='center' style='padding: 0px 10px 0px 10px;'> 
          <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'> 
          <tr> <td bgcolor='#F8F9FD' align='center' valign='top' style='padding: 40px 20px 20px 20px; border-radius: 4px 4px 0px 0px; color: #ffffff; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 48px; font-weight: 400; line-height: 48px;'> 
          <h1 style='font-size: 25px; font-weight: 400; margin: 2;'><br>Reset Password</h1> 
          </td> </tr> </table> </td> </tr> <tr> 
          <td bgcolor='#F8F9FD' align='center' style='padding: 0px 10px 0px 10px;'> <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'> 
          <tr> <td bgcolor='#F8F9FD' align='left' style='padding: 20px 30px 40px 30px; color: #ffffff; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'> 
          <p style='margin: 0;'>To reset your Renaizzancefx password, please click on the below button or link.</p></td> </tr> 
          <tr> <td bgcolor='#F8F9FD' align='left'> <table width='100%' border='0' cellspacing='0' cellpadding='0'> <tr> 
          <td bgcolor='#F8F9FD' align='center' style='padding: 20px 30px 60px 30px;'> 
          <table border='0' cellspacing='0' cellpadding='0'> 
          <tr> <td align='center' style='border-radius: 20px;' bgcolor='#244A95'>
          <a href='https://www.renaizzanceforextradingacademy.com/access/passreset?resettoken=$pass'><span style='font-size: 20px; font-family: Helvetica, Arial, sans-serif; color: #ffffff; text-decoration: none; padding: 15px 25px; border-radius: 20px; border: 1px solid #244A95; display: inline-block;'>Reset Password</span></a></td> </tr>
          <br>https://www.renaizzanceforextradingacademy.com/access/passreset?resettoken=$pass</table> </td> </tr> </table> </td> </tr> 
          <tr> <td bgcolor='#F8F9FD' align='left' style='padding: 0px 30px 20px 30px; color: #ffffff; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'> 
          <p style='margin: 0; font-size: 16px;'>This is an auto-generated email. Please <b>do not</b> reply to this email.</p> </td> </tr> 
          <tr> <td bgcolor='#F8F9FD' align='left' style='padding: 0px 30px 40px 30px; border-radius: 0px 0px 4px 4px; color: #ffffff; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'> 
          <p style='margin: 0;'>Cheers,<br>Renaizzancefx Team</p> </td> </tr> </table> </td> </tr> 
          <tr> <td bgcolor='#F8F9FD' align='center' style='padding: 30px 10px 0px 10px;'> 
          <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'> 
        
        </body>
        </html>";
			$ehead = "MIME-Version: 1.0" . "\r\n";
			$ehead.= "Content-type: text/html; charset=iso-8859-1" . "\r\n";
			$ehead.= "From: Renaizzancefx <support@renaizzanceforextradingacademy.com>\r\n".
					 "Reply-To: noreply@renaizzanceforextradingacademy.com\r\n" .
					 "X-Mailer: PHP/" . phpversion();
			 
			$subj = "Password Reset Instruction";
			$mailsend=mail("$email","$subj","$body","$ehead");

        if($mailsend){
          $successmsg = "<div class='' style='font-size:15px;color:green;font-family:monospace;'>You will receive a reset link if this email exist in our system.</div>";
       }else{
          $systemerrormsg = "<div class='' style='font-size:15px;color:red;font-family:monospace;'>A system error occured.</div>";
       }
      }
      }
  ?>
					    


<section class="vh-100" style="background-color: #D3B442;">
  <div class="container py-5 h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col col-xl-10">
        <div class="card" style="border-radius: 1rem;">
          <div class="row g-0">
            <div class="col-md-6 col-lg-5 d-none d-md-block">
              <img src="/images/padlock-with-keys.png" alt="login form" class="img-fluid" style="border-radius: 1rem 0 0 1rem;" style="pointer-events:none"/>
            </div>
            <div class="col-md-6 col-lg-7 d-flex align-items-center">
              <div class="card-body p-4 p-lg-5 text-black">

                <form method="POST" action="" name="frmChange" onSubmit="return validateForm()">
                  <div class="d-flex align-items-center mb-3 pb-1">
                    <h5 class="fw-normal" style="letter-spacing: 1px;"><b>Reset Password</b></h5>
                  </div>

                  <h6 class="fw-normal mb-3 pb-3" style="letter-spacing: 1px;">Enter your email and we will send you instructions to reset your password</h6>
                  
                      <!-- Not found in db error message -->
                      <?php if(isset($errormsg)){ echo $errormsg; }else{ echo "";} ?>
                
                      <!-- Invalid email message -->
                      <?php if(isset($invalid_email)){ echo $invalid_email; }else{ echo "";} ?>
                      
                      <!-- system error message -->
                      <?php if(isset($systemerrormsg)){ echo $systemerrormsg; }else{ echo "";} ?>
                
                      <!-- success message -->
                      <?php if(isset($successmsg )){ echo $successmsg ; }else{ echo "";} ?>    
                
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

                  <div class="pt-1 mb-4">
                    <button type="submit" name="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-dark btn-lg btn-block">Get reset link</button>
                  </div>

                  <a href="login" class="small text-muted">Login</a>
                  <a href="register" class="small text-muted">Register</a>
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