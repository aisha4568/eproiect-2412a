@extends('users.master')
@section('content')
<!-- contact section -->
<section class="ftco-section contact-section" id="contact-section">
  <div class="container">

    <!-- Heading -->
    <div class="row justify-content-center mb-5 pb-3">
      <div class="col-md-7 heading-section text-center ftco-animate">
        <h2 class="mb-4">Contact Us</h2>
        <p>Get in touch with us for any queries or vaccination appointments for your child.</p>
      </div>
    </div>

    <!-- Contact Info Boxes -->
    <div class="row d-flex contact-info mb-5">
      <div class="col-md-6 col-lg-3 d-flex ftco-animate">
        <div class="align-self-stretch box p-4 text-center bg-light">
          <div class="icon d-flex align-items-center justify-content-center">
            <span class="icon-map-signs"></span>
          </div>
          <h3 class="mb-4">Address</h3>
          <p>198 West 21st Street, Suite 721, New York, NY 10016</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-3 d-flex ftco-animate">
        <div class="align-self-stretch box p-4 text-center bg-light">
          <div class="icon d-flex align-items-center justify-content-center">
            <span class="icon-phone2"></span>
          </div>
          <h3 class="mb-4">Contact Number</h3>
          <p><a href="tel://1234567920">+1 1235 2355 98</a></p>
        </div>
      </div>

      <div class="col-md-6 col-lg-3 d-flex ftco-animate">
        <div class="align-self-stretch box p-4 text-center bg-light">
          <div class="icon d-flex align-items-center justify-content-center">
            <span class="icon-paper-plane"></span>
          </div>
          <h3 class="mb-4">Email Address</h3>
          <p><a href="mailto:info@yoursite.com">info@yoursite.com</a></p>
        </div>
      </div>

      <div class="col-md-6 col-lg-3 d-flex ftco-animate">
        <div class="align-self-stretch box p-4 text-center bg-light">
          <div class="icon d-flex align-items-center justify-content-center">
            <span class="icon-globe"></span>
          </div>
          <h3 class="mb-4">Website</h3>
          <p><a href="#">yoursite.com</a></p>
        </div>
      </div>
    </div>
<!-- ✅ Contact Form Section -->
<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white text-center">
          <h4 class="mb-0">📩 Contact Us</h4>
        </div>
        <div class="card-body bg-light">
          <form action="#" class="p-4">
            <div class="mb-3">
              <input type="text" class="form-control form-control-lg" placeholder="Your Name">
            </div>
            <div class="mb-3">
              <input type="email" class="form-control form-control-lg" placeholder="Your Email">
            </div>
            <div class="mb-3">
              <input type="text" class="form-control form-control-lg" placeholder="Subject">
            </div>
            <div class="mb-3">
              <textarea class="form-control form-control-lg" rows="5" placeholder="Message"></textarea>
            </div>
            <div class="text-center">
              <button type="submit" class="btn btn-primary btn-lg px-5">Send Message</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>


       <!-- map -->
 
<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white text-center">
          <h5 class="mb-0">📍 Our Location</h5>
        </div>
        <div class="card-body p-0">
          <div class="ratio ratio-16x9">
            <iframe
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3619.902486750547!2d67.02166070810206!3d24.86717984490193!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33e6b1566c46f%3A0x65318f4eb62c7aa8!2sAptech%20Computer%20Education%20Garden%20Center!5e0!3m2!1sen!2s!4v1762086177241!5m2!1sen!2s"
              width="100%"
              height="450"
              style="border:0;"
              allowfullscreen=""
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade">
            </iframe>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


    
</section>
@endsection