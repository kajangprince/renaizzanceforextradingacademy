<?php

$con = mysqli_connect("localhost","vibecets_renaizzanceforextrading","Alabastar08160$") or die ("could not connect to the server");
mysqli_select_db($con,"vibecets_renaizzanceforextradingacademy") or die ("that database is not found!");

// Check connection
if (!$con) {
  die("Connection failed: " . mysqli_connect_error());
}

?>