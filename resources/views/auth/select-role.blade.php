<x-guest-layout>
    <!-- Logo + Title -->
    <div class="text-center mb-4">
        <img src="{{ asset('uploads/Client HQ Logo.png') }}" 
             alt="ClientHQ Logo" 
             class="img-fluid mb-3" 
             style="max-width: 220px; height:auto;">
        <h5 class="fw-semibold">Select Your Role</h5>
        <p class="text-muted small mb-0">Let’s set up your ClientHQ 2.0 workspace</p>
    </div>

    <!-- Error / Status Message -->
    @if ($errors->any())
        <div class="alert alert-danger small py-2 mb-3 text-center">
            {{ $errors->first() }}
        </div>
    @elseif (session('status'))
        <div class="alert alert-success small py-2 mb-3 text-center">
            {{ session('status') }}
        </div>
    @endif

    <!-- Role Selection Form -->
    <form method="POST" action="{{ route('role.save') }}">
        @csrf

        <div class="d-grid gap-3">
            <!-- Freelancer -->
            <button type="submit" name="role" value="freelancer" 
                    class="btn btn-outline-primary fw-semibold d-flex align-items-center justify-content-center gap-2 py-2">
                <i class="fa fa-user fa-lg"></i>
                <span>I’m a Freelancer</span>
            </button>

            <!-- Agency Owner -->
            <button type="submit" name="role" value="agency_owner" 
                    class="btn btn-outline-success fw-semibold d-flex align-items-center justify-content-center gap-2 py-2">
                <i class="fa fa-building fa-lg"></i>
                <span>I’m an Agency Owner</span>
            </button>
        </div>

        <!-- Footer -->
        <div class="text-center small mt-4">
            <a href="{{ route('logout') }}" 
               class="text-muted text-decoration-none d-inline-flex align-items-center gap-1">
                <i class="fa fa-arrow-left"></i> Log out
            </a>
        </div>
    </form>
</x-guest-layout>
