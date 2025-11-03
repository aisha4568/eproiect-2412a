@extends('admin.layout')

@section('content')


    <!-- ✅ Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body class="bg-light">


    <!-- 🧾 Hospital Table Section -->
    <div class="container mt-5 py-5" style="width: 750px;">
      <div class="card shadow-sm">
        <div class="card-body">
          <table class="table table-bordered table-striped align-middle">
            <thead class="table-primary text-center">
              <tr>
                <th>#</th>
                <th>Hospital Name</th>
                <th>Address</th>
                <th>Location</th>
                <th>Contact</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody class="text-center">
              <tr>
                <td>1</td>
                <td>City Health Center</td>
                <td>Main Road, Lahore</td>
                <td>Lahore</td>
                <td>042-1234567</td>
                <td><span class="badge bg-success">Available</span></td>
              </tr>
              <tr>
                <td>2</td>
                <td>Hope Medical Clinic</td>
                <td>Model Town, Karachi</td>
                <td>Karachi</td>
                <td>021-9876543</td>
                <td><span class="badge bg-warning text-dark">Limited</span></td>
              </tr>
              <tr>
                <td>3</td>
                <td>National Hospital</td>
                <td>Faisal Avenue, Islamabad</td>
                <td>Islamabad</td>
                <td>051-4567890</td>
                <td><span class="badge bg-danger">Unavailable</span></td>
              </tr>
              <tr>
                <td>4</td>
                <td>Sehat Clinic</td>
                <td>Shahra-e-Faisal, Karachi</td>
                <td>Karachi</td>
                <td>021-1122334</td>
                <td><span class="badge bg-success">Available</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- ✅ Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

@endsection