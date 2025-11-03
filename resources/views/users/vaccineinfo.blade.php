@extends('users.master')
@section('content')
  <!-- vaccine info section -->

<!-- vaccine info -->

<section id="vaccine-info-section">

  <div class="container">
    <h2 class="section-title">Vaccine Information</h2>

    <!-- 🔍 Search Bar -->
    <div class="search-box">
      <input type="text" id="searchInput" class="form-control" placeholder="Search vaccines...">
    </div>

    <!-- 💉 Vaccine Cards -->
    <div class="row" id="vaccineCards">
      
      <!-- Card 1 -->
      <div class="col-md-4 vaccine-card">
        <div class="card h-100">
          <div class="card-body">
            <h5 class="card-title">BCG</h5>
            <p class="card-text">Prevents <strong>Tuberculosis (TB)</strong></p>
            <span class="badge badge-age">At Birth</span>
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-4 vaccine-card">
        <div class="card h-100">
          <div class="card-body">
            <h5 class="card-title">OPV (Oral Polio Vaccine)</h5>
            <p class="card-text">Prevents <strong>Polio</strong></p>
            <span class="badge badge-age">Birth, 6w, 10w, 14w</span>
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-md-4 vaccine-card">
        <div class="card h-100">
          <div class="card-body">
            <h5 class="card-title">Pentavalent (DTP-HepB-Hib)</h5>
            <p class="card-text">Prevents <strong>Diphtheria, Tetanus, Pertussis, Hep B, Hib</strong></p>
            <span class="badge badge-age">6w, 10w, 14w</span>
          </div>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="col-md-4 vaccine-card">
        <div class="card h-100">
          <div class="card-body">
            <h5 class="card-title">Measles / MR / MMR</h5>
            <p class="card-text">Prevents <strong>Measles, Mumps, Rubella</strong></p>
            <span class="badge badge-age">9m, 15m</span>
          </div>
        </div>
      </div>

      <!-- Card 5 -->
      <div class="col-md-4 vaccine-card">
        <div class="card h-100">
          <div class="card-body">
            <h5 class="card-title">HPV</h5>
            <p class="card-text">Prevents <strong>Human papillomavirus (Cervical Cancer)</strong></p>
            <span class="badge badge-age">9–14 years</span>
          </div>
        </div>
      </div>

          <!-- Card 6 -->
      <div class="col-md-4 vaccine-card">
        <div class="card h-100">
          <div class="card-body">
            <h5 class="card-title">Coronavirus</h5>
            <p class="card-text">Prevents <strong>

Protects against Coronavirus (COVID-19), helping prevent infection and severe illness in individuals .</strong></p>
            <span class="badge badge-age">14-50 years</span>
          </div>
        </div>
      </div>

    </div>
  </div>
  


</section>



 
   


@endsection