<?php

include_once("pdoconfig.php");

if(isset($_GET['resettoken'])){
    
    $resettoken = $_GET['resettoken'];
    
    $sql = $con->prepare("SELECT resettoken,email FROM users WHERE resettoken = :resettoken LIMIT 1");
    $sql->execute(array('resettoken' => $resettoken));
    if($sql->rowCount() > 0){
    $row = $sql->fetch(PDO::FETCH_ASSOC);
    if ($row['resettoken']==="$resettoken"){
    
    require_once("passreset-temp.php");
    

}
}else{

echo'
<!DOCTYPE html>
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

<section class="vh-100" style="background-color: #000000;">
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

              		<div class="row text-center">
						<h1 class="title-head" style="color:red">Action Blocked</h1>
						 <p class="info-form">Please follow pass reset instructions, this link has expired.</p>
					</div>

                  <div class="row text-center">
                  <a href="login" class="small text-muted">Login</a>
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
</html>';

}

}else{
       
echo'
<!DOCTYPE html>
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

<section class="vh-100" style="background-color: #000000;">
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

              		<div class="row text-center">
						<h1 class="title-head" style="color:red">Action Blocked</h1>
						 <p class="info-form">Please follow pass reset instructions, this link has expired.</p>
					</div>

                  <div class="row text-center">
                  <a href="login" class="small text-muted">Login</a>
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
</html>';

}

?>