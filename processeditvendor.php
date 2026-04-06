<?php
require 'connect.php';

if(isset($_POST['submit']))
{

  $vendor_email=$_POST['vendor_email'];
  $vendor_firstname=mysqli_real_escape_string($link,$_POST['vendor_firstname']);
  $vendor_surname=mysqli_real_escape_string($link,$_POST['vendor_surname']);
  $vendor_phone=mysqli_real_escape_string($link,$_POST["vendor_phone"]);
  
  $sql= "UPDATE vendor SET vendor_firstname='$vendor_firstname', vendor_surname='$vendor_surname', vendor_phone='$vendor_phone' WHERE vendor_email='$vendor_email'";

  if (mysqli_query( $link, $sql))
  {
    header("Location: http://localhost/property/managevendor.php");
    exit;
  }
  else 
 {
  echo "Could not update vendor";
}
}
mysqli_close($link);
?>
