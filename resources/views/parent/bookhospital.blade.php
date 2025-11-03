@extends('parent.layout')

@section('content')



  <!-- ✅ Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</head>
<body>
<div class="container mt-5 py-5" style="width: 750px;">
    <div class="row">
      <!-- Hospital Card 1 -->
      <div class="col-md-4 mb-4">
        <div class="card p-3">
          {{-- <img src="https://via.placeholder.com/350x200" class="card-img-top rounded" alt="Hospital 1"> --}}
          <div class="card-body text-center">
            <h5 class="card-title">City Care Hospital</h5>
            <p class="card-text">Address: Model Town, Lahore<br>Contact: 042-9876543</p>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bookingModal">Book Now</button>
          </div>
        </div>
      </div>

      <!-- Hospital Card 2 -->
      <div class="col-md-4 mb-4">
        <div class="card p-3">
          {{-- <img src="https://via.placeholder.com/350x200" class="card-img-top rounded" alt="Hospital 2"> --}}
          <div class="card-body text-center">
            <h5 class="card-title">Health Plus Clinic</h5>
            <p class="card-text">Address: Gulberg, Lahore<br>Contact: 042-1234567</p>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bookingModal">Book Now</button>
          </div>
        </div>
      </div>

      <!-- Hospital Card 3 -->
      <div class="col-md-4 mb-4">
        <div class="card p-3">
          {{-- <img src="https://via.placeholder.com/350x200" class="card-img-top rounded" alt="Hospital 3"> --}}
          <div class="card-body text-center">
            <h5 class="card-title">Shifa Medical Center</h5>
            <p class="card-text">Address: Johar Town, Lahore<br>Contact: 042-7654321</p>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bookingModal">Book Now</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Booking Modal -->
  <div class="modal fade" id="bookingModal" tabindex="-1" aria-labelledby="bookingModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="bookingModalLabel">Book Vaccine Schedule</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <form>
            <div class="mb-3">
              <label for="childName" class="form-label">Child Name</label>
              <input type="text" class="form-control" id="childName" placeholder="Enter child name" required>
            </div>
            <div class="mb-3">
              <label for="vaccineDate" class="form-label">Preferred Date</label>
              <input type="date" class="form-control" id="vaccineDate" required>
            </div>
            <div class="mb-3">
              <label for="hospitalName" class="form-label">Hospital</label>
              <input type="text" class="form-control" id="hospitalName" placeholder="Selected hospital" readonly>
            </div>
            <button type="submit" class="btn btn-success w-100">Confirm Booking</button>
          </form>
        </div>
      </div>
    </div>
  </div>


</body>
</html>
@endsection