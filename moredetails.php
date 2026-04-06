<!DOCTYPE HTML>
<html lang="en">
<head>
  <title>Property Details</title>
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

$propertyid= $_GET["propertyid"];
$sql= "SELECT * FROM property WHERE propertyid=$propertyid";
$result=mysqli_query($link, $sql);
$row=mysqli_fetch_array($result);

    $address=$row["address1"];
    $town=$row["town"];
    $county=$row["county"];
    $price=$row["price"];
    $bedrooms=$row["bedrooms"];
    $shortdescription=$row["shortdescription"];
    $longdescription=$row["longdescription"];
    $image=$row["image"];

echo "<div class='container-lg'>";
echo "<div class='row g-4'>";

// Image
echo "<div class='col-md-5'>";
echo "<img src='$image' alt='" . htmlspecialchars($address) . "' class='img-fluid rounded shadow-sm'>";
echo "</div>";

// Details
echo "<div class='col-md-7'>";
echo "<h2 class='mb-3'>" . htmlspecialchars($address) . "</h2>";
echo "<p><i class='bi bi-geo-alt-fill'></i> <strong>Location:</strong> " . htmlspecialchars($town) . ", " . htmlspecialchars($county) . "</p>";
if ($bedrooms>"0")
{
  echo "<p><i class='bi bi-door-open'></i> <strong>Bedrooms:</strong> " . htmlspecialchars($bedrooms) . "</p>";
}
echo "<p><strong>Description:</strong> " . htmlspecialchars($shortdescription) . "</p>";
echo "<p class='text-muted text-justify'>" . htmlspecialchars($longdescription) . "</p>";
echo "<h4 class='text-secondary'>&euro; " . number_format($price, 2) . "</h4>";
echo "</div>"; 
echo "</div>"; // close row
echo "<div class= 'mt-4'>";
echo "<button class='btn btn-secondary' onclick='goBack()'>Go Back to Property Listing</button>";
echo "</div>"; 
echo "</div>"; // close container-lg
    mysqli_close($link);
?>

<script>
function goBack() {
    window.history.back();
}
</script>
</div> 

</section>
<?php include("includes/footer.html");?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
