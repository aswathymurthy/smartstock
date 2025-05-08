
<?php
    include('includes/header.php');
?>
  <!--=====preloader end=======-->
  
  <!--=====progress START=======-->

<div class="paginacontainer"> 

  <div class="progress-wrap">
    <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
       
      <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"/>
    </svg>
  </div>

</div> 

<!--=====progress END=======-->

<!--=====HEADER =======-->
<header class="header about-bg d-none d-lg-block">
  <div class="header-area header" id="header">
    <div class="container">
      <div class="row">     
        <div class="col-12">
          <div class="header-elements">
            <div class="site-logo">
              <a href="index.php"><img src="assets/images/logo/logo3.png" alt=""></a>
            </div>
            <div class="main-menu-ex homepage5 mainmenuex">
              <ul>
                  <li><a href="index.php">Home</i></a>  </li>
                  <li><a href="about.php">About Us</a></li>
                  <li><a href="services.php">Our Services</a</li>               
                  <li><a href="contact.php">Contact</a></li>             
              </ul>
            </div>
            <div class="contact-3 d-lg-block d-none">
              <div class="all-3-btn theme-btn1">
                  <div class="theme-btn-2">
                  </div>
                  <div class="theme-btn4">
                      <a href="contact.php" class="theme-btn5 font-outfit font-16  weight-700 ">Enquiry Now<span><i class="fa-solid fa-arrow-right-long"></i></span></a>
                  </div>
                 </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
 </header>
<!--===== HEADER END=======-->


<div class="welcomeabout-area py-6 bg-light">
  <div class="container text-center">
    <h1 class="font-lora font-40 weight-600">Services</h1>
    <p><a href="index.html">Home</a> / Services</p>
  </div>
</div>

<?php
$host = 'localhost';
$dbname = 'inventory';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>

<!--===== WElCOME STARTS=======-->


<!--===== SERVCEV1 STARTS=======-->
<section class="section-padding8 bg-white">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="font-lora font-40 lineh-50 weight-600 color-29">Service Categories</h2>
    </div>
    <div class="row">
      <?php
      $stmt = $pdo->query("SELECT * FROM tbl_services_categories ORDER BY id DESC LIMIT 3");
      $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
      foreach ($categories as $category):
      ?>
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="service-after-before border rounded h-100">
          <img src="../media/category/<?= htmlspecialchars($category['image']) ?>" class="img-fluid mb-3" alt="Category Image">
          <h4><a href="category.php?id=<?= $category['id'] ?>" class="text-dark"><?= htmlspecialchars($category['name']) ?></a></h4>
          <p><?= htmlspecialchars($category['description']) ?></p>
          <a href="category.php?id=<?= $category['id'] ?>" class="btn btn-sm btn-outline-primary mt-2">Learn More</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!--===== SERVICE LIST =====-->
<section class="section-padding8 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="font-lora font-40 lineh-50 weight-600 color-29">Our Services</h2>
    </div>
    <div class="row">
      <?php
      $stmt = $pdo->query("SELECT * FROM tbl_services ORDER BY id DESC");
      $services = $stmt->fetchAll(PDO::FETCH_ASSOC);
      foreach ($services as $service):
      ?>
      <div class="col-lg-4  d-flex align-items-stretch mb-4">
        <div class="card shadow border-0 w-100 service-card">
          <div class="service-img-container">
            <img src="../media/services/services_images/<?= htmlspecialchars($service['image']) ?>" 
                 class="card-img-top p-3" 
                 alt="<?= htmlspecialchars($service['title']) ?>"
                 style="height: 200px; object-fit: contain; transition: transform 0.3s ease;">
          </div>
          <div class="card-body text-center d-flex flex-column">
            <h5><a href="services.php?id=<?= $service['id'] ?>" class="font-lora font-20 weight-600 color-29 mb-2 service-title"><?= htmlspecialchars($service['title']) ?></a></h5>
            <p class="fontks font-16 lineh-26 weight-500 color-30 flex-grow-1"><?= htmlspecialchars($service['description']) ?></p>
            <a href="subservices.php?id=<?= $service['id'] ?>" class="mt-auto font-ks font-16 weight-700 d-inline-block service-link">
              Learn More <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

