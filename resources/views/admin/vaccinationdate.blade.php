@extends('admin.layout')

@section('content')


  <!-- ✅ Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  
</head>
<body>


  <!-- Vaccination Table -->
  <div class="container mt-5 py-5" style="width: 750px;">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="mb-4 text-center text-primary">Your Child's Vaccination Schedule</h5>
        <table class="table table-striped table-bordered align-middle text-center">
          <thead class="table-primary">
            <tr>
              <th>#</th>
              <th>Child Name</th>
              <th>Vaccine Name</th>
              <th>Vaccination Date</th>
              <th>Status</th>
              <th>Remarks</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>1</td>
              <td>Ali Khan</td>
              <td>Polio</td>
              <td>15 Nov 2025</td>
              <td><span class="badge bg-warning text-dark">Pending</span></td>
              <td>Bring vaccination card</td>
            </tr>
            <tr>
              <td>2</td>
              <td>Fatima Noor</td>
              <td>Hepatitis B</td>
              <td>18 Nov 2025</td>
              <td><span class="badge bg-info text-dark">Scheduled</span></td>
              <td>Clinic A, 10 AM</td>
            </tr>
            <tr>
              <td>3</td>
              <td>Ahmed Raza</td>
              <td>BCG</td>
              <td>20 Nov 2025</td>
              <td><span class="badge bg-success">Completed</span></td>
              <td>All good</td>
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