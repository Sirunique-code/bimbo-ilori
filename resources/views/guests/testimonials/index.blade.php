<x-guest-layout 
    title="Testimonials & Quotes Gallery | BIPPs (Bimbo Ilori Purpose Programs)"
    description="See what clients, schools, readers, and organizations say about Bimbo Ilori (Life Purpose & Clarity Strategist in Nigeria) and BIPPs (Bimbo Ilori Purpose Programs)."
    keywords="Bimbo Ilori reviews, testimonials, life purpose and clarity strategist in Nigeria, BIPPs, Bimbo Ilori Purpose Programs"
    image="{{ asset('assets/img/testimonialbg.jpg') }}"
>
    <!-- Testimonials Section -->
    <div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container">
            <div class="text-center">
                
                <h6 class="section-title bg-white text-center text-primary px-3">Testimonials</h6>
                <h1 class="mb-5">What people Are Saying</h1>
            </div>
            <div class="container mt-5"
                style="background: url('{{ asset('assets/img/testimonialbg.jpg') }}') no-repeat center center; background-size: cover;">
                <div class="row g-3">
                    @foreach ($testimonials as $testimonial)
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <img class="img-fluid rounded p-2 mx-auto"
                                src="{{ asset('storage/' . $testimonial->image) }}" style="max-width: 100%;">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Quotes Gallery -->
    <div id="quotes" class="container mt-5">
        <h4 class="text-primary text-center mb-4">Quotes Gallery</h4>
        <div class="owl-carousel testimonial-carousel position-relative">
            @foreach ($quotes as $quote)
                <div class="testimonial-item text-center">
                    <img class="img-fluid bg-light p-1 rounded" src="{{ asset('storage/' . $quote->image) }}"
                        alt="Quote">
                </div>
            @endforeach
        </div>
        </div>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const hash = window.location.hash;
                if (hash) {
                    setTimeout(() => {
                        const target = document.querySelector(hash);
                        if (target) {
                            target.scrollIntoView({
                                behavior: 'smooth'
                            });
                        }
                    }, 500); // delay to wait for content to be fully ready
                }
            });
        </script>

</x-guest-layout>
