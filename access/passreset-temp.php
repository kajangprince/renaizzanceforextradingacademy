<?php

include("pdoconfig.php");

if(isset($_POST['update'])){
    
    $resettoken = $_GET['resettoken'];

    if(empty($_POST['password'])){
        $passtooshortmessage = "<center><p style='color:red;font-size:14px'>New Password and Confirm Password must be more than 6 characters</p></center>";
    }else{
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    }
    
    if ($_POST["password"] !== $_POST["cpassword"]) {
        $mismatchedpasswordmessage = "<center><p style='color:red;font-size:14px'>Password Mismatched</p></center>";
    }else{
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    }

     if(strlen($_POST['password'])<6){
    	$passtooshortmessage = "<center><p style='color:red;font-size:14px'>New Password and Confirm Password must be more than 6 characters</p></center>";
     }else{
         $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
     }
    
    if ($_POST["password"] === $_POST["cpassword"]) {
        
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        
        //GRANT ACCESS IF CURRENT PASSWORD MATCHES WITH OLD PASSWORD IN DB
    	$changepassword = "UPDATE users SET password = :password WHERE resettoken = :resettoken LIMIT 1";
    	$stmt1 = $con->prepare($changepassword);
    	$stmt1->bindParam(":password",$password);
    	$stmt1->bindParam(":resettoken",$resettoken);
    	$stmt1->execute();
    	
    	$empty_resettoken = NULL;
    	$updateresettoken = "UPDATE users SET resettoken = :empty_resettoken WHERE resettoken = :resettoken LIMIT 1";
    	$stmt2 = $con->prepare($updateresettoken);
    	$stmt2->bindParam(":empty_resettoken",$empty_resettoken);
    	$stmt2->bindParam(":resettoken",$resettoken);
    	$stmt2->execute();

        $success = "<div class='alert alert-success' id='successalert'><center>Password Reset Completed <a href='login'>Login</a></center></div>";
        
    }else{
        
       $failed = "<center><p style='color:red;font-size:14px'>Unknown Error Occured</p></center>";
    }
    }

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="https://renaizzanceforextradingacademy.com/images/favicon.ico"/>
    <link rel="icon" type="image/png" sizes="16x16" href="https://renaizzanceforextradingacademy.com/images/favicon-16x16.png">
    <link rel="icon" type="image/png" sizes="32x32" href="https://renaizzanceforextradingacademy.com/images/favicon-32x32.png">
    <title>Change password</title>
    <meta property="og:image" content="https://www.renaizzanceforextradingacademy.com/images/logo.png">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,400i,600,700|Raleway:300,400,400i,500,500i,700,800,900" rel="stylesheet">
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

  <!-- Vendor CSS Files -->
  <link href="https://renaizzanceforextradingacademy.com/assets/vendor/animate.css/animate.min.css" rel="stylesheet">
  <link href="https://renaizzanceforextradingacademy.com/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://renaizzanceforextradingacademy.com/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  
</head>

<body>
    
<!-- JS Auto dismiss alert box after 6 seconds -->
<script>
  const alert = document.getElementById('successalert');
  setTimeout(() => {
     $('#alert').alert('close')
  }, 6000)
</script>

<script>
function validateForm() {
var password,cpassword,output = true;

password = document.frmChange.password;
cpassword = document.frmChange.cpassword;

if(!password.value) {
	password.focus();
	document.getElementById("password").innerHTML = "<span class='' style='color:red; font-size:13px'>Password cannot be empty</span>";
	output = false;
}
else if(!cpassword.value) {
	cpassword.focus();
	document.getElementById("cpassword").innerHTML = "<span class='' style='color:red; font-size:13px'>Confirm password cannot be empty</span>";
	output = false;
}
if(password.value != cpassword.value) {
	password.value="";
	cpassword.value="";
	password.focus();
	document.getElementById("cpassword").innerHTML = "<span class='' style='color:red; font-size:13px'>Cpassword does not match with your password</span>";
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
              <img src="/images/padlock-with-keys.png" alt="login form" class="img-fluid" style="border-radius: 1rem 0 0 1rem;" style="pointer-events:none"/>
            </div>
            <div class="col-md-6 col-lg-7 d-flex align-items-center">
              <div class="card-body p-4 p-lg-5 text-black">

                <form method="POST" action="" name="frmChange" onSubmit="return validateForm()">
                  <div class="d-flex align-items-center mb-3 pb-1">
                    <h5 class="fw-normal" style="letter-spacing: 1px;"><b>Change Password</b></h5>
                  </div>

                  <h6 class="fw-normal mb-3 pb-3" style="letter-spacing: 1px;">Please provide your new password in below field</h6>
                  
					  <!-- pass too short error message -->
                      <?php if(isset($passtooshortmessage)){ echo $passtooshortmessage; }else{ echo "";} ?>
						
					  <!-- Password Reset Completed Msg -->
                      <?php if(isset($success)){ echo $success; }else{ echo "";} ?>
						
					  <!-- Unknown Error Msg -->
                      <?php if(isset($failed)){ echo $failed; }else{ echo "";} ?>   
                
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
                    <span id="password" class="required"></span>
                    <input type="password" class="form-control form-control-lg" name="password" minlength="6"/>
                    <label class="form-label" for="form2Example27">Password</label>
                  </div>

                  <div data-mdb-input-init class="form-outline mb-4">
                    <span id="cpassword" class="required"></span>
                    <input type="password" class="form-control form-control-lg" name="cpassword" minlength="6"/>
                    <label class="form-label" for="form2Example27">Confirm Password</label>
                  </div>

                  <div class="pt-1 mb-4">
                    <button type="submit" name="update" data-mdb-button-init data-mdb-ripple-init class="btn btn-dark btn-lg btn-block">Update</button>
                  </div>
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