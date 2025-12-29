<section class="vh-100 position-relative overflow-hidden">

    <div id="heroCarousel"
         class="carousel slide h-100"
         data-bs-ride="carousel"
         data-bs-interval="4000"
         data-bs-pause="false">

        <div class="carousel-inner h-100">

            {{-- SLIDE 1 --}}
            <div class="carousel-item active h-100"
                 style="background: url('{{ asset('images/Solo-1.jpg') }}') center center / cover no-repeat;">
            </div>

            {{-- SLIDE 2 --}}
            <div class="carousel-item h-100"
                 style="background: url('{{ asset('images/Solo-2.jpg') }}') center center / cover no-repeat;">
            </div>

            {{-- SLIDE 3 --}}
            <div class="carousel-item h-100"
                 style="background: url('{{ asset('images/Solo-3.jpg') }}') center center / cover no-repeat;">
            </div>

        </div>
    </div>

    {{-- OVERLAY --}}
    <div class="position-absolute top-0 start-0 w-100 h-100"
         style="background: rgba(0,0,0,0.6); z-index:1;"></div>

    {{-- CONTENT --}}
    <div class="position-absolute top-50 start-50 translate-middle text-white text-center px-4"
         style="z-index:2; max-width: 900px;">
        <h1 class="display-4 fw-bold mb-4">
            Sistem Rekomendasi Penginapan<br>Kota Solo
        </h1>
        <p class="lead">
            Sistem Rekomendasi berbasis
            <strong>Knowledge-Based Filtering</strong>
            untuk membantu masyarakat menemukan penginapan terbaik
            sesuai kebutuhan dan preferensi.
        </p>
    </div>

</section>
