  <?php 
  // Check if the user is logged in or not
    if(!isset($_COOKIE['user'])) {
      header('location: login');
      exit;
    }

  ?><!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    
    <a href="../" class="brand-link">
     <img src="../assets/img/icons/icon2.png" alt="" class="brand-image">
      <span class="brand-text font-weight-light">Admin Dashboard</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="dist/img/user.png" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="profile" class="d-block">Profile</a>
        </div>
      </div>
      
      <?php $cur_page = substr($_SERVER["SCRIPT_NAME"],strrpos($_SERVER["SCRIPT_NAME"],"/")+1); ?>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item">
            <a href="index" class="nav-link <?php if($cur_page == 'index.php') {echo 'active';} ?>">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Dashboard
              </p>
            </a>
          </li>

          <li class="nav-item"> 
            <a href="contact" class="nav-link <?php if($cur_page == 'contact.php') {echo 'active';}  ?>">
              <i class="nav-icon fas fa-arrow-circle-right"></i>
              <p>
                Messages
              </p>
            </a>
          </li>
        
         


        <li class="nav-item">
        <a href="Category" class="nav-link <?php if($cur_page == 'category.php') {echo 'active';} ?>">
          <i class="nav-icon fas fa-arrow-circle-right"></i>
          <p>
          services category
          </p>
        </a>
      </li>


      <li class="nav-item">
      <a href="services" class="nav-link <?php if($cur_page == 'services.php') {echo 'active';} ?>">
        <i class="nav-icon fas fa-arrow-circle-right"></i>
        <p>
        Services
        </p>
      </a>
    </li>

  <li class="nav-item">
  <a href="subservices" class="nav-link <?php if($cur_page == 'subservices.php') {echo 'active';} ?>">
    <i class="nav-icon fas fa-arrow-circle-right"></i>
    <p>
    Sub Services
    </p>
  </a>
</li>



  <li class="nav-item">
  <a href="Book" class="nav-link <?php if($cur_page == 'Book.php') {echo 'active';} ?>">
    <i class="nav-icon fas fa-arrow-circle-right"></i>
    <p>
    Book
    </p>
  </a>
</li>

    <li class="nav-item">
    <a href="testimonial" class="nav-link <?php if($cur_page == 'testimonial.php') {echo 'active';} ?>">
      <i class="nav-icon fas fa-arrow-circle-right"></i>
      <p>
      Testimonial
      </p>
    </a>
  </li>

  
  <li class="nav-item">
    <a href="settings" class="nav-link <?php if($cur_page == 'settings.php') {echo 'active';} ?>">
      <i class="nav-icon fas fa-arrow-circle-right"></i>
      <p>
        Settings
      </p>
    </a>
  </li>

      
 
  
          <li class="nav-item">
            <a href="logout" class="nav-link">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>
                Logout
              </p>
            </a>
          </li>
          <li class="nav-header"></li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
