<!DOCTYPE HTML>
<html lang="en">
<head>
  <title>Testimonials - Éire Estates </title>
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
<div class="container-lg bg-light py-3 my-3">
<?php
$server="localhost";
$dbuser="root";
$password="";
$link=mysqli_connect($server,$dbuser,$password);
mysqli_select_db($link, "property");
$sql="SELECT * from comment WHERE status='planned'";
$result=mysqli_query($link, $sql);

if (mysqli_num_rows($result) > 0) {
    echo "<h4 class='mb-4'>Customer Testimonials</h4>";
    echo "<div class='row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4'>";

    while ($row = mysqli_fetch_array($result)) {
        $title = htmlspecialchars($row["title"]);
        $content = htmlspecialchars($row["content"]);
        $author = htmlspecialchars($row["author_name"]);
        $created = date("F j, Y", strtotime($row["created_at"]));

        echo "<div class='col'>";
        echo "<div class='card h-100 shadow-sm'>";
        echo "<div class='card-body d-flex flex-column'>";
        echo "<h5 class='card-title'>" . $title . "</h5>";
        echo "<p class='card-text flex-grow-1'><i class='bi bi-chat-quote-fill text-secondary me-2'></i>" . $content . "</p>";
        echo "<div class='mt-3 text-end'>";
        echo "<class='text-dark'>$author<br>";
        echo "<small class='text-muted'>$created</small>";
        echo "</div>";
        echo "</div>";
        echo "</div>";
        echo "</div>";
    }

    echo "</div>"; 
} else {
    echo "<p>There are no testimonials to display</p>";
}

mysqli_close($link);

?>
</div>
<div class="container-lg">
<h4 class="mt-5">Add a Testimonial</h4>
<p>Please leave your feedback on your experience of our site. We appreciate your feedback and take all your comments into consideration! </p>
<!--form -->
<form class= "form" method="post" action="process.php" id="commentform">
    <div class="mb-3">
        <label for="title" class="form-label">Title: </label>
        <input type="text" name="title" id="title" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="content" class="mb-2">Content: </label>
        <textarea name="content" id="content" class="form-control" required></textarea>
    </div>
    <div class="mb-3">
        <label for="name" class="mb-2">Name:</label>
        <input type="text" name="author_name" id="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="email" class="mb-2">Email: </label>
        <input type="email" name="author_email" id="email" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-secondary mb-5 mt-3">Add Comment</button>
</form> 

</div>
</section>
<?php include("includes/footer.html");?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>