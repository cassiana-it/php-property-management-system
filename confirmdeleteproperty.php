<!DOCTYPE HTML>
<html lang="en">
<head>
  <title>Delete Property - Éire Estates</title>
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

<div class="row g-0">
      <div class= "col-md-2">
        <?php include("includes/sidebar.php");?>
      </div>
    <div class="col-md-9">
    
    <section class="p-3 mt-3">
        <div class="container-lg feedback">
            <?php
            require 'connect.php';
            $propertyid=$_GET['propertyid'];
            $sql="SELECT * from property where propertyid=$propertyid";
            $result=mysqli_query($link, $sql);
            echo "<h3>Confirm Delete Property</h3>";
            echo "<p>";
            echo "<table class='table'>";
            echo "<tr>
            <td><strong>Image</strong></td>
            <td><strong>Address</strong></td>
            <td><strong>Price</strong></td>
            <td><strong>Description</strong></td>
            </tr>";
            
            $row=mysqli_fetch_array($result);
            $image=$row["image"];
            $address=$row["address1"];
            $description=$row["shortdescription"];
            $price=$row["price"];
            echo "<tr>
            <td><img src='$image' width='100' height='100' alt='Property at " . htmlspecialchars($address) . "'></td>
            <td>$address</td>
            <td>&euro; $price</td>
            <td>$description</td>
            </tr>";
            echo "</table>";
            echo "<p> Are you sure you want to delete this property? <p>
            <a href='deleteproperty.php?propertyid=$propertyid' class='btn btn-secondary'>Delete</a>
            <a href='manageproperties.php' class='btn btn-secondary'>Cancel</a>";
            mysqli_close($link);
            ?>
        </div>
    </section>
</div>
</div>
<?php include("includes/footer.html");?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>