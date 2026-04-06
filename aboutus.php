<!DOCTYPE HTML>
<html lang="en">
<head>
  <title>About Us - Éire Estates</title>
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

<!-- company image & intro text. Adapted from slide 23 on bootstrap5_intro class -->
  <section>
    <div class="col-12 container py-3 bg-light my-3">
      <div class="row justify-content-center align-items-center">
        <div class="text-start">
          <h3>About Us</h3>
          <p class="lead text-muted">All you need to know about Éire Estates</p>
        </div>
        <div class="col-12 col-md-6 about-text">
          <p>Founded in 2022 and based in Limerick, Éire Estates is a dynamic real estate agency specialising in property sales across the local region. Competing with long-established agencies, we’ve quickly earned a reputation for trusted service, local knowledge, and a modern approach to property sales.</p>
          <p>While our roots are in residential housing, we’re actively expanding into land acquisition, commercial property, and the holiday home sector—meeting the evolving needs of first-time buyers, seasoned movers, downsizers, international holiday home seekers, and investors alike.</p>
          <p>Our dedicated team combines professional expertise with a deep understanding of the Limerick market. Whether you're buying your first home or investing in your future, Éire Estates is here to guide you every step of the way.</p>
        </div>
        <div class="col-12 col-md-6 d-none d-md-flex align-items-center justify-content-center">
          <img class="img-fluid" src="images/aboutushouse.jpg" alt="about us image" loading="lazy"> <!--image by https://www.istockphoto.com/photos/real-estate-->
        </div>
      </div>
    </div>
  </section>

     <!--services offered-->
   <!-- Adapted from https://getbootstrap.com/docs/5.3/examples/features/ -->
  <section> 
    <div class="container px-4 py-3" id="icon-grid">
      <h3>Our Services</h3>
      <p class="lead text-muted">Meeting all your needs when buying or selling property</p>
      <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">

        <div class="col">
          <div class="card h-100">
            <div class="card-body d-flex flex-column">
              <img src="images/mortgage.jpg" class="img-fluid mb-3" alt="mortgage image" loading="lazy"> <!--image by iStock: https://www.istockphoto.com/photo/mortgage-loan-application-form-and-new-home-keys-on-the-bank-office-table-copy-space-gm1411024421-461008100-->
              <h2 class="mb-0 fs-4 pb-3">Mortgages</h2>
              <p>Professional mortgage guidance available through our trusted financial partners, tailored to support your property purchase.</p>
              <div class="mt-auto text-center">
                <a href="mortgage.html" class="btn btn-secondary"> More Details</a>
              </div>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card h-100">
            <div class="card-body d-flex flex-column">
              <img src="images/investment.jpg" class="img-fluid mb-3" alt="investment image" loading="lazy"> <!--Image by iStock: https://www.istockphoto.com/photo/rising-prices-for-real-estate-gm1391413216-448030710-->
              <h2 class="mb-0 fs-4 pb-3">Investment Properties</h2>
              <p>Discover investment properties that offer strong returns and lasting value, backed by expert advice to help you grow your portfolio with confidence.</p>
              <div class="mt-auto text-center">
                <a href="investmentproperty.html" class="btn btn-secondary"> More Details</a>
              </div>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card h-100">
            <div class="card-body d-flex flex-column">
              <img src="images/buyingproperty.jpg" class="img-fluid mb-3" alt="buying a property image" loading="lazy"> <!--image by iStock: https://www.istockphoto.com/photo/keys-to-new-home-gm693438956-128058575-->
              <h2 class="mb-0 fs-4 pb-3">Buying a property</h2>
              <p>Find your perfect property with expert guidance at every step, making your buying journey smooth, exciting, and stress-free.</p>
              <div class="mt-auto text-center">
                <a href="buyingproperty.html" class="btn btn-secondary"> More Details</a>
              </div>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card h-100">
            <div class="card-body d-flex flex-column">
              <img src="images/selling.jpg" class="img-fluid mb-3" alt="selling a property image" loading="lazy"> <!--image by iStock: https://www.istockphoto.com/photo/for-sale-real-estate-sign-in-front-of-new-house-gm1470006282-501007703-->
              <h2 class="mb-0 fs-4 pb-3">Selling a property</h2>
              <p>Sell with confidence, knowing you have expert support to maximize your property's value and make the process seamless from start to finish.</p>
              <div class="mt-auto text-center">
                <a href="sellingproperty.html" class="btn btn-secondary"> More Details</a>
              </div>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card h-100">
            <div class="card-body d-flex flex-column">
              <img src="images/valuation.jpg" class="img-fluid mb-3" alt="valuation image" loading="lazy"> <!--image by iStock: https://www.istockphoto.com/photo/house-model-with-man-holding-magnifying-glass-home-inspection-or-searching-for-a-gm1496915186-519443959-->
              <h2 class="mb-0 fs-4 pb-3">Valuations</h2>
              <p>With our expert valuations, you gain the insights and confidence needed to make informed decisions, whether you're buying, selling, or investing.</p>
              <div class="mt-auto text-center">
                <a href="valuations.html" class="btn btn-secondary"> More Details</a>
              </div>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card h-100">
            <div class="card-body d-flex flex-column">
              <img src="images/holiday.jpg" class="img-fluid mb-3" alt="holiday homes image" loading="lazy"> <!--image by samples from Blackboard-->
              <h2 class="mb-0 fs-4 pb-3">Holiday Homes</h2>
              <p>Turn your dream getaway into a reality with our beautiful holiday homes — offering the perfect blend of relaxation, adventure, and a smart investment for your future.</p>
              <div class="mt-auto text-center">
                <a href="holidayhomes.html" class="btn btn-secondary"> More Details</a>
              </div>
            </div>
          </div>
        </div>              
      </div>
    </div>
  </section>

