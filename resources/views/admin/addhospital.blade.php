@extends('admin.layout')

@section('content')


  <!-- ✅ Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
  <!-- Form Section -->
  <div class="container mt-5 mb-5" style="max-width: 700px;">
    <div class="card shadow-sm">
      <div class="card-body">
        <h4 class="mb-4 text-center text-primary">Hospital Registration Form</h4>

        <form action="#" method="post">
          <div class="mb-3">
            <label for="hospitalName" class="form-label">Hospital Name</label>
            <input type="text" class="form-control" id="hospitalName" placeholder="Enter hospital name" required>
          </div>

          <div class="mb-3">
            <label for="hospitalAddress" class="form-label">Address</label>
            <textarea class="form-control" id="hospitalAddress" rows="3" placeholder="Enter hospital address" required></textarea>
          </div>

          <div class="mb-3">
            <label for="hospitalPhone" class="form-label">Phone Number</label>
            <input type="tel" class="form-control" id="hospitalPhone" placeholder="e.g. +92 300 1234567" required>
          </div>

          <div class="mb-3">
            <label for="hospitalEmail" class="form-label">Email</label>
            <input type="email" class="form-control" id="hospitalEmail" placeholder="e.g. info@hospital.com" required>
          </div>

          <div class="mb-3">
            <label for="hospitalLocation" class="form-label">Location</label>
            <input type="text" class="form-control" id="hospitalLocation" placeholder="Enter city or area" required>
          </div>

          <div class="mb-4">
            <label for="hospitalStatus" class="form-label">Status</label>
            <select class="form-select" id="hospitalStatus" required>
              <option value="">Select status</option>
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>

          <div class="text-center">
            <button type="submit" class="btn btn-primary">Add Hospital</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- ✅ Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>


@endsection