<!DOCTYPE html>
<html lang="en">
<head>
  
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Vaxify - Free Bootstrap 4 Template by Colorlib</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="assests/css/open-iconic-bootstrap.min.css">
    <link rel="stylesheet" href="assests/css/animate.css">
    <link rel="stylesheet" href="assests/css/owl.carousel.min.css">
    <link rel="stylesheet" href="assests/css/owl.theme.default.min.css">
    <link rel="stylesheet" href="assests/css/magnific-popup.css">
    <link rel="stylesheet" href="assests/css/aos.css">
    <link rel="stylesheet" href="assests/css/ionicons.min.css">
    <link rel="stylesheet" href="assests/css/flaticon.css">
    <link rel="stylesheet" href="assests/css/icomoon.css">
    <link rel="stylesheet" href="assests/css/style.css">
</head>
<body data-spy="scroll" data-target=".site-navbar-target" data-offset="300">

    <!-- Top Bar -->
    <div class="py-1 bg-black top">
        <div class="container">
            <div class="row no-gutters d-flex align-items-center px-md-0">
                <div class="col-lg-12 d-block">
                    <div class="row d-flex">
                        <div class="col-md pr-4 d-flex topper align-items-center">
                            <div class="icon mr-2 d-flex justify-content-center align-items-center">
                                <span class="icon-phone2"></span>
                            </div>
                            <span class="text">+92-123-4444444</span>
                        </div>
                        <div class="col-md pr-4 d-flex topper align-items-center">
                            <div class="icon mr-2 d-flex justify-content-center align-items-center">
                                <span class="icon-paper-plane"></span>
                            </div>
                            <span class="text">info@vaxify.com</span>
                        </div>
                        <div class="col-md-5 pr-4 d-flex topper align-items-center text-lg-right justify-content-end">
                            <p class="mb-0 register-link">
                                <!-- <a href="#" class="mr-3">Sign Up</a>
                                <a href="#">Sign In</a> -->
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Navbar -->
   <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light site-navbar-target" id="ftco-navbar">
  <div class="container">
    <a class="navbar-brand" href="{{ route('index') }}">Vaxify</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="oi oi-menu"></span> Menu
    </button>

    <div class="collapse navbar-collapse" id="ftco-nav">
      <ul class="navbar-nav ml-auto">
        <li class="nav-item"><a href="{{route('index')}}" class="nav-link">HOME</a></li>
        <li class="nav-item"><a href="{{route('about')}}" class="nav-link">ABOUT</a></li>
        <li class="nav-item"><a href="{{route('vaccineinfo')}}" class="nav-link">VACCINE INFO</a></li>
        <li class="nav-item"><a href="{{route('shedule')}}" class="nav-link">SCHEDULE</a></li>
        <li class="nav-item"><a href="{{route('doctor')}}" class="nav-link">DOCTORS</a></li>
        <li class="nav-item"><a href="{{route('blog')}}" class="nav-link">BLOG</a></li>
        <li class="nav-item"><a href="{{route('faqs')}}" class="nav-link">FAQS</a></li>
        <li class="nav-item"><a href="{{route('contact')}}" class="nav-link">CONTACT</a></li>

        {{-- Auth Section --}}
        @if(Auth::check())
          <li class="nav-item">
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="btn btn-primary btn-sm ml-2">Logout</button>
            </form>
          </li>
        @else
          <li class="nav-item"><a href="{{ route('register') }}" class="btn btn-primary btn-sm ml-2">Register</a></li>
          <li class="nav-item"><a href="{{ route('login') }}" class="btn btn-primary btn-sm ml-2">Login</a></li>
        @endif
      </ul>
    </div>
  </div>
</nav>


@yield('content')

