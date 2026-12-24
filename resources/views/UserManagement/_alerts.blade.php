@if (session('status'))
    <div class="alert alert-success border-0 rounded-4 shadow-sm d-flex align-items-center gap-2">
        <i class="bi bi-check-circle-fill fs-5"></i>
        <div>{{ session('status') }}</div>
    </div>
@endif
@if ($errors->any())
    <div class="alert alert-danger border-0 rounded-4 shadow-sm">
        <i class="bi bi-exclamation-octagon-fill me-1"></i>
        @foreach ($errors->all() as $e) <div>{{ $e }}</div> @endforeach
    </div>
@endif