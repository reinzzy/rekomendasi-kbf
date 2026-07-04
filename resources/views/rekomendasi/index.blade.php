@extends('layouts.app')
@section('title', 'Cari Penginapan Ideal')

@section('content')
<div class="position-relative pt-5 pb-5" style="background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%); min-height: 40vh; border-bottom-left-radius: 50px; border-bottom-right-radius: 50px;">
    <div class="container position-relative z-index-1 pt-5 text-center text-white">
        <h1 class="display-4 fw-bold mb-3 ls-1">Temukan Penginapan Idealmu</h1>
        <p class="lead opacity-75 mb-0" style="font-weight: 300;">Sistem cerdas kami akan mencocokkan kriteria Anda dengan penginapan terbaik di Kota Surakarta.</p>
    </div>
</div>

<div class="container mt-n5 position-relative z-index-2 mb-5">
    <div class="card border-0 shadow-lg" style="border-radius: 20px; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(15px);">
        <div class="card-body p-4 p-md-5">
            <form action="{{ route('rekomendasi.proses') }}" method="POST">
                @csrf
                <div class="row g-4">
                    <div class="col-md-6 col-lg-3">
                        <label class="form-label fw-bold text-dark">Budget Maksimal</label>
                        <div class="input-group shadow-sm" style="border-radius: 12px; overflow: hidden;">
                            <span class="input-group-text bg-light border-0 fw-bold text-muted">Rp</span>
                            <input type="number" name="rentang_harga" class="form-control bg-light border-0" placeholder="Cth: 300000" value="{{ $kriteriaUser['rentang_harga'] ?? old('rentang_harga') }}" required>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <label class="form-label fw-bold text-dark">Kategori Kamar</label>
                        <select name="kategori_kamar" class="form-select bg-light border-0 shadow-sm" style="border-radius: 12px;" required>
                            <option value="">Pilih Kategori...</option>
                            <option value="Ekonomis" {{ (isset($kriteriaUser['kategori_kamar']) && $kriteriaUser['kategori_kamar'] == 'Ekonomis') ? 'selected' : '' }}>Ekonomis (Standard, Basic)</option>
                            <option value="Menengah" {{ (isset($kriteriaUser['kategori_kamar']) && $kriteriaUser['kategori_kamar'] == 'Menengah') ? 'selected' : '' }}>Menengah (Deluxe, Superior)</option>
                            <option value="Premium" {{ (isset($kriteriaUser['kategori_kamar']) && $kriteriaUser['kategori_kamar'] == 'Premium') ? 'selected' : '' }}>Premium (Suite, Exclusive)</option>
                        </select>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <label class="form-label fw-bold text-dark">Minimal Rating</label>
                        <select name="rating_min" class="form-select bg-light border-0 shadow-sm" style="border-radius: 12px;">
                            <option value="0">Semua Rating</option>
                            <option value="6" {{ (isset($kriteriaUser['rating_min']) && $kriteriaUser['rating_min'] == '6') ? 'selected' : '' }}>6.0+</option>
                            <option value="7" {{ (isset($kriteriaUser['rating_min']) && $kriteriaUser['rating_min'] == '7') ? 'selected' : '' }}>7.0+</option>
                            <option value="8" {{ (isset($kriteriaUser['rating_min']) && $kriteriaUser['rating_min'] == '8') ? 'selected' : '' }}>8.0+</option>
                            <option value="9" {{ (isset($kriteriaUser['rating_min']) && $kriteriaUser['rating_min'] == '9') ? 'selected' : '' }}>9.0+</option>
                        </select>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <label class="form-label fw-bold text-dark">Fasilitas Ekstra</label>
                        <input type="text" name="fasilitas" class="form-control bg-light border-0 shadow-sm" style="border-radius: 12px;" placeholder="Cth: WiFi, AC, TV" value="{{ $kriteriaUser['fasilitas'] ?? old('fasilitas') }}">
                    </div>
                </div>

                <div class="text-center mt-5">
                    <button type="submit" class="btn btn-primary btn-lg px-5 py-3 rounded-pill shadow-sm">
                        <i class="bi bi-search me-2"></i> Cocokkan Penginapan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@if(isset($hasilRekomendasi))
<div class="container mb-5" id="hasilPencarian">
    @if(count($hasilRekomendasi) > 0)
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-0">Hasil Analisis KBF</h3>
                <p class="text-muted mb-0">Ditemukan {{ count($hasilRekomendasi) }} penginapan yang sesuai dengan kriteria Anda.</p>
            </div>
        </div>

        <div class="row g-4">
            @foreach($hasilRekomendasi as $index => $hotel)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm" style="border-radius: 15px; overflow: hidden; transition: transform 0.2s ease;">
                    <div class="position-relative">
                        <img src="{{ asset('images/' . $hotel['foto']) }}" class="card-img-top" alt="{{ $hotel['nama_penginapan'] }}" style="height: 220px; object-fit: cover;" onerror="this.src='https://source.unsplash.com/800x600/?hotel,room,interior'">
                        <div class="position-absolute top-0 end-0 m-3">
                            <span class="badge {{ $index == 0 ? 'bg-warning text-dark' : 'bg-primary' }} rounded-pill px-3 py-2 shadow border border-white" style="font-size: 0.9rem;">
                                @if($index == 0) <i class="bi bi-trophy-fill me-1"></i> Rekomendasi Teratas @else Skor: {{ number_format($hotel['skor_akhir'] * 100, 0) }}% @endif
                            </span>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="fw-bold text-dark mb-0 lh-base">{{ $hotel['nama_penginapan'] }}</h5>
                            <div class="d-flex align-items-center text-warning fw-bold bg-warning bg-opacity-10 px-2 py-1 rounded">
                                <i class="bi bi-star-fill me-1"></i> {{ $hotel['rating'] }}
                            </div>
                        </div>
                        <span class="badge bg-light text-secondary border mb-3">{{ $hotel['kategori_kamar'] }} - {{ $hotel['tipe_kamar'] }}</span>
                        <h4 class="fw-bold text-primary mb-3">Rp {{ number_format($hotel['harga'], 0, ',', '.') }}<span class="fs-6 text-muted fw-normal">/malam</span></h4>
                        <p class="small text-muted mb-1"><i class="bi bi-check2-circle text-success me-1"></i> {{ $hotel['fasilitas'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="card border-0 shadow-sm" style="border-radius: 20px; background: rgba(255, 255, 255, 0.9);">
            <div class="card-body p-5 text-center">
                <i class="bi bi-emoji-frown display-1 text-primary mb-3 opacity-25"></i>
                <h4 class="fw-bold text-dark">Tidak ada penginapan yang lolos kriteria</h4>
                <p class="text-muted mx-auto" style="max-width: 500px;">Maaf, algoritma kami tidak menemukan penginapan yang sesuai budget dan tipe kamar pilihan Anda.</p>
                <a href="{{ route('rekomendasi.index') }}" class="btn btn-primary rounded-pill px-5 py-2 mt-3">Reset Pencarian</a>
            </div>
        </div>
    @endif
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('hasilPencarian').scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
</script>
@endif
@endsection
