@extends('parent.layout')

@section('content')


    <!-- ✅ Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>

  <body class="bg-light">
    <!-- 💉 Report Table -->
   <div class="container mt-5 py-5" style="width: 750px;">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h5 class="mb-3 text-center text-secondary">Infant Vaccination Record</h5>

          <table class="table table-bordered table-striped align-middle text-center">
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
                <td>Ayaan Ali</td>
                <td>Polio</td>
                <td>12 Sep 2025</td>
                <td><span class="badge bg-success">Completed</span></td>
                <td>On time</td>
              </tr>
              <tr>
                <td>2</td>
                <td>Ayaan Ali</td>
                <td>Hepatitis B</td>
                <td>25 Sep 2025</td>
                <td><span class="badge bg-success">Completed</span></td>
                <td>Next dose after 6 months</td>
              </tr>
              <tr>
                <td>3</td>
                <td>Ayaan Ali</td>
                <td>BCG</td>
                <td>02 Oct 2025</td>
                <td><span class="badge bg-warning text-dark">Pending</span></td>
                <td>Revisit required</td>
              </tr>
              <tr>
                <td>4</td>
                <td>Ayaan Ali</td>
                <td>Influenza</td>
                <td>10 Oct 2025</td>
                <td><span class="badge bg-danger">Missed</span></td>
                <td>Reschedule appointment</td>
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