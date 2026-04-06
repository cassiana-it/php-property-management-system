<!DOCTYPE HTML>
<html lang="en">
<head>
  <title>Administrator Area - Éire Estates </title>
  <meta charset="utf-8">
  <link rel="stylesheet" href="stylesbs.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>
<?php include("includes/nav.html"); ?>
<?php include("includes/banner.php"); ?>

<div class="d-flex">
<?php include("includes/sidebar.php");?>

 <div class="flex-grow-1 p-3">
<section class="mt-3">

<div class="admin-wrapper">

  <div class="main-content">
    <div class="container">
      <?php
      session_start();
      if (isset($_SESSION['username'])) {
        $username = $_SESSION['username'];
        echo "<h2>Welcome, <strong>$username</strong></h2>";
        echo "<p class='text-muted'>Select an option from the menu on the left to begin managing the site content.</p>";
      } else {
        echo "<div class='alert alert-warning'>You are not logged in. Please <a href='adminlogin.php'>login</a> first.</div>";
      }
      ?>
    </div>
  </div>
</div>

</section>
    </div>
    </div>
    <?php include("includes/footer.html");?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>