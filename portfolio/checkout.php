<?php

  session_start();
  
  include_once("pdoconfig.php");

  $email = $_SESSION['email'];
  
  // Check if user has data in DOB column
  $firstname = "";
  $sql = $con->prepare("SELECT firstname FROM users WHERE email = :email LIMIT 1");
  $sql->execute(array('email' => $email));
  if($sql->rowCount() > 0){
  $row = $sql->fetch(PDO::FETCH_ASSOC);
  if ($row['firstname']==$firstname){
    // CALL MODAL HERE IF ORDER HAS BEEN PAID FOR
    header("location:completesignup");
    exit();
  }else{
    header("location:dashboard");
    exit();
  } 
  }


?>