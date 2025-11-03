@extends('admin.layout')

@section('content')

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Vaccination Report</title>
  
  <!-- ✅ Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color:#f8f9fa;">

<div class="container mt-5 py-5" style="width: 750px;">
    <!-- Page Header -->
    <div class="text-center mb-4 ">
      <h2 class="fw-bold text-muted">Vaccination Report</h2>
      <p class="text-muted">View child vaccination details (Date-wise Report)</p>
    </div>

    <!-- Filter Form -->
    <div class="card shadow-sm mb-4">
      <div class="card-body">
        <form class="row g-3 align-items-end">
          <div class="col-md-4">
            <label for="childName" class="form-label">Child Name</label>
            <input type="text" id="childName" class="form-control" placeholder="Enter child name">
          </div>
          <div class="col-md-3">
            <label for="fromDate" class="form-label">From Date</label>
            <input type="date" id="fromDate" class="form-control">
          </div>
          <div class="col-md-3">
            <label for="toDate" class="form-label">To Date</label>
            <input type="date" id="toDate" class="form-control">
          </div>
          <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-primary">Filter</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Report Table -->
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="card-title mb-3 text-secondary">Vaccination Details</h5>
        <div class="table-responsive">
          <table class="table table-striped table-bordered align-middle">
            <thead class="table-primary">
              <tr>
                <th>#</th>
                <th>Child Name</th>
                <th>Vaccine Name</th>
                <th>Date of Vaccination</th>
                <th>Status</th>
                <th>Remarks</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>1</td>
                <td>Ayesha Khan</td>
                <td>BCG</td>
                <td>2025-01-12</td>
                <td><span class="badge bg-success">Vaccinated</span></td>
                <td>On schedule</td>
              </tr>
              <tr>
                <td>2</td>
                <td>Ali Raza</td>
                <td>Polio</td>
                <td>2025-02-08</td>
                <td><span class="badge bg-warning text-dark">Pending</span></td>
                <td>Awaiting appointment</td>
              </tr>
              <tr>
                <td>3</td>
                <td>Sara Ahmed</td>
                <td>MMR</td>
                <td>2025-03-20</td>
                <td><span class="badge bg-success">Vaccinated</span></td>
                <td>Completed</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- ✅ Bootstrap JS (optional for functionality) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>


@endsection