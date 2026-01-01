<section class="vh-100 position-relative overflow-hidden bg-dark">
    <div id="heroCarousel" class="carousel slide h-100 carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
        <div class="carousel-inner h-100">
            @php
                $slides = ['Solo-1.jpg', 'Solo-2.jpg', 'Solo-3.jpg'];
                shuffle($slides);
            @endphp

            @foreach($slides as $index => $slide)
            <div class="carousel-item {{ $index == 0 ? 'active' : '' }} h-100">
                <div class="position-absolute w-100 h-100 ken-burns"
                     style="background: url('{{ asset('images/' . $slide) }}') center center / cover no-repeat;">
                </div>
                <div class="position-absolute top-0 start-0 w-100 h-100"
                     style="background: rgba(0, 0, 0, 0.65); transition: 0.5s;"></div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="position-absolute top-50 start-0 translate-middle-y w-100" style="z-index:10;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 text-start">
                    <div class="bg-primary mb-4" style="width: 80px; height: 5px; border-radius: 10px;"></div>

                    <h1 class="display-1 hero-title fw-extrabold text-white mb-4 animate__animated animate__fadeInLeft">
                        Nikmati <br> Kenyamanan <span class="hero-italic">Terbaik</span> <br> di Kota Solo
                    </h1>

                    <p class="hero-lead lead text-white mb-5 opacity-90 animate__animated animate__fadeInLeft animate__delay-1s" style="max-width: 650px; line-height: 1.8;">
                        Gunakan sistem rekomendasi berbasis <span class="fw-bold text-decoration-underline" style="text-underline-offset: 8px;">Knowledge-Based Filtering</span>. Kami membantu Anda memfilter ribuan pilihan menjadi satu keputusan tepat sesuai kriteria Anda.
                    </p>

                    <div class="d-flex gap-3 animate__animated animate__fadeInLeft animate__delay-2s">
                        <a href="#workflow" class="btn btn-primary btn-lg px-5 py-3 rounded-3 shadow-lg hover-scale fw-bold">
                            Cari Penginapan Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="position-absolute bottom-0 start-50 translate-middle-x mb-5 d-none d-lg-block" style="z-index: 10;">
        <div class="mouse-scroll-v2"></div>
    </div>
</section>
