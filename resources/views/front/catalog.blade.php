@extends('layouts.front')
@section('content')
    <main class="main__content_wrapper">

        <!-- Start breadcrumb section -->
        <section class="breadcrumb__section breadcrumb__bg">
            <div class="container">
                <div class="row row-cols-1">
                    <div class="col">
                        <div class="breadcrumb__content text-center">
                            <ul class="breadcrumb__content--menu d-flex justify-content-center">
                                <li class="breadcrumb__content--menu__items"><a href="{{ route('index') }}">Home</a></li>
                                <li class="breadcrumb__content--menu__items"><span>Catalog</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End breadcrumb section -->

        <div class="container my-5">
            <div class="row">
                <div class="col-12 col-lg-4 col-md-6 col-sm-6">
                    <div class="single-products border p-3 shadow rounded">
                        <div class="product-img mb-3 text-center">
                            <img src="https://prismaindia.in/product_catalogs/1745228494_Screenshot%202025-04-21%20at%203.11.26%E2%80%AFPM.png"
                                alt="PRISMA INDIA CATALOGUE" width="100%" height="200px"
                                style="object-fit: cover; border: none;">
                        </div>
                        <div class="product-content text-center">
                            <div class="fw-bold text-dark mb-3">PRISMA INDIA CATALOGUE</div>
                            <a href="#" class="btn btn-danger px-4 py-2">
                                <i class="fa-regular fa-file-pdf"></i> Download
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </main>
@endsection
