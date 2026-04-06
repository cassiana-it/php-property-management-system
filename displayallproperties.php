<!DOCTYPE HTML>
<html lang="en">
<head>
  <title>All Properties - Éire Estates</title>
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
    <?php
    require "connect.php";
    $sql="SELECT * from property";
    $result=mysqli_query($link, $sql);
    if(mysqli_num_rows($result)>0)
    {
      echo "<div class='container-lg'>";
      echo "<h4>All Properties </h4>";
      echo "<div class='row justify-content-left my-5'>";
      while($row=mysqli_fetch_array($result))
      {
      $propertyid=$row["propertyid"];
      $image=$row["image"];
      $address=$row["address1"];
      $shortdescription=$row["shortdescription"];
      $bedrooms=$row["bedrooms"];
      $price=$row["price"];
      $displayprice=number_format($price);
      echo "<div class='col-lg-3 col-md-4 mb-3'>";
      echo "<div class='card h-100 d-flex flex-column'>";
      echo "<img src='$image' class='card-img-top' style='height:190px; object-fit: cover;' alt='Property at " . htmlspecialchars($address) . "'>";
      echo "<div class='card-body d-flex flex-column align-items-center'>";
      echo "<hr>";
      echo "<p class='card-title fw-bold'>$address</p>";
      echo "<p>&euro; $displayprice</p>";
      echo "<p class='card-text'> $shortdescription</p>";
      if ($bedrooms>"0")
      {
        echo "<p class='card-text'>Bedrooms: $bedrooms</p>";
      }
      echo "<div class='card-footer d-flex justify-content-center bg-white text-center mt-auto'>";
      echo "<a class='btn btn-secondary' href='moredetails.php?propertyid=$propertyid'>More Details</a>";
      echo "</div>"; 
      echo "</div>"; 
      echo "</div>"; 
      echo "</div>"; 
      } 
    echo "</div>"; 
    }
    else 
    {
      echo "<h3>There are no properties in the database</h3>"; 
    }
    mysqli_close($link); 
    ?>
  </section>

  <?php include("includes/footer.html");?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>