<!DOCTYPE HTML>
<html lang="en">
<head>
 <title>Add Vendors - Éire Estates</title>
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
      <div class="container-lg">
      <h3>Add a Vendor</h3>
      <form method="POST" action="processaddvendor.php">
      <!--Vendor Email-->
      <label for="vendor_email">Email:</label>
      <div>
        <input class="mt-2 mb-2 form-control" type="email" name="vendor_email" id="vendor_email" placeholder="name@email.com" required/>
      </div>
      <!--Vendor First Name-->
      <label for="vendor_firstname">First Name:</label>
      <div>
        <input class="mt-2 mb-2 form-control" type="text" name="vendor_firstname" id="vendor_firstname" placeholder="Enter vendor first name" required/>
      </div>      
      <!--Vendor Surname-->
      <label for="vendor_surname">Surname:</label>
      <div>
        <input class="mt-2 mb-2 form-control" type="text" name="vendor_surname" id="vendor_surname" placeholder="Enter vendor surname" required/>
      </div>      
      <!--Vendor Phone-->
      <label for="vendor_phone">Phone:</label>
      <div>
        <input class="mt-2 mb-2 form-control" type="tel" name="vendor_phone" id="vendor_phone" placeholder="000 000-0000" required/>
      </div>      
      <!--Submit Button-->      
      <div>
        <input type="submit" class="btn btn-secondary mt-5 mb-5" name="submit" value="Add Vendor"/>
        <a href="managevendor.php" class="btn btn-secondary">Cancel</a>
      </div>
    </form>
  </div> <!--close the container-lg div -->


</section>
<?php include("includes/footer.html");?>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>