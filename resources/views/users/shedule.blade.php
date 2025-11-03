@extends('users.master')
@section('content')
<!-- ✅ Schedule Chart Section -->
<!-- ✅ Child Immunization Schedule Chart - Professional Layout -->
<section id="schedule-chart-section" class="ftco-section bg-light">
  <div class="container">
    <div class="row justify-content-center mb-4">
      <div class="col-md-10 text-center heading-section ftco-animate">
        <h2 class="mb-3 text-primary">Child Immunization Schedule</h2>
        <p class="lead text-muted">
          This recommended schedule ensures children receive essential vaccines at the right age,
          helping protect them from serious preventable diseases.
        </p>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table table-bordered table-striped text-center bg-white shadow-sm">
        <thead class="thead-dark">
          <tr>
            <th scope="col">Age</th>
            <th scope="col">Vaccines to be Given</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><strong>At Birth</strong></td>
            <td>BCG, OPV-0, Hepatitis B (Birth Dose)</td>
          </tr>
          <tr>
            <td><strong>6 Weeks</strong></td>
            <td>OPV-1, Pentavalent-1, PCV-1, Rotavirus-1</td>
          </tr>
          <tr>
            <td><strong>10 Weeks</strong></td>
            <td>OPV-2, Pentavalent-2, PCV-2, Rotavirus-2</td>
          </tr>
          <tr>
            <td><strong>14 Weeks</strong></td>
            <td>OPV-3, Pentavalent-3, PCV-3, IPV</td>
          </tr>
          <tr>
            <td><strong>9 Months</strong></td>
            <td>Measles / MR / MMR, Typhoid (TCV)</td>
          </tr>
          <tr>
            <td><strong>15–18 Months</strong></td>
            <td>MMR (2nd dose), Varicella, Hepatitis A</td>
          </tr>
          <tr>
            <td><strong>4–6 Years</strong></td>
            <td>DTP booster, OPV booster, Varicella (2nd dose)</td>
          </tr>
          <tr>
            <td><strong>9–14 Years</strong></td>
            <td>HPV (2 doses, 6 months apart)</td>
          </tr>
          <tr>
            <td><strong>Every Year</strong></td>
            <td>Influenza (as per guidelines)</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</section>



@endsection