</style>
<!--===== TECHNOLOGY SECTION =====-->
<section class="py-5 bg-white">
 <div class="container">
   <div class="text-center mb-5">
     <h2 class="font-lora font-40 lineh-60 weight-600 color-29">
       Technology and Data Services
     </h2>
     <p class="font-ks font-16 lineh-26 weight-500 color-30 mt-3 mx-auto" style="max-width: 700px;">
       Our Technology and Data Services offer customized solutions that help businesses optimize operations, gain insights, and embrace digital transformation.
     </p>
   </div>

   <div class="row justify-content-center">
     <div class="col-lg-4 col-md-6 mb-4">
       <ul class="list-unstyled">
         <li class="mb-3 d-flex align-items-start">
           <img src="assets/images/icons/check1.png" alt="check" class="me-3 mt-1">
           <span>ERP/WMS Implementation & Training</span>
         </li>
         <li class="mb-3 d-flex align-items-start">
           <img src="assets/images/icons/check1.png" alt="check" class="me-3 mt-1">
           <span>Data Analytics & Dashboards</span>
         </li>
       </ul>
     </div>

     <div class="col-lg-4 col-md-6 mb-4">
       <ul class="list-unstyled">
         <li class="mb-3 d-flex align-items-start">
           <img src="assets/images/icons/check1.png" alt="check" class="me-3 mt-1">
           <span>IT Infrastructure Consulting</span>
         </li>
         <li class="mb-3 d-flex align-items-start">
           <img src="assets/images/icons/check1.png" alt="check" class="me-3 mt-1">
           <span>Clear Scope and Goals</span>
         </li>
       </ul>
     </div>

     <div class="col-lg-4 col-md-6 mb-4">
       <ul class="list-unstyled">
         <li class="mb-3 d-flex align-items-start">
           <img src="assets/images/icons/check1.png" alt="check" class="me-3 mt-1">
           <span>System Integration & Custom Software</span>
         </li>
         <li class="mb-3 d-flex align-items-start">
           <img src="assets/images/icons/check1.png" alt="check" class="me-3 mt-1">
           <span>Problem Solving</span>
         </li>
       </ul>
     </div>
   </div>

   <div class="text-center mt-4">
     <p class="font-ks font-16 lineh-26 weight-500 color-30 mx-auto" style="max-width: 700px;">
       Your success is our priority. We work collaboratively, offering ongoing support to ensure your long-term growth.
     </p>
   </div>
 </div>
</section>


<!--=====Mobile header start=======-->
<div class="mobile-header mobile-header-4 d-block d-lg-none homepagesmall">
 <div class="container-fluid">
   <div class="col-12">
     <div class="mobile-header-elements">
       <div class="mobile-logo">
         <a href="index.html"><img src="assets/images/logo/logo7.png" alt=""></a>
       </div>
       <div class="mobile-nav-icon dots-menu">
         <i class="fa-solid fa-bars"></i>
       </div>
     </div>
   </div>
 </div>
</div>

