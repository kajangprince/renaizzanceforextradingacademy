<?php 

error_reporting(0);

include("config.php");

if(isset($_GET["vkey"])){
	
$vkey = $_GET["vkey"];	

mysqli_real_escape_string($con,$vkey);

$sql = mysqli_query($con,"SELECT is_verified,verification_code FROM users WHERE is_verified = '0' AND verification_code = '$vkey' LIMIT 1");
$row = mysqli_num_rows($sql);
if($row == 1){
$update = mysqli_query($con,"UPDATE users SET is_verified='1' WHERE verification_code='$vkey' LIMIT 1");
if($update){
 $message = "<div class='alert alert-success'style='color:green'>Email Verified</div>";	
 $img = "<img src='images/verification.png' alt='Verification' width='100' class='img-fluid' >";	
}else{
 echo "<div class='alert alert-danger'>Failed to confirm email. <br/> 
 Please ensure you clicked on the rightful email confirmation link.</div>";			
}
}else{
	$errormessage = "<div class='alert alert-info' style='font-size:20px'>An error occured while trying to verify your email</div>";
}
}else{
	header("location:index");	
}

?>

<!-- meta tags and other links --> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, shrink-to-fit=no, user-scalable=no">
	<meta name="handheldfriendly" content="yes">
    <link rel="apple-touch-icon" sizes="180x180" href="https://kubyters.com/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="https://kubyters.com/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="https://kubyters.com/favicon-16x16.png">
    <meta name="theme-color" content="#000"/> <!-- black -->
    <link rel="shortcut icon" href="https://kubyters.com/images/favicon.png">
    <link rel="shortcut icon" type="image/png" href="assets/images/favicon.png">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.0/css/all.css" integrity="sha384-lZN37f5QGtY3VHgisS14W3ExzMWZxybE1SJSEsQp9S+oqd12jhcu+A56Ebc1zFSJ" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Kubyters Email Verification</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="favicon.ico" />

  </head>

  <body>
  <!-- Content -->

    <!--Under Maintenance -->
    <div class="container-xxl container-p-y" style="text-align:center;margin-top:200px">
      <div class="misc-wrapper">
        <h2 class="mb-2 mx-2"><?php if(isset($message)){ echo $message; } ?></h2>
        <h2 class="mb-2 mx-2" style="color:red"><?php if(isset($errormessage)){ echo $errormessage; } ?></h2>
        <!--<a href="index.html" class="btn btn-primary">Back to home</a>-->
        <div class="mt-4">
         <?php if(isset($img)){ echo $img; } ?>
        </div>
      </div>
    </div>
    <!-- /Under Maintenance -->

  </body>
</html>
