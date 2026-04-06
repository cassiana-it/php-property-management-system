<!DOCTYPE HTML>
<html lang="en">
<head>
  <title>Éire Estates</title>
  <meta charset="utf-8">
  <link rel="stylesheet" href="stylesbs.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

<div class="container-fluid p-0">
<?php include("includes/nav.html");?>
<?php include("includes/banner.php");?>

<section class="p-3 mt-3">
  <div class="container-lg">
    <?php
    require 'connect.php';
    $categoryid= $_GET["categoryid"];
    $sql="SELECT * from property, category WHERE property.categoryid=$categoryid AND category.categoryid=$categoryid";
    $result=mysqli_query($link, $sql);
    if(mysqli_num_rows($result)>0)
    {
      $row=mysqli_fetch_array($result);
      echo "<h4>" . $row["categoryname"] . "</h4>"; 
      echo "<div class='row justify-content-left my-5'>";
      do 
      { 
        $propertyid=$row["propertyid"];
        $image=$row["image"];
        $address=$row["address1"];
        $shortdescription=$row["shortdescription"];
        $price=$row["price"];
        $displayprice=number_format($price);
        echo "<div class='col-lg-3 col-md-4 mb-3'>";
        echo "<div class='card h-100 d-flex flex-column'>"; 
        echo "<img src='$image' class='card-img-top' width='100' height='250' alt='Property at " . htmlspecialchars($address) . "'>";
        echo "<div class='card-body d-flex flex-column align-items-center'>"; 
        echo "<hr>";
        echo  "<p class='card-title fw-bold'>$address</p>";
        echo "<p>&euro; $displayprice</p>"; 
        echo "<p class='card-text'> $shortdescription</p>"; 
        echo "<div class='card-footer d-flex justify-content-center bg-white text-center mt-auto'>"; 
        echo "<p><a class='btn btn-secondary' href='moredetails.php?propertyid=$propertyid'>More Details</a></p>";
        echo "</div>"; //close the card-footer div
        echo "</div>"; //close the card-body div
        echo "</div>"; //close the card
        echo "</div>"; //close the card column
      }
      while ($row=mysqli_fetch_array($result)); 
      echo "</div>"; 
      }
      else 
      {
        echo "<div class='feedback'>";
        echo "<h5>There are no properties in this category</h5>"; 
        echo "</div>";
      }
      mysqli_close($link);
    ?>
</div>
</section>
<?php include("includes/footer.html");?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>