<!-- our team -->
<!-- Team 1 - Bootstrap Brain Component - Adapted from https://bootstrapbrain.com/demo/components/teams/team-1/#!-->
<section class="container px-4 bg-light py-3 py-md-5 py-xl-8">
  <div class="container">
    <div class="row">
      <div class="col-12 col-md-10 col-lg-8 col-xl-7 col-xxl-6">
        <h3>Our Team</h3>
        <p class="lead text-muted text-justify">We are an innovative, experienced, and proficient team. We will love to collaborate with you.</p>
      </div>
    </div>
  </div>

  <div class="container overflow-hidden">
    <div class="row d-flex flex-wrap justify-content-center">
      <div class="col-12 col-md-6 col-lg-3 mb-4">
        <div class="card border-0 border-bottom border-secondary shadow-sm overflow-hidden h-100">
          <div class="card-body p-0">
            <figure class="m-0 p-0">
              <img class="img-fluid" loading="lazy" src="images/ourteam4.jpg" alt="Diretor Flora Nyra">
              <figcaption class="m-0 p-4">
                <h4 class="mb-1">Flora Nyra</h4>
                <p class="mb-0">Director</p>
                <p class="text-secondary mb-0">Flora leads our team with vision and expertise, ensuring we deliver exceptional service and innovative solutions to our clients.</p>
              </figcaption>
            </figure>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3 mb-4">
        <div class="card border-0 border-bottom border-secondary shadow-sm overflow-hidden h-100">
          <div class="card-body p-0">
            <figure class="m-0 p-0">
              <img class="img-fluid" loading="lazy" src="images/ourteam3.jpg" alt="Mortgage advisor Alice Green">
              <figcaption class="m-0 p-4">
                <h4 class="mb-1">Alice Green</h4>
                <p class="mb-0">Mortgage Advisor</p>
                <p class="text-secondary mb-0"> Alice provides expert guidance to help clients find the best mortgage solutions tailored to their needs and goals.</p>               
              </figcaption>
            </figure>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3 mb-4">
        <div class="card border-0 border-bottom border-secondary shadow-sm overflow-hidden h-100">
          <div class="card-body p-0">
            <figure class="m-0 p-0">
              <img class="img-fluid" loading="lazy" src="images/ourteam2.jpg" alt="Investment planner Orla Keane">
              <figcaption class="m-0 p-4">
                <h4 class="mb-1">Orla Keane</h4>
                <p class="mb-0">Investment Planner</p>
                <p class="text-secondary mb-0"> Orla specializes in creating smart, personalized investment strategies, helping clients grow and protect their wealth.</p>
              </figcaption>
            </figure>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3 mb-4">
        <div class="card border-0 border-bottom border-secondary shadow-sm overflow-hidden h-100">
          <div class="card-body p-0">
            <figure class="m-0 p-0">
              <img class="img-fluid" loading="lazy" src="images/ourteam1.jpg" alt="Sales Ana Gormley">
              <figcaption class="m-0 p-4">
                <h4 class="mb-1">Ana Gormley</h4>
                <p class="mb-0">Sales</p>
                <p class="text-secondary mb-0">Ana connects clients with the perfect opportunities, offering dedicated support and insightful advice throughout the sales process. </p>
              </figcaption>
            </figure>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

   <!-- contact form -->
   <!--adapted from slide 45 bootstrap5_intro class-->
  <section>
    <div class="container px-4 py-3">
      <div class="col-12 col-md-6">
        <h3>Get in Touch</h3>
        <p class="lead text-muted">Any questions? Fill out the form to get in touch</p>
        <form>
          <div class="row mb-3">
            <label for="email" class="form-label">Email address:</label>
            <div class="mb-3 input-group">
              <span class="input-group-text">
                <i class="bi bi-envelope-fill"></i>
              </span>
              <input type="email" class="form-control" id="email" placeholder="john@example.com">
            </div>
          </div>
          <div class="row mb-3">
    <label for="email" class="col-form-label">Email Address:</label>
    <div class="col-sm-10">
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
        <input type="email" class="form-control" id="email" name="email" placeholder="john.doe@example.com" required autocomplete="email">
      </div>
    </div>
  </div>
          
          <div class="row mb-3">
            <label for="name" class="form-label">Name:</label>
            <div class="mb-3 input-group">
              <span class="input-group-text">
                <i class="bi bi-person-fill"></i>
              </span>
              <input type="text" class="form-control" id="name" placeholder="John">
            </div>
          </div>

          <!--adapted from slide 39 Bootstrap5_intro class-->
          <div class="row mb-3">
            <label for="questionSelect" class="form-label">What is your question about?</label>
            <div class="input-group">
              <span class="input-group-text">
                <i class="bi bi-chat-left-dots-fill"></i>
              </span>
              <select class="form-select" id="questionSelect">
                <option value="selling">Selling query </option>
                <option value="buying">Buying query</option>
                <option value="valuation">Valuation query</option>
                <option value="mortgage">Mortgage query</option>
                <option value="investment">Investment query</option>
                <option value="holidayhome">Holiday homes query</option>
              </select>
            </div>
          </div>

          <!--adapted from https://mdbootstrap.com/docs/standard/forms/overview/-->
          <div class="row mb-3">
            <div class="input-group">
              <textarea class="form-control" id="form6Example7" rows="3"  placeholder="Your query:"></textarea>
            </div>
          </div>
          <div class="row">
            <div class="col text-center">
              <!-- Button trigger modal adapted from https://getbootstrap.com/docs/5.2/components/modal/ -->
               <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#exampleModal">Submit</button>
               <!-- Modal -->
                <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Your Query</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        Thank you for your message! We'll get in touch with you soon.
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </section>

<?php include("includes/footer.html");?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>