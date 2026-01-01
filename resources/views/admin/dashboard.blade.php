@extends('admin.layout')
@section('title', 'Dashboard')
@section('page_title', 'Ringkasan Sistem')

@section('content')
<div class="alert alert-primary border-0 shadow-sm p-4 mb-4">
    <h4 class="alert-heading">Selamat Datang, {{ auth()->user()->name }}!</h4>
    <p class="mb-0">Panel ini digunakan untuk mengelola data sistem rekomendasi penginapan KBF.</p>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card p-4 border-0 shadow-sm border-start border-primary border-5">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted">Total Penginapan</h6>
                    <h2 class="fw-bold">{{ $totalPenginapan }}</h2>
                </div>
                <i class="bi bi-building fs-1 text-primary opacity-25"></i>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="card p-4 border-0 shadow-sm border-start border-success border-5">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted">Total User Aktif</h6>
                    <h2 class="fw-bold">{{ $totalUser }}</h2>
                </div>
                <i class="bi bi-people fs-1 text-success opacity-25"></i>
            </div>
        </div>
    </div>
</div>
@endsection
