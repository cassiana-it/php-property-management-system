<!DOCTYPE HTML>
<html lang="en">
<head>
  <title>Adding Properties - Éire Estates</title>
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

    <section class="p-3 mt-3">
      <div class="feedback">
        <?php
        require 'connect.php';
        if(isset($_POST['submit'])) 
        {
          $address=mysqli_real_escape_string($link,$_POST['address1']);
          $town=mysqli_real_escape_string($link,$_POST['town']);
          $county=mysqli_real_escape_string($link,$_POST['county']);
          $price=mysqli_real_escape_string($link,$_POST['price']);
          $bedrooms=mysqli_real_escape_string($link,$_POST['bedrooms']);
          $shortdescription=mysqli_real_escape_string($link,$_POST['shortdescription']);
          $longdesc=mysqli_real_escape_string($link,$_POST['longdescription']);
          $image=mysqli_real_escape_string($link,$_POST['image']);
          $categoryid=$_POST['categoryid'];
          $vendor_email=$_POST['vendor_email'];
          $sql_insert="INSERT INTO property(address1, town, county, price, bedrooms, shortdescription, longdescription, image, categoryid, vendor_email) 
                      VALUES ('$address', '$town', '$county', '$price', '$bedrooms', '$shortdescription', '$longdesc', '$image', '$categoryid', '$vendor_email')";
          if(mysqli_query($link, $sql_insert))
          {
            echo "<h3>The property has been successfully added. </h3>";
            echo "<a class='btn btn-secondary mt-5' href='manageproperties.php'>Return to Manage Properties page</a>";
          }
          
          else 
          {
            echo "An error occurred, try again!";
          }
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