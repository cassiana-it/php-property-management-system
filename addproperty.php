<!DOCTYPE HTML>
<html lang="en">
<head>
  <title>Add Property - Éire Estates</title>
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
      <div class="container-fluid">
        <h3>Add a Property</h3>
        <form method="post" action="processadd.php">
          <!-- Address -->
          <label for="address1">Address:</label>
          <div>
            <input class="mt-2 mb-2 form-control" type="text" name="address1" id="address1" placeholder="Enter address" required/>
          </div>
          <!-- Town -->
          <label for="town">Town:</label>
          <div>
            <input class="mt-2 mb-2 form-control" type="text" name="town" id="town" placeholder="Enter town" required/>
          </div>
          <!-- County -->
          <label for="county">County:</label>
          <div>
            <input class="mt-2 mb-2 form-control" type="text" name="county" id="county" placeholder="Enter county" required/>
          </div>                    
          <!-- Price -->
          <label for="price">Price</label>
          <div>
            <input class="mt-2 mb-2 form-control" type="number" name="price" id="price" step="0.01" min="0" placeholder="0.00" required />
          </div>
          <!-- Bedrooms -->
          <label for="bedrooms">Bedrooms:</label>
          <div>
            <input class="mt-2 mb-2 form-control" type="number" name="bedrooms" id="bedrooms" step="0.01" min="0" placeholder="0" required/>
          </div>
          <!-- Short Description -->
          <label for="shortdescription">Short Description</label>
          <div>
            <textarea class="mt-2 mb-2 form-control" name="shortdescription" id="shortdescription" rows="2" cols="10" placeholder="Enter property short description" required ></textarea>
          </div>
          <!-- Long Description-->
          <label for="longdescription">Long Description:</label>
          <div>
            <textarea class="mt-2 mb-2 form-control" name="longdescription" id="longdescription" rows="8" cols="35" placeholder="Enter property long description" required></textarea>
          </div>
          <!-- Vendor Email-->
          <label for="vendoremail">Vendor Email:</label>
          <div>
            <select class="mt-2 mb-2" name="vendor_email" id="vendoremail" required>
              <option>Select Vendor</option>
              <?php
               require 'connect.php';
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
          <!-- Category -->          
          <label for="categoryid">Category ID: </label>
          <div>
            <select class="mt-2 mb-2" name="categoryid" id="categoryid" required>
              <option>Select Category</option>
              <?php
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
          <!-- Image Path -->
          <label for="image">Image Path: </label>
          <div>
            <input class="mt-2 mb-2 form-control" type="text" id="image" name="image" placeholder="Enter image path" required />
          </div>
          <div class="row">
             <div class="col-auto">
              <input type="submit" class="btn btn-secondary mt-5 mb-5" name="submit" value="Add Property"/>
              <a href='manageproperties.php' class='btn btn-secondary mt-5 mb-5'>Back</a></td>
            </div>
          </div>
        </div>
        </form>
      </div> <!--close the container-lg div -->
    </section>
    </div>
    </div>
    <?php include("includes/footer.html");?>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>