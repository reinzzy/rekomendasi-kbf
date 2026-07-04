<section id="faq" class="py-5 bg-light position-relative" data-aos="fade-up">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-5" data-aos="fade-right">
                <div class="bg-primary mb-3" style="width: 60px; height: 4px; border-radius: 10px;"></div>
                <h6 class="text-primary text-uppercase fw-bold mb-2" style="letter-spacing: 3px;">FAQ</h6>
                <h2 class="display-5 fw-extrabold text-dark mb-4">Butuh <span class="hero-italic text-primary">Bantuan?</span></h2>
                <p class="text-secondary lead mb-5">Kami merangkum pertanyaan yang sering diajukan untuk membantu Anda.</p>
            </div>

            <div class="col-lg-7" data-aos="fade-left">
                <div class="accordion accordion-flush custom-faq" id="accordionFAQ">
                    @php
                        $faqs = [
                            ['q' => 'Apa itu Knowledge-Based Filtering?', 'a' => 'Metode rekomendasi yang mencocokkan kebutuhan spesifik Anda dengan karakteristik penginapan secara matematis.'],
                            ['q' => 'Apakah saya harus login untuk mencari?', 'a' => 'Tidak, Anda tidak perlu login agar sistem dapat memberikan hasil rekomendasi bagi Anda.'],
                            ['q' => 'Bagaimana jika budget saya terbatas?', 'a' => 'Sistem akan memprioritaskan penginapan yang masuk dalam rentang harga maksimal Anda.'],
                            ['q' => 'Dari mana data penginapan ini berasal?', 'a' => 'Data dikumpulkan dari penyedia layanan dan sumber terpercaya di Kota Surakarta.']
                        ];
                    @endphp

                    @foreach($faqs as $index => $item)
                    <div class="accordion-item mb-3 border-0 shadow-sm rounded-4 overflow-hidden">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold py-4" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $index }}">
                                {{ $item['q'] }}
                            </button>
                        </h2>
                        <div id="faq{{ $index }}" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                            <div class="accordion-body">
                                <span class="faq-answer">{{ $item['a'] }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
