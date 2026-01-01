<section id="workflow" class="py-5 bg-white position-relative" data-aos="fade-up">
    <div class="container py-4"> <div class="text-center mb-5">
            <h6 class="text-primary text-uppercase fw-bold mb-3" style="letter-spacing: 3px;">Workflow</h6>
            <h2 class="display-5 fw-bold text-dark">3 Langkah Mudah Dimulai</h2>
            <div class="mx-auto bg-primary mt-3" style="width: 60px; height: 4px; border-radius: 2px;"></div>
            <p class="text-muted mx-auto mt-4" style="max-width: 500px;">Temukan penginapan impian Anda di Surakarta tanpa ribet dengan alur yang sistematis.</p>
        </div>

        <div class="row g-5 justify-content-center position-relative">
            <div class="position-absolute top-50 start-50 translate-middle d-none d-lg-block" style="width: 60%; height: 2px; background: repeating-linear-gradient(to right, #0d6efd 0, #0d6efd 5px, transparent 5px, transparent 10px); z-index: 0; opacity: 0.15;"></div>

            <div class="col-md-4 text-center position-relative" style="z-index: 1;">
                <div class="card border-0 bg-transparent pro-card">
                    <div class="card-body p-0">
                        <div class="step-number">1</div> <div class="pro-icon-box mb-4 mx-auto">
                            <i class="bi bi-sliders2"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-3 text-uppercase small ls-1">Pilih Kriteria</h5>
                        <p class="text-secondary lh-lg mb-0 px-3" style="font-size: 0.95rem;">
                            Tentukan budget, fasilitas, dan tipe kamar yang Anda inginkan melalui formulir kriteria.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 text-center position-relative" style="z-index: 1;">
                <div class="card border-0 bg-transparent pro-card">
                    <div class="card-body p-0">
                        <div class="step-number">2</div>
                        <div class="pro-icon-box mb-4 mx-auto">
                            <i class="bi bi-gear-wide-connected"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-3 text-uppercase small ls-1">Analisis Cerdas</h5>
                        <p class="text-secondary lh-lg mb-0 px-3" style="font-size: 0.95rem;">
                            Sistem menghitung kecocokan menggunakan pembobotan kriteria yang telah Anda tentukan.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 text-center position-relative" style="z-index: 1;">
                <div class="card border-0 bg-transparent pro-card">
                    <div class="card-body p-0">
                        <div class="step-number">3</div>
                        <div class="pro-icon-box mb-4 mx-auto">
                            <i class="bi bi-card-checklist"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-3 text-uppercase small ls-1">Hasil Rekomendasi</h5>
                        <p class="text-secondary lh-lg mb-0 px-3" style="font-size: 0.95rem;">
                            Dapatkan daftar penginapan terbaik di Solo yang di-ranking berdasarkan skor tertinggi.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-5 pt-4">
            @auth
                <a href="{{ route('rekomendasi.index') }}" class="btn btn-primary btn-lg px-5 py-3 rounded-pill shadow-lg hover-scale">
                    Mulai Cari Penginapan <i class="bi bi-rocket-takeoff ms-2"></i>
                </a>
            @else
                <button type="button" onclick="alertLogin()" class="btn btn-primary btn-lg px-5 py-3 rounded-pill shadow-lg hover-scale">
                    Mulai Cari Penginapan <i class="bi bi-rocket-takeoff ms-2"></i>
                </button>
            @endauth
        </div>
    </div>
</section>
