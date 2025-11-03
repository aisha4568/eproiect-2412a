@extends('admin.layout')

@section('content')

  <!-- ✅ Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
  <!-- Vaccine Table -->
  <div class="container mt-5 py-5" style="width: 750px;">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="mb-4 text-center text-success">Vaccine Availability</h5>
        <table class="table table-bordered table-striped">
          <thead class="table-success">
            <tr>
              <th>Id</th>
              <th>Vaccine Name</th>
              <th>Dose</th>
              <th>Status</th>
              <th>Remarks</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>1</td>
              <td>Polio</td>
              <td>1st Dose</td>
            <td><span class="badge bg-success">Available</span></td>
              <td>In stock - 250 doses</td>
            </tr>
            <tr>
              <td>2</td>
              <td>Hepatitis B</td>
              <td>2nd Dose</td>
            <td><span class="badge bg-danger">Unavailable</span></td>
              <td>Expected next week</td>
            </tr>
            <tr>
              <td>3</td>
              <td>Dengue</td>
              <td>Single</td>
             <td><span class="badge bg-success">Available</span></td>
              <td>In stock - 500 doses</td>
            </tr>
            <tr>
              <td>4</td>
              <td>Corona</td>
              <td>Single</td>
               <td><span class="badge bg-warning text-dark">Low Stock</span></td>
              <td>Only 6 doses left</td>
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