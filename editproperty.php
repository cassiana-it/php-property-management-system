<!DOCTYPE HTML>
<html lang="en">
<head>
  <title>Edit Property - Éire Estates</title>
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
  <h3>Edit Properties</h3>
  <div class="container-lg">
<?php
require 'connect.php';
$propertyid=$_GET["propertyid"];
$sql="SELECT * FROM property WHERE propertyid=$propertyid";
$result=mysqli_query($link, $sql);
$row=mysqli_fetch_array($result);

$propertyid=$row["propertyid"];
$address=htmlspecialchars($row["address1"]);
$town=htmlspecialchars($row["town"]);
$county=htmlspecialchars($row["county"]);
$price=htmlspecialchars($row["price"]);
$bedrooms=htmlspecialchars($row["bedrooms"]);
$desc=htmlspecialchars($row["shortdescription"]);
$longdesc=htmlspecialchars($row["longdescription"]);
$image=htmlspecialchars($row["image"]);
$categoryid=$row["categoryid"];
$vendor_email=htmlspecialchars($row["vendor_email"]);
?>

<?php echo "<img src='$image' width='100' height='100'>" ?>

<form method="post" action="processedit.php">
  <input type="hidden" name="propertyid" value="<?php echo $propertyid; ?>"/>
  <!-- Address -->
  <label for="address1">Address:</label>
  <div>
    <input type="text" name="address1" id="address1" class="form-control mt-2 mb-2" value="<?php echo $address; ?>" required/>
  </div>
  <!-- Town -->
  <label for="town">Town:</label>
  <div>
    <input type="text" name="town"  id="town" class="form-control mt-2 mb-2"  value="<?php echo $town; ?>" required/>
  </div>
  <!-- County -->
  <label for="county">County:</label>
  <div>
    <input type="text" name="county"  id="county" class="form-control mt-2 mb-2"  value="<?php echo $county; ?>" required/>
  </div>
  <!-- Price -->
  <label for="price">Price:</label>
  <div>
    <input type="number" name="price" id="price" step="0.01" min="0" class="form-control mt-2 mb-2" value= "<?php echo $price; ?>" required />
  </div>
  <!-- Bedrooms -->
  <label for="bedrooms">Bedrooms:</label>
  <div>
    <input type="number" name="bedrooms" id="bedrooms" step="0" min="0" class="form-control mt-2 mb-2" value= "<?php echo $bedrooms; ?>" required />
  </div>
  <!-- Description -->
  <label for="shortdescription">Description:</label>
  <div>
    <textarea name="shortdescription"  id="shortdescription" class="form-control mt-2 mb-2" rows="8" cols="35" required><?php echo $desc; ?></textarea>
  </div>
  <!-- Long Description -->
  <label for="longdescription">Long Description:</label>
  <div>
    <textarea name="longdescription" id="longdescription" class="form-control mt-2 mb-2" rows="8" cols="35" required><?php echo $longdesc; ?></textarea>
  </div>
  <!-- Vendor Email -->
  <label for="vendoremail">Vendor Email:</label> 
  <div>
    <select name="vendor_email" class="mt-2 mb-2" id="vendoremail" required>
      <?php
      echo "<option value = '$vendor_email'>$vendor_email</option>";
      $sql="SELECT vendor_email FROM vendor"; 
      $result=mysqli_query($link,$sql); 
      if (mysqli_num_rows($result) >0) 
      {
         while ($row=mysqli_fetch_array($result))
         {
              $vendor_email=$row['vendor_email'];
              echo "<option value='$vendor_email'>$vendor_email</option>"; 
         }
      }
      ?>
      </select>
  </div>
  <!-- Category Dropdown -->
  <label for="categoryid">Category ID: </label> 
  <div>
    <select name="categoryid" class="mt-2 mb-2" id="categoryid" required>
      <?php
      $sql_catname = "SELECT categoryname FROM category WHERE categoryid = $categoryid";
      $result_cat = mysqli_query($link, $sql_catname);
      $row_cat = mysqli_fetch_assoc($result_cat);
      $categoryname = $row_cat['categoryname'];

      echo "<option value = '$categoryid'>$categoryname</option>";     
      $sql="SELECT * FROM category";      
      $result=mysqli_query($link, $sql); 
      if (mysqli_num_rows($result) >0)
      {
        while ($row=mysqli_fetch_array($result))
        {
          $categoryname=$row['categoryname'];
          $categoryid=$row['categoryid'];
          echo "<option value='$categoryid'>$categoryname</option>"; 
        }
      }
      mysqli_close($link);
      ?>
    </select>
  </div>
  <!--Image Path-->
  <label for="image">Image Path: </label>
  <div>
    <input type="text" id="image" name="image" class="form-control mt-2 mb-2" value="<?php echo $image; ?>" required />
  </div>

  <div class="row">
  <div class="col-auto">
    <input type="submit" class="btn btn-secondary mt-5" name="submit" value="Update Property"/>
    <a href='manageproperties.php' class='btn btn-secondary mt-5'>Back</a></td>
  </div>
  </div>
</form>
</div>

</section>
<?php include("includes/footer.html");?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
