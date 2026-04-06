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
    
    <section class="p-3 mt-3">
      <div class="container-lg feedback">
        <?php
        require 'connect.php';
        $vendor_email= $_GET["vendor_email"];
        $sql_checkprop= "SELECT * FROM property WHERE vendor_email='$vendor_email'";
        $result=mysqli_query($link, $sql_checkprop);
        if (mysqli_num_rows($result)>0)
        {
          echo "<h3>Warning</h3>";
          echo "<p>This Vendor has a property listed. Please delete the property listing before deleting the vendor.</p>";
          echo "<a href= 'managevendor.php' class='btn btn-secondary'> Return to Vendor Admin Page </a>";
        }
        else
        {
          $sql= "DELETE FROM vendor WHERE vendor_email='$vendor_email'";
          if (mysqli_query($link, $sql))
          {
            header("Location: http://localhost/property/managevendor.php");
            exit;
          }
          else
          {
            echo "Could not delete vendor";
          }
        }
        mysqli_close($link);
        ?>
    </section>
    <?php include("includes/footer.html");?>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>