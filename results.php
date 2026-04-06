<!DOCTYPE HTML>
<html lang="en">
<head>
  <title>Éire Estates - Search Results</title>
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

<section class="feedback p-3 mt-3">
<?php
require 'connect.php';

if (isset($_POST['submit']))
{
$town=$_POST['location'];
$categoryid=$_POST['category'];
$minprice=$_POST['minprice'];
$maxprice=$_POST['maxprice'];
}

$sql="SELECT * from property WHERE property.town='$town' AND property.categoryid='$categoryid' AND property.price>='$minprice' AND property.price<= '$maxprice'";
$result=mysqli_query($link, $sql);
if(mysqli_num_rows($result)>0)
{
echo "<div class='container-lg'>";
echo "<div class='row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4'>";

while($row = mysqli_fetch_array($result)) {
    $propertyid = $row["propertyid"];
    $image = $row["image"];
    $address = $row["address1"];
    $shortdesc = $row["shortdescription"];
    $price = number_format($row["price"]);

    echo "<div class='col'>";
    echo "<div class='card h-100 shadow-sm'>";
    echo "<img src='$image' class='card-img-top' alt='Property Image'>";
    echo "<div class='card-body'>";
    echo "<h5 class='card-title'>" . htmlspecialchars($address) . "</h5>";
    echo "<p class='card-text text-muted'>&euro;$price</p>";
    echo "<p class='card-text'>" . htmlspecialchars($shortdesc) . "</p>";
    echo "<div class='d-flex justify-content-center mt-3'>";
    echo "<a href='moredetails.php?propertyid=$propertyid' class='btn btn-secondary'>View Details</a>";
    echo "</div>";
    echo "</div>"; // card-body
    echo "</div>"; // card
    echo "</div>"; // col
}

echo "</div>"; // row
echo "<div class= 'mt-4'>";
echo "<button class='btn btn-secondary' onclick='goBack()'>Go Back to Home</button>";
echo "</div>"; 
echo "</div>"; // container

}
else
{
echo "<h4 class='text-center'> Sorry, there are currently no items for your search</h4>";
echo "<div class= 'mt-4'>";
echo "<button class='btn btn-secondary' onclick='goBack()'>Go Back to Home</button>";
echo "</div>"; 
}
mysqli_close($link);
?>

<script>
function goBack() {
    window.history.back();
}
</script>
</section>
<?php include("includes/footer.html");?>
</div>
</html>