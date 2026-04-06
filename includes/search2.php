<!DOCTYPE HTML>
<html lang="en">
<head>
  <title>Éire Estates - Search Properties</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="stylesbs.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">
  <div class="container py-5">
    <section class="feedback">
      <form method="post" action="results.php" 
      id="searchform" 
      class="bg-white border border-secondary rounded shadow-sm">

  <h3 class="text-center text-secondary mb-3">Search Your Home Here: </h3>
  <hr>

  <div class="mb-3">
    <label for="location">Location:</label>
    <select name="location" class="form-select" required>
      <option value="">Select Town</option>
      <?php
      require "connect.php";
      $sql="select DISTINCT town from property";
      $result=mysqli_query($link, $sql);
      if (mysqli_num_rows($result) >0)
      {
      while ($row=mysqli_fetch_array($result))
      {
      $town=$row['town'];
      echo "<option value='$town'>$town</option>";
      }
      }
      mysqli_close($link);
      ?>  
    </select>
  </div>

  <div class="mb-3">
    <label for="category">Category:</label>
    <select name="category" class="form-select" required>
      <option value="">Select Category</option>
      <?php
      require "connect.php";
      $sql="select * from category";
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

  <div class="mb-3">
    <label for="minprice">Min Price:</label>
    <select name="minprice" class="form-select" required>
      <option value="">Select</option>
      <option value="60000">&euro; 60,000</option>
      <option value="80000">&euro; 80,000</option>
      <option value="100000">&euro; 100,000</option>
      <option value="200000">&euro; 200,000 </option>
      <option value="300000">&euro; 300,000 </option>
      <option value="400000">&euro; 400,000 </option>
      <option value="500000">&euro; 500,000 </option>
      <option value="600000">&euro; 600,000 </option>
    </select>
  </div>

  <div class="mb-4">
    <label for="maxprice">Max Price:</label>
    <select name="maxprice" class="form-select" required>
      <option value="">Select</option>
      <option value="100000">&euro; 100,000</option>
      <option value="200000">&euro; 200,000 </option>
      <option value="300000">&euro; 300,000 </option>
      <option value="400000">&euro; 400,000 </option>
      <option value="500000">&euro; 500,000 </option>
      <option value="600000">&euro; 600,000 </option>
      <option value="700000">&euro; 700,000 </option>
      <option value="800000">&euro; 800,000</option>
      <option value="900000">&euro; 900,000</option>
      <option value="1000000">&euro; 1,000,000</option>
      <option value="1500000">&euro; 1,500,000</option>
    </select>
  </div>

  <div>
    <button type="submit" name="submit" id="btnSubmit" class="btn btn-secondary">
      Search
    </button>
  </div>

    </form>
    </section>
  </div>
</body>
</html>
