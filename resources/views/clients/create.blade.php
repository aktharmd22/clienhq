@extends('layouts.app')
@section('title', 'Add Client')

@section('content')
<div class="container py-4">
    <h4 class="mb-4 fw-semibold">Add New Client</h4>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0 small">
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('clients.store') }}" class="card shadow-sm p-4" style="max-width: 500px;">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label fw-medium">Client Name</label>
            <input id="name" type="text" name="name" class="form-control" required placeholder="Enter client's name">
        </div>

        <div class="mb-3">
            <label for="email" class="form-label fw-medium">Client Email</label>
            <input id="email" type="email" name="email" class="form-control" required placeholder="Enter client email">
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-medium">Password</label>
            <input id="password" type="password" name="password" class="form-control" required placeholder="Create password">
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label fw-medium">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required placeholder="Confirm password">
        </div>

        <button type="submit" class="btn btn-primary w-100 fw-semibold">
            <i class="fa fa-user-plus me-2"></i> Add Client
        </button>
    </form>
</div>
@endsection
