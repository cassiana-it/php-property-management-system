<!DOCTYPE HTML>
<html lang="en">
<head>
  <title>Delete Vendor - Éire Estates</title>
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
    $vendor_email = $_GET['vendor_email'];
    $vendor_email_safe = mysqli_real_escape_string($link, $vendor_email);

    $sql = "SELECT vendor_firstname, vendor_surname FROM vendor WHERE vendor_email = '$vendor_email_safe'";
    $result = mysqli_query($link, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
    $vendor = mysqli_fetch_assoc($result);
    $vendor_name = $vendor['vendor_firstname'] . ' ' . $vendor['vendor_surname'];
    } 
    else {
    $vendor_name = "Unknown Vendor";
    }
    mysqli_close($link);
    ?>

<h3>Confirm Deletion</h3>
<p>Are you sure you want to delete the following vendor?</p>
<p><strong>Name:</strong> 
<?php 
echo $vendor_name; ?></p>
<p><strong>Email:</strong> 
<?php
echo $vendor_email; ?></p>

<a href="deletevendor.php?vendor_email=<?php echo urlencode($vendor_email); ?>" class="btn btn-secondary">Delete</a>
<a href="managevendor.php" class="btn btn-secondary">Cancel</a>
</div>
</section>
</div>
</div>    
<?php include("includes/footer.html");?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>