<div class="mobile-sidebar">
  <div class="logoicons-area">
     <div class="logos">
       <img src="assets/images/logo/logo7.png" alt="">
     </div>
     <div class="menu-close">
       <i class="fa-solid fa-xmark"></i>
     </div>
   </div>
 <div class="mobile-nav">

   <ul class="mobile-nav-list">
     <li><a href="#" class="font-ks font-16 weight-500 color">Home </a>
       <ul class="sub-menu">
         <li><a href="index1.html" class="font-ks font-16 weight-500 color">Law Consulting 01</a></li>
         <li><a href="index7.html" class="font-ks font-16 weight-500 color">Law Consulting 02</a></li>
         <li><a href="index3.html" class="font-ks font-16 weight-500 color">Tax Consulting 01</a></li>
         <li><a href="index8.html" class="font-ks font-16 weight-500 color">Tax Consulting 02</a></li>
         <li><a href="index2.html" class="font-ks font-16 weight-500 color">Business Consulting 01</a></li>
         <li><a href="index5.html" class="font-ks font-16 weight-500 color">Business Consulting 02</a></li>
         <li><a href="index4.html" class="font-ks font-16 weight-500 color">Finance Consulting 01</a></li>
         <li><a href="index6.html" class="font-ks font-16 weight-500 color">Finance Consulting 02</a></li>
         <li><a href="index9.html" class="font-ks font-16 weight-500 color">Insurance Consulting 01</a></li>
         <li><a href="index10.html" class="font-ks font-16 weight-500 color">Insurance Consulting 02</a></li>
         <li><a href="index11.html" class="font-ks font-16 weight-500 color">Visa Consulting 01</a></li>
         <li><a href="index12.html" class="font-ks font-16 weight-500 color">Visa Consulting 02</a></li>
       </ul>
     </li>

     <li><a href="about.html" class="font-ks font-18 weight-600 color">About</a></li>

   <li><a href="#" class="font-ks font-16 weight-500 color">Our Services</a> 
     <ul class="sub-menu">
       <li><a href="servicev1.html" class="font-ks font-16 weight-500 color-1">Servics V1</a></li>
                 <li><a href="servicev2.html" class="font-ks font-16 weight-500 color">Servics V2</a></li>
                 <li><a href="serviceleft.html" class="font-ks font-16 weight-500 color"> Service Details Left</a></li>
                 <li><a href="serviceright.html" class="font-ks font-16 weight-500 color">Service Details Right</a></li>
                 <li><a href="servicemiddle.html" class="font-ks font-16 weight-500 color"> Single Service</a></li>
     </ul>
   </li>

     <li><a href="testimonials.html" class="font-ks font-16 weight-500 color">Case Studies </a>
       <ul class="sub-menu">
         <li><a href="casestudy1.html" class="font-ks font-16 weight-500 color-1">Case Study</a></li>
             <li><a href="caseleft.html" class="font-ks font-16 weight-500 color">Case Details Left</a></li>
             <li><a href="caseright.html" class="font-ks font-16 weight-500 color">Case Details Right</a></li>
             <li><a href="casemiddle.html" class="font-ks font-16 weight-500 color">Case Single </a></li>
       </ul >
     </li>
         <li><a href="#" class="font-ks font-16 weight-500 color"> Our Blog</a>
           <ul class="sub-menu">
             <li><a href="blog2.html" class="font-ks font-16 weight-500 color-1">Blog One</a></li>
                       <li><a href="blog3.html" class="font-ks font-16 weight-500 color">Blog Two</a></li>
                       <li><a href="blogleft.html" class="font-ks font-16 weight-500 color">Blog Details Left</a></li>
                       <li><a href="blogright.html" class="font-ks font-16 weight-500 color">BLog Details Right</a></li>
                       <li><a href="blogmiddle.html" class="font-ks font-16 weight-500 color"> Single Blog</a></li>
           </ul>
         </li>
         <li><a href="#" class="font-ks font-16 weight-00 color">Pages</a>
           <ul class="sub-menu">
                       <li><a href="testimonials.html" class="font-ks font-16 weight-500 color">Testimonials </a></li>
                       <li><a href="team.html" class="font-ks font-16 weight-500 color">Our Team</a></li>
                       <li><a href="team-details.html" class="font-ks font-16 weight-500 color">Single Team</a></li>
                       <li><a href="contact1.html" class="font-ks font-16 weight-500 color">Contact 1</a></li>
                       <li><a href="contact2.html" class="font-ks font-16 weight-500 color">Contact 2</a></li>
                       
           </ul>
         </li>
   </ul>
  <div class="allmobilesection">
   <a href="#" class="font-ks font-18 lineh-18 weight-700 color mobilemenubtn">Get Started</a>
   <div class="single-footer single-footer-menu single-footer4">
     <h3 class="font-ks font-24 lineh-24 weight-600 color margin-b margin-t24">Contact Info</h3>
     <div class="footer4-contact-info">
       <div class="contact-info-single">
         <div class="contact-info-icon">
           <img src="assets/images/icons/phone5.svg" alt="">
         </div>
         <div class="contact-info-text">
           <a href="tel:+3(924)4596512" class="font-ks font-16 lineh-26 weight-500 color-21">+3(924)4596512</a>
         </div>
       </div>

       <div class="contact-info-single">
         <div class="contact-info-icon">
           <img src="assets/images/icons/email4.svg" alt="">
         </div>
         <div class="contact-info-text">
           <a href="mailto:info@example.com" class="font-ks font-16 lineh-26 weight-500 color-21">info@example.com</a>
         </div>
       </div>

       <div class="single-footer single-footer-menu single-footer4">
         <h3 class="font-ks font-24 lineh-24 weight-600 color margin-b margin-t24">Our Location</h3>
         
         <div class="contact-info-single">
           <div class="contact-info-icon">
             <img src="assets/images/icons/location2.png" alt="">
           </div>
           <div class="contact-info-text">
             <a href="mailto:info@example.com" class="font-ks font-16 lineh-26 weight-500 color-21">55 East Birchwood Ave.Brooklyn, <br> New York 11201,United States</a>
           </div>
         </div>

       </div>
       <div class="single-footer single-footer-menu single-footer4">
         <h3 class="font-ks font-24 lineh-24 weight-600 color margin-b margin-t24">Social Links</h3>
         
         <div class="social social4-menu social4">
           <ul>
             <li>
               <a data-bs-toggle="tooltip" title="Linked in" href="#"><svg class="svg-inline--fa fa-facebook" aria-hidden="true" focusable="false" data-prefix="fab" data-icon="facebook" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M504 256C504 119 393 8 256 8S8 119 8 256c0 123.8 90.69 226.4 209.3 245V327.7h-63V256h63v-54.64c0-62.15 37-96.48 93.67-96.48 27.14 0 55.52 4.84 55.52 4.84v61h-31.28c-30.8 0-40.41 19.12-40.41 38.73V256h68.78l-11 71.69h-57.78V501C413.3 482.4 504 379.8 504 256z"></path></svg><!-- <i class="fa-brands fa-facebook"></i> Font Awesome fontawesome.com --></a>
             </li>
             <li>
               <a data-bs-toggle="tooltip" title="Facebook" href="#"><svg class="svg-inline--fa fa-linkedin-in" aria-hidden="true" focusable="false" data-prefix="fab" data-icon="linkedin-in" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M100.3 448H7.4V148.9h92.88zM53.79 108.1C24.09 108.1 0 83.5 0 53.8a53.79 53.79 0 0 1 107.6 0c0 29.7-24.1 54.3-53.79 54.3zM447.9 448h-92.68V302.4c0-34.7-.7-79.2-48.29-79.2-48.29 0-55.69 37.7-55.69 76.7V448h-92.78V148.9h89.08v40.8h1.3c12.4-23.5 42.69-48.3 87.88-48.3 94 0 111.3 61.9 111.3 142.3V448z"></path></svg><!-- <i class="fa-brands fa-linkedin-in"></i> Font Awesome fontawesome.com --></a>
             </li>
             <li>
               <a data-bs-toggle="tooltip" title="Instagram" href="#"><svg class="svg-inline--fa fa-youtube" aria-hidden="true" focusable="false" data-prefix="fab" data-icon="youtube" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" data-fa-i2svg=""><path fill="currentColor" d="M549.7 124.1c-6.281-23.65-24.79-42.28-48.28-48.6C458.8 64 288 64 288 64S117.2 64 74.63 75.49c-23.5 6.322-42 24.95-48.28 48.6-11.41 42.87-11.41 132.3-11.41 132.3s0 89.44 11.41 132.3c6.281 23.65 24.79 41.5 48.28 47.82C117.2 448 288 448 288 448s170.8 0 213.4-11.49c23.5-6.321 42-24.17 48.28-47.82 11.41-42.87 11.41-132.3 11.41-132.3s0-89.44-11.41-132.3zm-317.5 213.5V175.2l142.7 81.21-142.7 81.2z"></path></svg><!-- <i class="fa-brands fa-youtube"></i> Font Awesome fontawesome.com --></a>
             </li>
             <li>
               <a data-bs-toggle="tooltip" title="TikTok" href="#"><svg class="svg-inline--fa fa-twitter" aria-hidden="true" focusable="false" data-prefix="fab" data-icon="twitter" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M459.4 151.7c.325 4.548 .325 9.097 .325 13.65 0 138.7-105.6 298.6-298.6 298.6-59.45 0-114.7-17.22-161.1-47.11 8.447 .974 16.57 1.299 25.34 1.299 49.06 0 94.21-16.57 130.3-44.83-46.13-.975-84.79-31.19-98.11-72.77 6.498 .974 12.99 1.624 19.82 1.624 9.421 0 18.84-1.3 27.61-3.573-48.08-9.747-84.14-51.98-84.14-102.1v-1.299c13.97 7.797 30.21 12.67 47.43 13.32-28.26-18.84-46.78-51.01-46.78-87.39 0-19.49 5.197-37.36 14.29-52.95 51.65 63.67 129.3 105.3 216.4 109.8-1.624-7.797-2.599-15.92-2.599-24.04 0-57.83 46.78-104.9 104.9-104.9 30.21 0 57.5 12.67 76.67 33.14 23.72-4.548 46.46-13.32 66.6-25.34-7.798 24.37-24.37 44.83-46.13 57.83 21.12-2.273 41.58-8.122 60.43-16.24-14.29 20.79-32.16 39.31-52.63 54.25z"></path></svg><!-- <i class="fa-brands fa-x-twitter"></i>
                           Font Awesome fontawesome.com --></a>
             </li>
           </ul>
         </div>

       </div>

     </div>

   </div>
  </div>
 </div>
