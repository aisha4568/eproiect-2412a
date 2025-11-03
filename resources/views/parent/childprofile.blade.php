@extends('parent.layout')

@section('content')



  <!-- ✅ Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color:#f8f9fa;">

 <div class="container mt-5 py-5" style="width: 750px;">
    <div class="card shadow-lg border-0 rounded-4">
      <div class="card-body p-4">
        <h3 class="text-center text-primary mb-4 fw-bold">Add Child Details</h3>

    <form action="{{ route('record_data') }}" method="POST" enctype="multipart/form-data">
    @csrf


          <div class="row g-3">
            <!-- Child Name -->
            <div class="col-md-6">
              <label for="childName" class="form-label fw-semibold">Child Name</label>
              <input type="text" class="form-control" id="childName" name="name" placeholder="Enter child's full name" required>
            </div>

            <!-- Age -->
            <div class="col-md-6">
              <label for="age" class="form-label fw-semibold">Age</label>
              <input type="number" class="form-control" id="age" name="age" placeholder="Enter child's age" required>
            </div>

            <!-- Gender -->
            <div class="col-md-6">
              <label for="gender" class="form-label fw-semibold">Gender</label>
              <select class="form-select"  name="gender" required>
                <option selected disabled>Choose...</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
              </select>
            </div>

            <!-- Vaccine Type -->
            <div class="col-md-6">
              <label for="vaccineType" class="form-label fw-semibold">Vaccine Type</label>
              <select class="form-select"  name="vaccinetype" required>
                <option selected disabled>Select Vaccine</option>
                <option value="Corona">Corona</option>
                <option value="Polio">Polio</option>
                <option value="Pentavalent">Pentavalent</option>
                <option value="Dengue">Dengue</option>
                <option value="HPV">HPV</option>
              </select>
            </div>

            <!-- Image Upload -->
            <div class="col-md-12">
              <label for="image" class="form-label fw-semibold">Child Image</label>
              <input class="form-control" type="file"  name="image" accept="image/*" required>
            </div>

            <!-- Submit Button -->
            <div class="col-12 text-center mt-4">
              <button type="submit" class="btn btn-primary px-4">Submit</button>
              {{-- <button type="reset" class="btn btn-secondary px-4 ms-2">Reset</button> --}}
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- ✅ Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>



@endsection