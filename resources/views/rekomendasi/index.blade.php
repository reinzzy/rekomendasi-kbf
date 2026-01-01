@extends('layouts.app')

@section('content')
<div class="main-content bg-light" style="padding-top: 120px; min-height: 100vh;">
    <div class="container pb-5">

        <nav aria-label="breadcrumb" class="mb-4" data-aos="fade-down">
            <a href="{{ url('/') }}" class="btn btn-white shadow-sm rounded-pill px-4 hover-up border-0">
                <i class="bi bi-arrow-left me-2 text-primary"></i>
                <span class="small fw-bold text-uppercase ls-1">Kembali</span>
            </a>
        </nav>

        <div class="row g-5">
            <div class="col-lg-8 order-2 order-lg-1">
                <div class="header-box mb-5" data-aos="fade-right">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary me-3" style="width: 50px; height: 5px; border-radius: 10px;"></div>
                        <h6 class="text-primary text-uppercase fw-bold mb-0 ls-1">Smart Filter</h6>
                    </div>
                    <h1 class="display-3 hero-title fw-extrabold text-dark mb-4">
                        Pencarian <span class="hero-italic text-primary">Cerdas</span> <br>
                        Penginapan Solo
                    </h1>
                    <p class="hero-lead text-secondary fs-5" style="max-width: 600px;">
                        Tentukan kriteria Anda dan biarkan sistem Knowledge-Based kami bekerja memberikan pilihan terbaik yang personal.
                    </p>
                </div>

                <div class="results-container" data-aos="fade-up">
                    <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white border-dashed">
                        <div class="pro-icon-box mx-auto mb-4" style="background-color: #f0f7ff; width: 80px; height: 80px;">
                            <i class="bi bi-building-search fs-2"></i>
                        </div>
                        <h4 class="fw-bold text-dark">Siap Memulai?</h4>
                        <p class="text-muted mx-auto mb-0" style="max-width: 400px;">
                            Sesuaikan preferensi di kolom sebelah kanan untuk mendapatkan hasil rekomendasi penginapan di Kota Solo.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 order-1 order-lg-2">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden sticky-top" style="top: 120px; z-index: 10;">
                    <div class="bg-primary p-4 text-white">
                        <h5 class="fw-bold mb-0"><i class="bi bi-sliders2-vertical me-2"></i> Filter Kriteria</h5>
                    </div>
                    <div class="card-body p-4 bg-white">
                        <form action="#" method="GET">
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-uppercase text-secondary ls-1">Budget Maksimal</label>
                                <div class="input-group bg-light rounded-3 p-1">
                                    <span class="input-group-text border-0 bg-transparent text-muted">Rp</span>
                                    <input type="number" class="form-control border-0 bg-transparent fw-bold" placeholder="500,000">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-bold text-uppercase text-secondary ls-1">Kecamatan</label>
                                <select class="form-select border-0 bg-light rounded-3 p-3">
                                    <option selected disabled>Pilih Wilayah...</option>
                                    <option>Banjarsari</option>
                                    <option>Jebres</option>
                                    <option>Laweyan</option>
                                    <option>Pasar Kliwon</option>
                                    <option>Serengan</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-bold text-uppercase text-secondary ls-1">Fasilitas Utama</label>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <input type="checkbox" class="btn-check" id="wifi" autocomplete="off">
                                        <label class="btn btn-outline-light text-dark border-0 bg-light w-100 py-2 small fw-bold" for="wifi">WiFi</label>
                                    </div>
                                    <div class="col-6">
                                        <input type="checkbox" class="btn-check" id="ac" autocomplete="off">
                                        <label class="btn btn-outline-light text-dark border-0 bg-light w-100 py-2 small fw-bold" for="ac">AC</label>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-3 rounded-3 fw-bold shadow-lg hover-scale mt-2">
                                Tampilkan Hasil <i class="bi bi-arrow-right-short ms-1"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
