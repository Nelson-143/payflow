@props([
    // TODO: WIP
])

@if (session('success'))
    <div class="alert alert-success alert-dismissible" role="alert">
        <h3 class="mb-1">Done</h3>
        <p>{{ session('success') }}</p>

        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible" role="alert">
        <h3 class="mb-1">We couldn’t complete that</h3>
        <p>{{ session('error') }}</p>
        <small>Check the information and try again. If it continues, contact your account owner.</small>

        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible" role="alert">
        <h3 class="mb-1">Please check the highlighted information</h3>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
    </div>
@endif
