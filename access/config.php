<?php

$con = mysqli_connect("localhost","u788658072_renaizzancefx","Alabastar08160$") or die ("could not connect to the server");
mysqli_select_db($con,"u788658072_renaizzancefxacademy") or die ("that database is not found!");

// Check connection
if (!$con) {
  die("Connection failed: " . mysqli_connect_error());
}

?>
