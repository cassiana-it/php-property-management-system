<!DOCTYPE HTML>
<html lang="en">
<head>
  <title>Contact Us - Éire Estates</title>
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

<section>
  <div class="container px-4 py-3" style="min-height: 450px;">
    <div class="row flex-md-nowrap align-items-stretch">
    <!--Form contact-->
    <div class="col-md-6 d-flex flex-column"> 
        <h3>Request a Callback</h3>
        <p class="lead text-muted">Prefer to talk? You can call us on 083 000-0000 or leave your number and we’ll call you back.</p>
        <form class="flex-grow-1 d-flex flex-column">
          <div class="mb-3">
            <label for="callbackName" class="form-label">Your Name</label>
            <input type="text" class="form-control" id="callbackName" placeholder="Your name">
          </div>
          <div class="mb-3">
            <label for="callbackPhone" class="form-label">Phone Number</label>
            <input type="tel" class="form-control" id="callbackPhone" placeholder="000-0000">
          </div>
          <div class="mb-3">
            <label for="callbackTime" class="form-label">Preferred Time to Call</label>
            <input type="time" class="form-control" id="callbackTime">
          </div>
          <div class="mb-3">
            <label for="callbackMessage" class="form-label">Message (Optional)</label>
            <textarea class="form-control" id="callbackMessage" rows="2" placeholder="Let us know anything specific..."></textarea>
          </div>
          <div class="mt-auto text-center">
            <button type="submit" class="btn btn-secondary">Request Call</button>
          </div>
        </form>
      </div>
      <!--Map-->
      <div class="col-md-6 d-flex flex-column">
        <h3>Our Office </h3>
        <p class="lead text-muted">You can find us right in the heart of Limerick City. </p>
        <div class="ratio ratio-16x9 flex-grow-1">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2419.9088067952243!2d-8.631979924063355!3d52.66162472573532!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x485b5c6404a38f77%3A0x193c4869549d0f37!2s102%20O&#39;Connell%20St%2C%20Prior&#39;s-Land%2C%20Limerick%2C%20V94%20PT63!5e0!3m2!1sen!2sie!4v1745766370523!5m2!1sen!2sie" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
      </div>
    </div>
   </div>
  </section>
 
<?php include("includes/footer.html");?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>