</div>

<!--===== CTA STARST=======-->

<!--===== CTA END=======-->

<!--===== FOOTER STARTS=======-->
<div class="footer2-section-area">
  <div class="container">
      <div class="row">
          <div class="col-lg-12">
              <div class="footer-all-padding section-padding5">
                  <div class="row">
                      <div class="col-lg-4 col-md-6">
                          <div class="footer-logo2">
                              <img src="assets/images/logo/logo4.png" alt="">
                              <p class="font-16 lineh-26 color weight-400 font-outfit margin-b24 margin-t">Include any additional information that may <br> be relevant or helpful for visitors, such as <br> FAQs, pricing options, or service packages. <br> Provide contact details.</p>
                              <div class="social2-links">
                                  <ul>
                                      <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                      <li><a href="#" class="ml1"><i class="fa-brands fa-google-plus-g"></i></a></li>
                                      <li><a href="#" class="ml1"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                      <li><a href="#" class="ml1"><i class="fa-brands fa-youtube"></i></a></li>
                                  </ul>
                              </div>
                          </div>
                      </div>
                      <div class="col-lg-2 col-md-6">
                          <div class="our-service-area">
                              <h1 class="font-20 color-21 lineh-20 font-outfit margin-b24 weight-600">Our services</h1>
                              <div class="servicefooter-list">
                                  <ul>
                                      <li><a href="#" class="font-outfit font-16 color-21 lineh-16 weight-400">Strategy Consulting</a></li>
                                      <li><a href="#" class="font-outfit font-16 color-21 lineh-16 weight-400 margin-t d-inline-block">Strategy & Planning</a></li>
                                      <li><a href="#" class="font-outfit font-16 color-21 lineh-16 weight-400 margin-t d-inline-block">Marketing & Sales</a></li>
                                      <li><a href="#" class="font-outfit font-16 color-21 lineh-16 weight-400 margin-t d-inline-block">IT Consulting</a></li>
                                      <li><a href="#" class="font-outfit font-16 color-21 lineh-16 weight-400 margin-t d-inline-block">Change Managment</a></li>
                                      <li><a href="#" class="font-outfit font-16 color-21 lineh-16 weight-400 margin-t d-inline-block">Process Improvement</a></li>
                                  </ul>
                              </div>
                          </div>
                      </div>
                      <div class="col-lg-1"></div>
                      <div class="col-lg-2 col-md-6">
                          <div class="our-service-area">
                              <h1 class="font-20 color-21 lineh-20 font-outfit margin-b24 weight-600">Useful Links</h1>
                              <div class="servicefooter-list">
                                <ul>
                                  <li><a href="index.html" class="font-outfit font-16 color-21 lineh-16 weight-400">Home</a></li>
                                  <li><a href="about.html" class="font-outfit font-16 color-21 lineh-16 weight-400 margin-t d-inline-block">About Us </a></li>
                                  <li><a href="services.php" class="font-outfit font-16 color-21 lineh-16 weight-400 margin-t d-inline-block">Our Services</a></li>
                                  
                                  
                                  <li><a href="contact.html" class="font-outfit font-16 color-21 lineh-16 weight-400 margin-t d-inline-block">Contact</a></li>
                              </ul>
                              </div>
                          </div>
                      </div>
                      <div class="col-lg-3 col-md-6">
                          <div class="contact-footer">
                              <h1 class="font-20 color-21 lineh-20 font-outfit margin-b24 weight-600">Contact Us</h1>
                              <div class="email4">
                                  <img src="assets/images/icons/email4.svg" alt="">
                                  <a href="mailto:info@taxvice.com" class="font-16 lineh-24 color-21 weight-400 font-outfit">info@taxvice.com</a>
                              </div>
                              <div class="email4 margin-t">
                                  <img src="assets/images/icons/location3.svg" alt="">
                                  <a href="mailto:info@taxvice.com" class="font-16 lineh-24 color-21 weight-400 font-outfit">8708 Technology Forest Pl Suite 125 -G, The Woodlands, TX 77381</a>
                              </div>
                              <div class="email4 margin-t">
                                  <img src="assets/images/icons/phone5.svg" alt="">
                                  <a href="tel:123-456-7890" class="font-16 lineh-24 color-21 weight-400 font-outfit">123-456-7890</a>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </div>
  <div class="border-10"></div>
  <div class="copyright">
      <div class="row">
          <div class="col-lg-12 text-center">
              <div class="copyright1">
                  <p class="font-outfit font-16 lineh-26 weight-400 ">© 2025 SmartStock. All Rights Reserved</p>
              </div>
          </div>
      </div>
  </div>
  <img src="assets/images/elementor/elementor14.png" alt="" class="elementor-14">
