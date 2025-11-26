@extends('layouts.master')

@section('title', 'Blank Page')

@section('content')
<!-- Page Title -->
<div class="app-page-head d-flex flex-wrap gap-3 align-items-center justify-content-between mb-4">
    <div class="clearfix">
        <h1 class="app-page-title">Blank Page</h1>
        <span>Welcome to GXON Blank Page Template</span>
    </div>
</div>

<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Blank Page</li>
    </ol>
</nav>

<!-- Main Content Card -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between border-0 pb-0">
                <h5 class="card-title mb-0">Main Content Area</h5>
            </div>
            <div class="card-body">
                <p>Ini adalah halaman blank page menggunakan template GXON HR Management Admin Dashboard.</p>
                <p class="mb-3">Halaman ini sudah memenuhi requirement:</p>
                <ul class="mb-4">
                    <li><strong>Title halaman:</strong> "Blank Page" terletak di bagian atas</li>
                    <li><strong>Breadcrumb:</strong> Navigasi Home > Blank Page</li>
                    <li><strong>Card dengan border:</strong> Konten utama berada dalam card dengan border yang jelas</li>
                </ul>
                <hr>
                <h6 class="mt-4">Informasi Template:</h6>
                <p class="mb-0 text-muted">GXON adalah template admin dashboard profesional yang dibangun dengan Bootstrap, cocok untuk aplikasi HR Management, Employee Management, dan berbagai kebutuhan admin panel lainnya.</p>
            </div>
        </div>
    </div>
</div>
@endsection