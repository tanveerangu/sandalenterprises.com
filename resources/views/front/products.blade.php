@extends('layouts.front')
@section('content')
    <main class="main__content_wrapper">

        <!-- Start breadcrumb section -->
        <section class="breadcrumb__section breadcrumb__bg">
            <div class="container" data-aos="fade-up" data-aos-duration="1500">
                <div class="row row-cols-1">
                    <div class="col">
                        <div class="breadcrumb__content text-center">
                            <ul class="breadcrumb__content--menu d-flex justify-content-center">
                                <li class="breadcrumb__content--menu__items"><a href="{{ route('index') }}">Home</a></li>
                                <li class="breadcrumb__content--menu__items"><span>Our Products</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End breadcrumb section -->

        <!-- Start product details section -->
        <section class="product__details--section  section--padding">
            <div class="container-fluid">
                <div class="row row-md-reverse">
                    <div class="col-xl-3 col-lg-4">
                        <div class="shop__sidebar--widget widget__area">
                            <div class="single__widget widget__bg">
                                <h2 class="widget__title h3">Categories</h2>
                                <div class="list-group">
                                    <a href="{{ route('products') }}"
                                        class="list-group-item list-group-item-action {{ request('category_id') ? '' : 'active' }}">
                                        All Products
                                    </a>
                                    @foreach ($product_categories as $item)
                                        <a href="{{ route('products', ['category_id' => $item->id]) }}"
                                            class="list-group-item list-group-item-action d-flex align-items-center gap-2 {{ request('category_id') == $item->id ? 'active' : '' }}">

                                            <img src="{{ asset($item->image_url ?? 'default-category.jpg') }}"
                                                alt="{{ $item->title }}"
                                                style="width: 30px; height: 30px; object-fit: cover; border-radius: 4px; margin-right:10px;">

                                            <span>{{ $item->title }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-9 col-lg-8">
                        <div class="product__section--inner">
                            <div class="product__wrapper">
                                <div class="row mb--n30">
                                    @foreach ($products as $item)
                                        <div class="col-lg-4 col-md-4 col-sm-6 col-6 custom-col mb-30" data-aos="flip-right"
                                            data-aos-duration="1500">
                                            <article class="product__card">
                                                <div class="product__card--thumbnail">
                                                    <a class="product__card--thumbnail__link display-block">
                                                        <img class="product__card--thumbnail__img product__primary--img"
                                                            src="{{ asset($item->images[0]->image_url ?? 'default.jpg') }}"
                                                            alt="product-img">
                                                        <img class="product__card--thumbnail__img product__secondary--img"
                                                            src="{{ asset($item->images[1]->image_url ?? ($item->images[0]->image_url ?? 'default.jpg')) }}"
                                                            alt="product-img">
                                                    </a>
                                                </div>
                                                <div class="product__card--content">
                                                    <h3 class="product__card--title text-center"><a>{{ $item->title }}</a>
                                                    </h3>
                                                </div>
                                            </article>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End product details section -->
    </main>
@endsection
