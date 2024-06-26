<div id="success-alert">
    @if (Session('success'))
        <div class="alert alert-success text-center alert-dismissible fade show"
            role="alert">
            <i class="bi bi-check-circle me-1"></i>
            {{ session('success') }}
        </div>
    @endif

    @if (Session('errors'))
        <div class="alert alert-danger text-center alert-dismissible fade show"
            role="alert">
            <i class="bi bi-exclamation-octagon me-1"></i>
            {{ session('errors') }}
        </div>
    @endif
  </div>



