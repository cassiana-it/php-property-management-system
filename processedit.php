<?php
require 'connect.php';

if(isset($_POST['submit']))
{
  $propertyid=$_POST['propertyid'];
  $address=mysqli_real_escape_string($link,$_POST["address1"]);
  $town=mysqli_real_escape_string($link,$_POST["town"]);
  $county=mysqli_real_escape_string($link,$_POST["county"]);
  $price=mysqli_real_escape_string($link,$_POST['price']);
  $bedrooms=mysqli_real_escape_string($link,$_POST['bedrooms']);
  $shortdescription=mysqli_real_escape_string($link,$_POST["shortdescription"]);
  $longdesc=mysqli_real_escape_string($link,$_POST["longdescription"]);
  $vendor_email=$_POST["vendor_email"];
  $categoryid=$_POST["categoryid"];
  $image=mysqli_real_escape_string($link,$_POST['image']);
  
  $sql= "UPDATE property SET address1='$address', town='$town', county='$county', price='$price', bedrooms='$bedrooms', shortdescription='$shortdescription', longdescription='$longdesc', vendor_email='$vendor_email', categoryid='$categoryid', image='$image' WHERE propertyid=$propertyid";

  if (mysqli_query( $link, $sql))
  {
    header("Location: http://localhost/property/manageproperties.php");
    exit;
  }
  else 
 {
  echo "Could not update property";
}
}
mysqli_close($link);
?>