@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h1 class="display-6">
            <i class="fas fa-tachometer-alt me-3"></i>Admin Dashboard
        </h1>
        <p class="lead">Welcome, {{ auth()->user()->name }}!</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6 col-lg-4 mb-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h3 class="card-title">{{ $totalContacts }}</h3>
                        <p class="card-text">Total Contacts</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-users fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('contacts.index') }}" class="text-white text-decoration-none">
                    View All <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>

@endsection