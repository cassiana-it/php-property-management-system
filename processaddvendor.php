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

    <section class="p-3 mt-3">
      <div class="feedback">
        <?php
require 'connect.php';
if (isset($_POST['submit'])) {
  $vendor_email = mysqli_real_escape_string($link, $_POST['vendor_email']);
  $vendor_firstname = mysqli_real_escape_string($link, $_POST['vendor_firstname']);
  $vendor_surname = mysqli_real_escape_string($link, $_POST['vendor_surname']);
  $vendor_phone = mysqli_real_escape_string($link, $_POST['vendor_phone']);

  $sql_check = "SELECT * FROM vendor WHERE vendor_email = '$vendor_email'";
  $result_check = mysqli_query($link, $sql_check);

  if (mysqli_num_rows($result_check) > 0) {
    echo "<div class='alert alert-warning'>A vendor with this email already exists.</div>";
    echo "<a class='btn btn-secondary mt-3' href='managevendor.php'>Return to Manage Vendors page</a>";
  } else {
    $sql_insert = "INSERT INTO vendor(vendor_email, vendor_firstname, vendor_surname, vendor_phone) 
                   VALUES ('$vendor_email', '$vendor_firstname', '$vendor_surname', '$vendor_phone')";

    if (mysqli_query($link, $sql_insert)) {
      echo "<h3>The vendor has been successfully added </h3>";
      echo "<a class='btn btn-secondary mt-5' href='managevendor.php'>Return to Manage Vendors page</a>";
    } else {
      echo "An error occurred, try again!";
    }
  }

  mysqli_close($link);
} 
?>
      </div>
    </section>

    <?php include("includes/footer.html");?>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
