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
<body oncontextmenu='return false' class='snippet-body'>
<div class="container-fluid p-0">
<?php include ("includes/nav.html");?>
<?php include ("includes/banner.php");?>

<section>
  <div class="container bg-light px-4 py-3 mt-3 mb-3">
    <div class="row align-items-center">
          <div class="about-text col-md-6 mb-4 mb-md-0">
        <h4 class="mb-3">Limerick’s Trusted Name in Property</h4>
        <p>At Éire Estates, we believe finding the right property is about more than just a building — it’s about discovering a place to truly call home.</p>
        <p>Based in the heart of Limerick, we specialise in helping individuals, families, and investors find the perfect property across Limerick and throughout Ireland. Whether you’re buying or selling, our team is committed to offering honest advice, local expertise, and a personal approach that puts your needs first.</p>
        <p>From vibrant city living to peaceful suburban spaces, Éire Estates is here to guide you every step of the way.</p>
        <p>In addition to sales, we offer professional property valuations and can assist with mortgage guidance, helping you navigate every step of the property journey with confidence.</p>
        <p><strong>Proudly local. Passionately dedicated. Always by your side.</strong></p>
      </div>

      <div class="col-md-6 ">
        <?php include("includes/search2.php");?>
      </div>
</div>
    </div>
  </section>
<!-- Carousel BS adapted from https://gosnippets.com/snippets/bootstrap-carousel-with-cards-in-3-columns -->
<section class="pt-5 pb-5">
  <div class="container">
    <div class="row">
      <div class="col-6">
        <h3 class="mb-3">Our Properties</h3>
        <p class="lead text-muted">Some trending properties for sale that may interest you</p>
      </div>
      <div class="col-6 text-end">
        <a class="btn btn-secondary mb-3" href="#carouselProperties" role="button" data-bs-slide="prev">
          <i class="fa fa-arrow-left"></i>
        </a>
        <a class="btn btn-secondary mb-3" href="#carouselProperties" role="button" data-bs-slide="next">
          <i class="fa fa-arrow-right"></i>
        </a>
      </div>
      <div class="col-12">
        <div id="carouselProperties" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">

          <?php
          require "connect.php";
          $sql = "SELECT * FROM property";
          $result = mysqli_query($link, $sql);

          if (mysqli_num_rows($result) > 0) {
              $counter = 0;
              $first = true;

              while ($row = mysqli_fetch_array($result)) {
                  if ($counter % 3 == 0) {
                      if (!$first) {
                          echo "</div></div>"; // close previous row and item
                      }
                      echo "<div class='carousel-item " . ($first ? "active" : "") . "'>";
                      echo "<div class='row'>";
                      $first = false;
                  }

                  $propertyid = $row["propertyid"];
                  $image = $row["image"];
                  $address = $row["address1"];
                  $shortdescription = $row["shortdescription"];
                  $price = number_format($row["price"]);

                  echo "<div class='col-md-4 mb-3 d-flex'>";
                  echo "<div class='card h-100 d-flex flex-column'>";
                  echo "<img class='img-fluid' style='height:200px; object-fit:cover;' src='$image' alt='Property at " . htmlspecialchars($address) . "'>";
                  echo "<div class='card-body'>";
                  echo "<h5 class='card-title'>$address</h5>";
                  echo "<p class='card-text'>$shortdescription</p>";
                  echo "<p class='text-center'><strong>&euro; $price</strong></p>";
                  echo "<div class='card-footer bg-white mt-auto'>";
                  echo "<div class='d-flex justify-content-center'>";
                  echo "<a class='btn btn-secondary' href='moredetails.php?propertyid=$propertyid'>Details</a>";
                  echo "</div>";
                  echo "</div>";

                  echo "</div></div></div>";

                  $counter++;
              }
              echo "</div></div>";
          } else {
              echo "<p>No properties found.</p>";
          }

          mysqli_close($link);
          ?>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<script type='text/javascript'></script>
                           
<?php include("includes/footer.html");?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>