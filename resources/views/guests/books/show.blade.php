@php
    $previewTitle = $book->title . ' | Books by Bimbo Ilori — BIPPs';
    $previewDescription = Str::limit(strip_tags($book->description), 200);
    $previewImage = $book->image_url;
@endphp

<x-guest-layout 
    :title="$previewTitle"
    :description="$previewDescription"
    keywords="Books by Bimbo Ilori, LPPD Books, STC Students Transformation Companion Book Series, Life Purpose & Clarity Strategist in Nigeria, BIPPs, Bimbo Ilori Purpose Programs"
    :image="$previewImage"
    :url="route('books.show', $book->id)"
>
    <!-- Header Banner -->
    <div class="container-fluid py-5 mb-5" style="background: linear-gradient(135deg, #180938 0%, #3F207F 60%, #25124D 100%);">
        <div class="container py-4 text-center">
            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold mb-3">
                <i class="fa fa-bookmark me-1"></i> {{ $book->category }}
            </span>
            <h1 class="display-5 text-white fw-bold mb-2">{{ $book->title }}</h1>
            <p class="text-white-50 mb-0">By Bimbo Ilori &bull; LPPD Books (Life Purpose &amp; Personal Development), as well as the STC (Students Transformation Companion) Book Series, exclusively for schools &bull; BIPPs</p>
        </div>
    </div>

    <!-- Main Detail Section -->
    <div class="container-xxl py-3 pb-5">
        <div class="container">
            <div class="mb-4">
                <a href="{{ route('books.index') }}" class="btn btn-outline-primary rounded-pill px-4" style="color: #3F207F; border-color: #3F207F;">
                    <i class="fa fa-arrow-left me-2"></i> Back to All Books
                </a>
            </div>

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden mb-5">
                <div class="row g-0">
                    <!-- Left: Book Cover Image -->
                    <div class="col-lg-5 p-4 p-md-5 d-flex align-items-center justify-content-center" style="background: linear-gradient(180deg, #f8f6ff 0%, #ede7f6 100%);">
                        <div class="position-relative text-center">
                            @if($book->is_bundle)
                                <div class="position-absolute top-0 start-50 translate-middle-x badge bg-danger px-3 py-2 rounded-pill shadow-sm fw-bold">
                                    <i class="fa fa-gift me-1"></i> Special Value Bundle Pack
                                </div>
                            @endif
                            <img src="{{ $book->image_url }}" alt="{{ $book->title }}" class="img-fluid rounded-3 shadow-lg" style="max-height: 480px; width: auto; object-fit: contain;">
                        </div>
                    </div>

                    <!-- Right: Info & Purchase Options -->
                    <div class="col-lg-7 p-4 p-md-5 d-flex flex-column justify-content-between">
                        <div>
                            <span class="badge bg-light text-dark border px-3 py-1 rounded-pill mb-3">
                                {{ $book->category }}
                            </span>
                            <h2 class="fw-bold mb-3 text-dark" style="color: #2b1559 !important;">{{ $book->title }}</h2>

                            <div class="mb-4 text-secondary lh-lg fs-6" style="white-space: pre-line;">
                                {{ $book->description }}
                            </div>
                        </div>

                        <!-- Purchase CTAs -->
                        <div class="p-4 rounded-3 border bg-light mt-4">
                            <h6 class="fw-bold text-dark mb-3">
                                <i class="fa fa-shopping-bag text-primary me-2"></i> Available Purchase Options
                            </h6>
                            <div class="d-flex flex-wrap gap-2">
                                @if (!empty($book->bookpaystackdigital_link))
                                    <a href="{{ $book->bookpaystackdigital_link }}" target="_blank" class="btn btn-primary rounded-pill px-3 py-2 fw-semibold" style="background-color: #3F207F; border-color: #3F207F;">
                                        <i class="fa fa-download me-1"></i> Paystack (Digital Edition)
                                    </a>
                                @endif
                                @if (!empty($book->bookpaystack_link))
                                    <a href="{{ $book->bookpaystack_link }}" target="_blank" class="btn btn-warning rounded-pill px-3 py-2 fw-semibold text-dark">
                                        <i class="fa fa-book me-1"></i> Paystack (Paperback Edition)
                                    </a>
                                @endif
                                @if (!empty($book->bookamazon_link))
                                    <a href="{{ $book->bookamazon_link }}" target="_blank" class="btn btn-dark rounded-pill px-3 py-2 fw-semibold">
                                        <i class="fab fa-amazon me-1"></i> Buy on Amazon
                                    </a>
                                @endif
                                @if (!empty($book->bookselar_link))
                                    <a href="{{ $book->bookselar_link }}" target="_blank" class="btn btn-success rounded-pill px-3 py-2 fw-semibold">
                                        <i class="fa fa-shopping-cart me-1"></i> Buy on Selar
                                    </a>
                                @endif
                            </div>
                        </div>

                        <!-- Walk-in Bookstore Purchase in Kano -->
                        <div class="mt-4 p-4 rounded-4 border" style="background: linear-gradient(135deg, #FCFAFF 0%, #F5F0FD 100%); border-color: #E2D7F3 !important;">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge bg-warning text-dark px-2 py-1 rounded-pill small fw-bold">
                                    <i class="fa fa-store me-1"></i> Walk-In Stores
                                </span>
                                <span class="text-muted small fw-semibold">Available in Kano</span>
                            </div>
                            <h6 class="fw-bold text-dark mb-2" style="color: #240E4A !important;">
                                Prefer to buy a physical copy in person?
                            </h6>
                            <p class="text-secondary small mb-3 lh-base">
                                Bimbo Ilori's books are available at authorized walk-in bookstores in Kano:
                            </p>
                            <div class="row g-2 mb-3">
                                <div class="col-sm-6">
                                    <div class="p-3 rounded-3 bg-white border h-100 shadow-sm">
                                        <strong class="d-block text-dark mb-1" style="font-size: 0.9rem;">
                                            <i class="fa fa-map-marker-alt text-danger me-1"></i> James Nigeria Bookshop
                                        </strong>
                                        <p class="text-muted small mb-2 lh-sm">
                                            83 Church Road, Fagge, Sabon Gari, Kano
                                        </p>
                                        <a href="https://www.google.com/maps/search/?api=1&query=83+Church+Road%2C+Fagge%2C+Sabon+Gari%2C+Kano" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary rounded-pill px-2 py-1 small" style="font-size: 0.76rem;">
                                            <i class="fa fa-directions me-1"></i> Get Directions
                                        </a>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-3 rounded-3 bg-white border h-100 shadow-sm">
                                        <strong class="d-block text-dark mb-1" style="font-size: 0.9rem;">
                                            <i class="fa fa-map-marker-alt text-danger me-1"></i> Challenge Bookshop
                                        </strong>
                                        <p class="text-muted small mb-2 lh-sm">
                                            27A Airport Rd, Sani Abacha Way, Sabon Gari, Kano
                                        </p>
                                        <a href="https://www.google.com/maps/search/?api=1&query=27A+Airport+Rd%2C+Sani+Abacha+Way%2C+Sabon+Gari%2C+Kano" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-warning text-dark rounded-pill px-2 py-1 small" style="font-size: 0.76rem;">
                                            <i class="fa fa-directions me-1"></i> Get Directions
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pt-1 border-top">
                                <a href="{{ route('books.index') }}#walk-in-stores" class="text-primary small text-decoration-none fw-semibold">
                                    <i class="fa fa-info-circle me-1"></i> View all bookstore locations &rarr;
                                </a>
                                <a href="javascript:void(0)" data-secure-action="whatsapp" data-prefill="Hello BIPPs, I would like to confirm availability of {{ $book->title }} at walk-in stores in Kano" class="text-success small text-decoration-none fw-semibold">
                                    <i class="fab fa-whatsapp me-1"></i> Inquire Book Stock
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
