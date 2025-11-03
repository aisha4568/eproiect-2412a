@extends('users.master')
@section('content')
<!-- Faq Section -->
   section id="faqs" class="ftco-section bg-white">
  <div class="container">
    <div class="row justify-content-center mb-4">
      <div class="col-md-10 text-center heading-section ftco-animate">
        <h2 class="mb-3 text-primary">Frequently Asked Questions</h2>
        <p class="lead text-muted">Here are some common questions about vaccines and immunization.</p>
      </div>
    </div>

    <div class="accordion" id="faqAccordion">
      <div class="card">
        <div class="card-header" id="q1">
          <h2 class="mb-0">
            <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#a1" aria-expanded="true" aria-controls="a1">
              1. Are vaccines safe for children?
            </button>
          </h2>
        </div>
        <div id="a1" class="collapse show" aria-labelledby="q1" data-parent="#faqAccordion">
          <div class="card-body">
            Yes. All vaccines go through rigorous safety testing before approval and are continually monitored.
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header" id="q2">
          <h2 class="mb-0">
            <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#a2" aria-expanded="false" aria-controls="a2">
              2. What if my child misses a scheduled vaccine?
            </button>
          </h2>
        </div>
        <div id="a2" class="collapse" aria-labelledby="q2" data-parent="#faqAccordion">
          <div class="card-body">
            If your child misses a dose, consult your healthcare provider. A catch-up schedule will be provided.
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header" id="q3">
          <h2 class="mb-0">
            <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#a3" aria-expanded="false" aria-controls="a3">
              3. Are there side effects of vaccines?
            </button>
          </h2>
        </div>
        <div id="a3" class="collapse" aria-labelledby="q3" data-parent="#faqAccordion">
          <div class="card-body">
            Most vaccine side effects are mild, like fever or soreness at the injection site. Serious reactions are rare.
          </div>
        </div>
      </div>
   
      <div class="card">
        <div class="card-header" id="q4">
          <h2 class="mb-0">
            <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#a4" aria-expanded="false" aria-controls="a4">
              4. What is HPV and why is the vaccine important?
            </button>
          </h2>
        </div>
        <div id="a4" class="collapse" aria-labelledby="q4" data-parent="#faqAccordion">
          <div class="card-body">
            HPV is a virus that can cause cervical cancer. The vaccine protects against the most dangerous strains.
          </div>
        </div>
      </div>
    </div>
  </div>
</section>













@endsection