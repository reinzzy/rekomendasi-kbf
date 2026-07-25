@extends('layouts.app')
@section('title', 'Katalog Penginapan')

@section('content')
<div class="position-relative pt-5 pb-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); min-height: 25vh; border-bottom-left-radius: 50px; border-bottom-right-radius: 50px;">
    <div class="container position-relative z-index-1 pt-4 text-center">
        <h1 class="display-5 fw-bold mb-3 text-dark">Katalog Penginapan</h1>
        <p class="lead text-muted mb-0">Telusuri seluruh daftar penginapan yang terdaftar sebelum Anda melakukan pencarian spesifik.</p>
    </div>
</div>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="list-group shadow-sm border-0" style="border-radius: 15px; overflow: hidden;">

                @forelse($semuaPenginapan as $hotel)
                <div class="list-group-item bg-white p-4 border-0 border-bottom" style="transition: all 0.2s ease;">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">

                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <h5 class="fw-bold text-dark mb-0">{{ $hotel->nama_penginapan }}</h5>
                                <div class="d-flex align-items-center text-warning fw-bold bg-warning bg-opacity-10 px-2 py-1 rounded" style="font-size: 0.8rem;">
                                    <i class="bi bi-star-fill me-1"></i> {{ $hotel->rating }}
                                </div>
                                @if($hotel->kategori_kamar == 'Premium')
                                    <span class="badge bg-warning text-dark border border-warning rounded-pill" style="font-size: 0.7rem;"><i class="bi bi-star-fill me-1"></i> Premium</span>
                                @endif
                            </div>

                            <div class="mb-2">
                                <span class="badge bg-light text-secondary border me-2">{{ $hotel->kategori_kamar ?? 'Umum' }} - {{ $hotel->tipe_kamar }}</span>
                            </div>

                            <p class="small text-muted mb-1"><i class="bi bi-geo-alt-fill text-danger me-1"></i> {{ $hotel->lokasi }}</p>
                            <p class="small text-muted mb-0"><i class="bi bi-check2-circle text-success me-1"></i> {{ $hotel->fasilitas }}</p>
                        </div>

                        <div class="text-md-end mt-3 mt-md-0 border-start-md ps-md-4" style="min-width: 200px;">
                            <h4 class="fw-bold text-primary mb-3">
                                Rp {{ number_format($hotel->harga, 0, ',', '.') }}
                                <span class="fs-6 text-muted fw-normal">/malam</span>
                            </h4>
                        </div>
                    </div>
                </div>
                @empty
                <div class="list-group-item bg-white p-5 text-center border-0">
                    <i class="bi bi-inbox display-1 text-muted opacity-25"></i>
                    <h4 class="mt-3 text-muted">Belum ada data penginapan.</h4>
                </div>
                @endforelse

            </div>
        </div>
    </div>
</div>
@endsection
