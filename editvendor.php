<!DOCTYPE HTML>
<html lang="en">
<head>
  <title>Edit Vendor - Éire Estates</title>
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
  <h3>Edit Vendor</h3>
<div class="container-lg">
<?php
require 'connect.php';
$vendor_email=$_GET["vendor_email"];
$sql="SELECT * FROM vendor WHERE vendor_email='$vendor_email'";
$result=mysqli_query($link, $sql);
$row=mysqli_fetch_array($result);

$vendor_email=htmlspecialchars($row["vendor_email"]);
$vendor_firstname=htmlspecialchars($row["vendor_firstname"]);
$vendor_surname=htmlspecialchars($row["vendor_surname"]);
$vendor_phone=htmlspecialchars($row["vendor_phone"]);
?>


<form method="post" action="processeditvendor.php">
<input type="hidden" name="vendor_email" value="<?php echo $vendor_email; ?>"/>
  <!-- Vendor First Name -->
  <label for="vendor_firstname">First Name:</label>
  <div>
    <input type="text" name="vendor_firstname" id="vendor_firstname" class="form-control mt-2 mb-2" value="<?php echo $vendor_firstname; ?>" required/>
  </div>
  <!-- Vendor Surname -->
  <label for="vendor_surname">Surname:</label>
  <div>
    <input type="text" name="vendor_surname" id="vendor_surname" class="form-control mt-2 mb-2" value="<?php echo $vendor_surname; ?>" required/>
  </div> 
  <!-- Vendor Phone -->
  <label for="vendor_phone">Phone:</label>
  <div>
    <input type="tel" name="vendor_phone" id="vendor_phone" class="form-control mt-2 mb-2" value="<?php echo $vendor_phone; ?>" required/>
  </div> 
  <!--Submit button-->
  <div>
    <input type="submit" class="btn btn-secondary mt-5 mb-5" name="submit" value="Update"/>
    <a href="managevendor.php" class="btn btn-secondary">Cancel</a>
  </div>
</form>
</div>

</section>
<?php include("includes/footer.html");?>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>