</div>
<!--=====Mobile header start=======-->
<div class="mobile-header mobile-header-4 d-block d-lg-none homepagesmall">
 <div class="container-fluid">
   <div class="col-12">
     <div class="mobile-header-elements">
       <div class="mobile-logo">
         <a href="index.php"><img src="assets/images/logo/logo7.png" alt=""></a>
       </div>
       <div class="mobile-nav-icon dots-menu">
         <i class="fa-solid fa-bars"></i>
       </div>
     </div>
   </div>
 </div>
</div>




<!--===== Mobile header end=======-->
<!--===== FOOTER END=======-->

  <!--=====JS=======-->
  <script src="assets/js/plugins/bootstrap.min.js"></script>
  <script src="assets/js/plugins/swiper.bundle.js"></script>
  <script src="assets/js/plugins/owl.carousel.min.js"></script>
  <script src="assets/js/plugins/jquery-modal-video.min.js"></script>
  <script src="assets/js/plugins/fontawesome.js"></script>
  <script src="assets/js/plugins/counter.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script src="assets/js/plugins/jquery.nice-select.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.lazyload/1.9.1/jquery.lazyload.min.js"></script>
  <script src="assets/js/plugins/jquery.lineProgressbar.js"></script>
  <script src="assets/js/plugins/isotope.pkgd.min.js"></script>
  <script src="assets/js/plugins/propper.min.js"></script>
  <script src="https://unpkg.com/imagesloaded@5/imagesloaded.pkgd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.imagesloaded/5.0.0/imagesloaded.pkgd.min.js"></script>
  <script src="assets/js/plugins/tippy.js"></script>
  <script src="assets/js/plugins/jquery.nice-select.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz9ATKxIep9tiCxS/Z9fNfEXiDAYTujMAeBAsjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous"></script>
  <script src="assets/js/plugins/mobilemenu.js"></script>
   <script src="assets/js/main.js"></script>
    

</body>
</html>