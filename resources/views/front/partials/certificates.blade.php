<!-- Start certificates section -->
<div class="row justify-content-center">
    <div class="col-12 text-center mb-4">
        <h2 class="section__heading--maintitle">Our Certifications</h2>
    </div>
    @foreach ([
        ['file' => 'iso-9001-2026.webp', 'name' => 'ISO 9001:2015'],
        ['file' => 'iatf-16949-2026.webp', 'name' => 'IATF 16949:2016'],
    ] as $certificate)
        <div class="col-md-6 col-lg-5 mb-4 text-center">
            <a class="glightbox" data-gallery="certificates" href="{{ asset('assets/img/' . $certificate['file']) }}">
                <img src="{{ asset('assets/img/' . $certificate['file']) }}" class="img-fluid border"
                    alt="{{ $certificate['name'] }} certificate of Sandal Enterprises Pvt. Ltd." loading="lazy">
            </a>
            <h4 class="mt-3">{{ $certificate['name'] }}</h4>
        </div>
    @endforeach
</div>
<!-- End certificates section -->