{{-- footer section --}}

 <footer class="ftco-footer ftco-section img" style="background-image: url('assests/images/footer-bg.jpg');">
  <div class="overlay"></div>
  <div class="container-fluid px-md-5">

    <div class="row mb-5">

      <!-- About -->
      <div class="col-md ftco-footer-widget mb-4">
        <h2 class="ftco-heading-2">Vaxify</h2>
        <p>Helping parents track and manage their child’s vaccinations with ease and care.</p>
        <ul class="ftco-footer-social list-unstyled mt-5">
          <li class="ftco-animate"><a href="#"><span class="icon-twitter"></span></a></li>
          <li class="ftco-animate"><a href="#"><span class="icon-facebook"></span></a></li>
          <li class="ftco-animate"><a href="#"><span class="icon-instagram"></span></a></li>
        </ul>
      </div>

      <!-- Vaccines -->
      <div class="col-md ftco-footer-widget mb-4 ml-md-4">
        <h2 class="ftco-heading-2">Vaccines</h2>
        <ul class="list-unstyled">
          <li><a href="#"><span class="icon-long-arrow-right mr-2"></span>BCG</a></li>
          <li><a href="#"><span class="icon-long-arrow-right mr-2"></span>OPV</a></li>
          <li><a href="#"><span class="icon-long-arrow-right mr-2"></span>Pentavalent</a></li>
          <li><a href="#"><span class="icon-long-arrow-right mr-2"></span>MMR</a></li>
          <li><a href="#"><span class="icon-long-arrow-right mr-2"></span>HPV</a></li>
        </ul>
      </div>

      <!-- Useful Links -->
      <div class="col-md ftco-footer-widget mb-4 ml-md-4">
        <h2 class="ftco-heading-2">Quick Links</h2>
        <ul class="list-unstyled">
          <li><a href="#home-section"><span class="icon-long-arrow-right mr-2"></span>Home</a></li>
          <li><a href="#about-section"><span class="icon-long-arrow-right mr-2"></span>About</a></li>
          <li><a href="#vaccine_info_section"><span class="icon-long-arrow-right mr-2"></span>Vaccine Info</a></li>
          <li><a href="#schedule-chart-section"><span class="icon-long-arrow-right mr-2"></span>Schedule</a></li>
          <li><a href="#doctor-section"><span class="icon-long-arrow-right mr-2"></span>Doctors</a></li>
          <li><a href="#contact-section"><span class="icon-long-arrow-right mr-2"></span>Contact</a></li>
        </ul>
      </div>

      <!-- Services -->
      <div class="col-md ftco-footer-widget mb-4">
        <h2 class="ftco-heading-2">Services</h2>
        <ul class="list-unstyled">
          <li><a href="#"><span class="icon-long-arrow-right mr-2"></span>Vaccination Tracking</a></li>
          <li><a href="#"><span class="icon-long-arrow-right mr-2"></span>Reminders & Alerts</a></li>
          <li><a href="#"><span class="icon-long-arrow-right mr-2"></span>Child Health Monitoring</a></li>
          <li><a href="#"><span class="icon-long-arrow-right mr-2"></span>Appointment Booking</a></li>
        </ul>
      </div>

      <!-- Contact Info -->
      <div class="col-md ftco-footer-widget mb-4">
        <h2 class="ftco-heading-2">Contact Us</h2>
        <div class="block-23 mb-3">
          <ul>
            <li><span class="icon icon-map-marker"></span><span class="text">123 Vaccination St, Health City, Pakistan</span></li>
            <li><a href="tel:+923001234567"><span class="icon icon-phone"></span><span class="text">+92 300 1234567</span></a></li>
            <li><a href="mailto:info@vaxify.com"><span class="icon icon-envelope pr-4"></span><span class="text">info@vaxify.com</span></a></li>
          </ul>
        </div>
      </div>

    </div>

    <!-- Copyright -->
    <div class="row">
      <div class="col-md-12 text-center">
        <p>
          &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved | Made with <i class="icon-heart color-danger" aria-hidden="true"></i> by Vaxify
        </p>
      </div>
    </div>

  </div>
</footer>

    
  

  <!-- loader -->
  <!-- <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px"><circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/><circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00"/></svg></div> -->


  <script src="assests/js/jquery.min.js"></script>
  <script src="assests/js/jquery-migrate-3.0.1.min.js"></script>
  <script src="assests/js/popper.min.js"></script>
  <script src="assests/js/bootstrap.min.js"></script>
  <script src="assests/js/jquery.easing.1.3.js"></script>
  <script src="assests/js/jquery.waypoints.min.js"></script>
  <script src="assests/js/jquery.stellar.min.js"></script>
  <script src="assests/js/owl.carousel.min.js"></script>
  <script src="assests/js/jquery.magnific-popup.min.js"></script>
  <script src="assests/js/aos.js"></script>
  <script src="assests/js/jquery.animateNumber.min.js"></script>
  <script src="assests/js/scrollax.min.js"></script>
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
  <script src="assests/js/google-map.js"></script>
  
  <script src="assests/js/main.js"></script>
    
  </body>
</html>