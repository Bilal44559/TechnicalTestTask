@extends('layouts.app')

@section('content')

    @if(Auth::user()->role === 'admin')
    <div class="row">
        <!-- Total Vendors Card -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card text-white bg-primary h-100">
                <div class="card-header">Total Vendors</div>
                <div class="card-body d-flex align-items-center">
                    <h5 class="card-title display-4 fw-bold">{{ $vendorCount ?? 0 }}</h5>
                </div>
            </div>
        </div>
        <!-- Total Products Card -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card text-white bg-secondary h-100">
                <div class="card-header">Total Products</div>
                <div class="card-body d-flex align-items-center">
                    <h5 class="card-title display-4 fw-bold">{{ $totalProductCount ?? 0 }}</h5>
                </div>
            </div>
        </div>
        <!-- Pending Products Card -->
        <div class="col-lg-4 col-md-4 mb-4">
            <div class="card text-white bg-warning h-100">
                <div class="card-header">Pending Products</div>
                <div class="card-body d-flex align-items-center">
                    <h5 class="card-title display-4 fw-bold">{{ $pendingCount ?? 0 }}</h5>
                </div>
            </div>
        </div>
        <!-- Approved Products Card -->
        <div class="col-lg-4 col-md-4 mb-4">
            <div class="card text-white bg-success h-100">
                <div class="card-header">Approved Products</div>
                <div class="card-body d-flex align-items-center">
                    <h5 class="card-title display-4 fw-bold">{{ $approvedCount ?? 0 }}</h5>
                </div>
            </div>
        </div>
        <!-- Rejected Products Card -->
        <div class="col-lg-4 col-md-4 mb-4">
            <div class="card text-white bg-danger h-100">
                <div class="card-header">Rejected Products</div>
                <div class="card-body d-flex align-items-center">
                    <h5 class="card-title display-4 fw-bold">{{ $rejectedCount ?? 0 }}</h5>
                </div>
            </div>
        </div>
    </div>

    @elseif(Auth::user()->role === 'vendor')
    <div class="row">
        <div class="col-md-4">
            <div class="card text-white bg-info mb-3">
                <div class="card-header">My Total Products</div>
                <div class="card-body">
                    <h5 class="card-title display-4 fw-bold">{{ $myProductCount ?? 0 }}</h5>
                    <p class="card-text mt-2">Total products you have created.</p>
                </div>
            </div>
        </div>
    </div>
    
    @else
    <div class="card">
        <div class="card-header">Dashboard</div>
        <div class="card-body">
            You're logged in!
        </div>
    </div>
    @endif

@endsection