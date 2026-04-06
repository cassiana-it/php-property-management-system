<!DOCTYPE HTML>
<html lang="en">
<head>
  <title>Manage Properties - Éire Estates</title>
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

<div class="d-flex">
<?php include("includes/sidebar.php");?>

 <div class="flex-grow-1 p-3">
    <section class="mt-3">
        <div class="container px-4 py-3 mt-3 mb-3">
            <h3>Manage Properties</h3>
            <a href="addproperty.php" class="btn btn-secondary mt-3 mb-3">Add a new property</a>
            <br>
            <br>
            <?php
            require 'connect.php';

            $sql="SELECT * from property";
            $result=mysqli_query($link, $sql);
            if (mysqli_num_rows($result)>0)
            {
                echo "<div class='table-responsive'>"; 
                echo "<table class='table'>"; 
                echo "<tr>
                <td><strong>Image</strong></td>
                <td><strong>Property</strong></td>
                <td><strong>Town</strong></td>
                <td><strong>County</strong></td>
                <td><strong>Price</strong></td>
                <td><strong>Bedrooms</strong></td>
                <td><strong>Description</strong></td>
                <td><strong>Update</strong></td>
                <td><strong>Delete</strong></td>
                </tr>";
                while($row=mysqli_fetch_array($result)) 
                {
                    $propertyid=$row["propertyid"];
                    $image=$row["image"];
                    $address=$row["address1"];
                    $town=$row["town"];
                    $county=$row["county"];
                    $propertydesc=$row["shortdescription"];
                    $price=$row["price"];
                    $bedrooms=$row["bedrooms"];
                    echo "<tr>
                    <td><img src='$image' width=100 height=100> </td>
                    <td>$address</td>
                    <td>$town</td>
                    <td>$county</td>
                    <td>&euro; $price</td>
                    <td>$bedrooms</td>
                    <td>$propertydesc</td>
                    <td><a href='editproperty.php?propertyid=$propertyid' class='btn btn-secondary'>Update</a></td>
                    <td><a href='confirmdeleteproperty.php?propertyid=$propertyid' class='btn btn-secondary'>Delete</a></td>
                    </tr>";
                }
                echo "</table>";
                echo "</div>";
                }
                else
                {
                    echo ("There are no records in the database");
                }
                mysqli_close($link);
                ?>
        </div>  
    </section>
</div>
</div>

<?php include("includes/footer.html");?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>