@extends('layouts.front')
@section('content')
    <main class="main__content_wrapper">
        <!-- Start slider section -->
        <section class="hero__slider--section">
            <div class="slider__thumbnail--style5 position-relative">
                <img class="slider__thumbnail--img__style5" src="assets/img/slider/home5-slider-thumb.webp" alt="slider-img">
                <div class="hero__content--style5 text-center" data-aos="fade-up" data-aos-duration="1500">
                    <h2 class="hero__content--style5__title h1">Welcome To <br> <span class="text__secondary">Sandal
                            Enterprises<br>Pvt. Ltd.</span></h2>
                </div>
                <!-- Start search filter area -->
                <div class="search__filter--section search__filter--style5">
                    <div class="container">
                        <div class="section__heading style2 text-center mb-30" data-aos="fade-down"
                            data-aos-duration="1500">
                            <h2 class="section__heading--maintitle">Get Best Car Parts</h2>
                            <p class="section__heading--desc">Get your results by entering your Vehicle to
                                ensure you find the parts that fit.</p>
                        </div>
                    </div>
                </div>
                <!-- End search filter area -->
            </div>
        </section>
        <!-- End slider section -->

        <!-- Start categories section -->
        <section class="categories__section section--padding">
            <div class="container">
                <div class="section__heading border-bottom mb-30">
                    <h2 class="section__heading--maintitle">Product <span>Categories</span></h2>
                </div>
                <div class="categories__inner--style3 d-flex">
                    @foreach ($product_categories as $item)
                        <div class="categories__card--style3 text-center" data-aos="zoom-in" data-aos-duration="1500">
                            <a class="categories__card--link" href="{{ route('products', ['category_id' => $item->id]) }}">
                                <div class="categories__thumbnail">
                                    <img class="categories__thumbnail--img" src="{{ asset($item->image_url) }}"
                                        alt="{{ $item->title }}">
                                </div>
                                <div class="categories__content style3">
                                    <h2 class="categories__content--title">{{ $item->title }}</h2>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!-- End categories section -->

        <!-- Start product section -->
        <section class="product__section section--padding  pt-0">
            <div class="container">
                <div class="section__heading section__heading--flex border-bottom d-flex justify-content-between mb-30">
                    <h2 class="section__heading--maintitle">Our <span>Products</span></h2>
                </div>
                <div class="product__section--inner">
                    <div class="product__wrapper">
                        <div class="row mb--n30">
                            @foreach ($home_products as $item)
                                <div class="col-lg-3 col-md-4 col-sm-6 col-6 custom-col mb-30" data-aos="flip-right"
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
                                            <h3 class="product__card--title text-center"><a>{{ $item->title }}</a></h3>
                                        </div>
                                    </article>
                                </div>
                            @endforeach
                        </div>
                        <div class="text-center mt-5">
                            <a href="{{ route('products') }}" class="search__filter--btn primary__btn w-auto">View All
                                Products</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End product section -->

        <!-- Start banner section -->
        <section class="banner__section section--padding pt-0">
            <div class="container">
                <div class="row  mb--n30">
                    <div class="col-lg-6 col-md-6 mb-30" data-aos="zoom-out" data-aos-duration="1500">
                        <div class="banner__items position__relative">
                            <a class="banner__thumbnail display-block"><img
                                    class="banner__thumbnail--img banner__max--height" src="assets/img/banner/banner1.webp"
                                    alt="banner-img">
                                <div class="banner__content">
                                    <span class="banner__content--subtitle text__secondary">Toyota Combo</span>
                                    <h2 class="banner__content--title"><span class="banner__content--title__inner">CAR
                                            PARTS</span> COLLECTION</h2>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 mb-30" data-aos="zoom-out" data-aos-duration="1500">
                        <div class="banner__items position__relative">
                            <a class="banner__thumbnail display-block"><img
                                    class="banner__thumbnail--img banner__max--height" src="assets/img/banner/banner2.webp"
                                    alt="banner-img">
                                <div class="banner__content right">
                                    <h2 class="banner__content--title">BODY PARTS <br> FOR ANY <span
                                            class="banner__content--title__inner"> VEHICLE </span></h2>

                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End banner section -->

        <section class="about__section section--padding mb-95">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 mb-4" data-aos="fade-right" data-aos-duration="1500">
                        <div class="about__thumb">
                            <img class="about__thumb--img border-radius-5" src="assets/img/other/about-thumb-list1.webp"
                                alt="about-thumb" style="width: 100%;height: 500px;object-fit: cover;">
                        </div>
                    </div>
                    <div class="col-lg-6" data-aos="fade-left" data-aos-duration="1500">
                        <div class="about__content">
                            <span class="about__content--subtitle text__secondary mb-20"> About Us</span>
                            <h2 class="about__content--maintitle mb-25">Sandal Enterprises Pvt. Ltd.</h2>
                            <p class="about__content--desc mb-20">Established in 2009 and backed by over 30 years of
                                industry experience, Sandal Enterprises, based in Ludhiana, Punjab, is a trusted name in the
                                manufacturing and supply of precision sheet metal components. Led by Mr. Sukhminder Singh
                                and Mr. Gurvinder Singh , the company is certified with ISO 9001:2015 and IATF 16949:2016,
                                reflecting our unwavering commitment to quality and continuous improvement.</p>
                            <p>
                                We proudly serve OEMs and Tier 1 suppliers across various industrial sectors. Our company
                                stands for quality, reliability, and trustworthiness. With a strong focus on excellence, we
                                manufacture components that meet the highest industry standards.
                            </p>
                            <div class="about__author position__relative">
                                <h3 class="about__author--name h4">Gurwinder Singh</h3>
                                <span class="about__author--rank">Company CEO</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 about__content mb-4">
                        <p class="about__content--desc">
                            All our products are crafted using premium, quality-assured raw materials sourced from
                            reliable vendors. This ensures superior performance, enhanced durability, and greater
                            uptime—delivering maximum value to our customers.
                        </p>
                        <p class="about__content--desc">
                            At Sandal Enterprises, customer satisfaction is our top priority. Through advanced manufacturing
                            techniques, stringent quality control processes, and a dedicated workforce, we strive to deliver
                            dependable products that support the long-term success of our clients.
                        </p>
                        <p class="about__content--desc">
                            Company is engaged in manufacturing and supplying a wide variety of Sheet Metal Components . "We
                            are committed for quality & customer satisfaction" therefore, our product range is made in
                            compliance with international quality standards and is offered at leading industry prices
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h4>Our Mission</h4>
                        <p class="about__content--desc">
                            To deliver high-quality, precision-engineered sheet metal components that exceed customer
                            expectations in performance and reliability. We are committed to innovation, continuous
                            improvement, and building long-term partnerships with OEMs and Tier 1 suppliers through
                            excellence in manufacturing, integrity, and customer-centric service.
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h4>OUR VISION</h4>
                        <p class="about__content--desc">
                            To be recognized as a leading and trusted name in the sheet metal component industry—setting
                            benchmarks in quality, technology, and customer satisfaction—while contributing to the growth of
                            India's manufacturing sector and becoming a preferred partner globally.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="section--padding pt-0">
            <div class="container">
                @include('front.partials.certificates')
            </div>
        </section>

        <section class="testimonial__section testimonial__bg section--padding">
            <div class="container" data-aos="fade-up" data-aos-duration="1500">
                <div class="section__heading style2 text-center mb-40">
                    <h2 class="section__heading--maintitle">What People Are Saying</h2>
                </div>
                <div class="testimonial__section--inner">
                    <div class="testimonial__active--one  swiper">
                        <div class="swiper-wrapper">
                            @foreach ($testimonials as $item)
                                <div class="swiper-slide">
                                    <div class="testimonial__items--thumbnail">
                                        <img class="testimonial__items--thumbnail__img"
                                            src="{{ asset($item->image_url) }}" alt="{{ $item->title }}">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="swiper__nav--btn swiper-button-next">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class=" -chevron-right">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </div>
                        <div class="swiper__nav--btn swiper-button-prev">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class=" -chevron-left">
                                <polyline points="15 18 9 12 15 6"></polyline>
                            </svg>
                        </div>
                    </div>
                    <div class="testimonial__active--two swiper">
                        <div class="swiper-wrapper">
                            @foreach ($testimonials as $item)
                                <div class="swiper-slide">
                                    <div class="testimonial__items--content">
                                        <p class="testimonial__items--desc">{!! $item->content !!}</p>
                                        <ul class="rating testimonial__rating d-flex justify-content-center">
                                            <li class="rating__list">
                                                <span class="rating__icon">
                                                    <svg width="14" height="13" viewBox="0 0 14 13"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M6.08398 0.921875L4.56055 4.03906L1.11523 4.53125C0.505859 4.625 0.271484 5.375 0.716797 5.82031L3.17773 8.23438L2.5918 11.6328C2.49805 12.2422 3.1543 12.7109 3.69336 12.4297L6.76367 10.8125L9.81055 12.4297C10.3496 12.7109 11.0059 12.2422 10.9121 11.6328L10.3262 8.23438L12.7871 5.82031C13.2324 5.375 12.998 4.625 12.3887 4.53125L8.9668 4.03906L7.41992 0.921875C7.16211 0.382812 6.36523 0.359375 6.08398 0.921875Z"
                                                            fill="currentColor" />
                                                    </svg>
                                                </span>
                                            </li>
                                            <li class="rating__list">
                                                <span class="rating__icon">
                                                    <svg width="14" height="13" viewBox="0 0 14 13"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M6.08398 0.921875L4.56055 4.03906L1.11523 4.53125C0.505859 4.625 0.271484 5.375 0.716797 5.82031L3.17773 8.23438L2.5918 11.6328C2.49805 12.2422 3.1543 12.7109 3.69336 12.4297L6.76367 10.8125L9.81055 12.4297C10.3496 12.7109 11.0059 12.2422 10.9121 11.6328L10.3262 8.23438L12.7871 5.82031C13.2324 5.375 12.998 4.625 12.3887 4.53125L8.9668 4.03906L7.41992 0.921875C7.16211 0.382812 6.36523 0.359375 6.08398 0.921875Z"
                                                            fill="currentColor" />
                                                    </svg>
                                                </span>
                                            </li>
                                            <li class="rating__list">
                                                <span class="rating__icon">
                                                    <svg width="14" height="13" viewBox="0 0 14 13"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M6.08398 0.921875L4.56055 4.03906L1.11523 4.53125C0.505859 4.625 0.271484 5.375 0.716797 5.82031L3.17773 8.23438L2.5918 11.6328C2.49805 12.2422 3.1543 12.7109 3.69336 12.4297L6.76367 10.8125L9.81055 12.4297C10.3496 12.7109 11.0059 12.2422 10.9121 11.6328L10.3262 8.23438L12.7871 5.82031C13.2324 5.375 12.998 4.625 12.3887 4.53125L8.9668 4.03906L7.41992 0.921875C7.16211 0.382812 6.36523 0.359375 6.08398 0.921875Z"
                                                            fill="currentColor" />
                                                    </svg>
                                                </span>
                                            </li>
                                            <li class="rating__list">
                                                <span class="rating__icon">
                                                    <svg width="14" height="13" viewBox="0 0 14 13"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M6.08398 0.921875L4.56055 4.03906L1.11523 4.53125C0.505859 4.625 0.271484 5.375 0.716797 5.82031L3.17773 8.23438L2.5918 11.6328C2.49805 12.2422 3.1543 12.7109 3.69336 12.4297L6.76367 10.8125L9.81055 12.4297C10.3496 12.7109 11.0059 12.2422 10.9121 11.6328L10.3262 8.23438L12.7871 5.82031C13.2324 5.375 12.998 4.625 12.3887 4.53125L8.9668 4.03906L7.41992 0.921875C7.16211 0.382812 6.36523 0.359375 6.08398 0.921875Z"
                                                            fill="currentColor" />
                                                    </svg>
                                                </span>
                                            </li>
                                            <li class="rating__list">
                                                <span class="rating__icon">
                                                    <svg width="14" height="13" viewBox="0 0 14 13"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M6.08398 0.921875L4.56055 4.03906L1.11523 4.53125C0.505859 4.625 0.271484 5.375 0.716797 5.82031L3.17773 8.23438L2.5918 11.6328C2.49805 12.2422 3.1543 12.7109 3.69336 12.4297L6.76367 10.8125L9.81055 12.4297C10.3496 12.7109 11.0059 12.2422 10.9121 11.6328L10.3262 8.23438L12.7871 5.82031C13.2324 5.375 12.998 4.625 12.3887 4.53125L8.9668 4.03906L7.41992 0.921875C7.16211 0.382812 6.36523 0.359375 6.08398 0.921875Z"
                                                            fill="currentColor" />
                                                    </svg>
                                                </span>
                                            </li>
                                        </ul>
                                        <span class="testimonial__items--subtitle">{{ $item->name }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- End testimonial section -->

        <!-- Start blog section -->
        <section class="blog__section section--padding">
            <div class="container">
                <div
                    class="section__heading section__heading--flex border-bottom d-flex justify-content-between align-items-end mb-30">
                    <h2 class="section__heading--maintitle">Blog & article</h2>
                    <a class="view__all--link" href="{{ route('blogs') }}">View all Blog</a>
                </div>
                <div class="blog__section--inner blog__swiper--activation swiper">
                    <div class="swiper-wrapper">
                        @foreach ($home_blogs as $item)
                            <div class="swiper-slide">
                                <div class="blog__card" data-aos="flip-right" data-aos-duration="1500">
                                    <div class="blog__card--thumbnail">
                                        <a class="blog__card--thumbnail__link"
                                            href="{{ route('blog.details', $item->slug) }}">
                                            <img class="blog__card--thumbnail__img" src="{{ asset($item->image_url) }}"
                                                alt="blog-img">
                                        </a>
                                        @php
                                            $date = \Carbon\Carbon::parse($item->created_at);
                                        @endphp
                                        <span class="blog__card--meta__date">{{ $date->format('d') }} <br>
                                            {{ $date->format('M') }}</span>
                                    </div>
                                    <div class="blog__card--content">
                                        <span class="blog__card--meta">By: Sandal Enterprisers</span>
                                        <h3 class="blog__card--title"><a
                                                href="{{ route('blog.details', $item->slug) }}">{{ $item->title }}</a>
                                        </h3>
                                        <p class="blog__card--desc">
                                            {{ \Illuminate\Support\Str::limit(strip_tags($item->content), 100, '...') }}
                                        </p>
                                        <div class="blog__card--footer d-flex justify-content-between align-items-center">
                                            <a class="blog__card--btn__link"
                                                href="{{ route('blog.details', $item->slug) }}">Read more
                                                <!-- svg here -->
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="swiper__nav--btn swiper-button-next">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class=" -chevron-right">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </div>
                    <div class="swiper__nav--btn swiper-button-prev">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class=" -chevron-left">
                            <polyline points="15 18 9 12 15 6"></polyline>
                        </svg>
                    </div>
                </div>
            </div>
        </section>
        <!-- End blog section -->

        <!-- Start shipping section -->
        <section class="shipping__section">
            <div class="container">
                <div class="shipping__inner style2 d-flex">
                    <div class="shipping__items style2 d-flex align-items-center">
                        <div class="shipping__icon">
                            <img src="{{asset('assets/img/shipping1.webp')}}" alt="icon-img">
                        </div>
                        <div class="shipping__content">
                            <h2 class="shipping__content--title h3">Trusted Expertise</h2>
                            <p class="shipping__content--desc">Access well-researched</p>
                        </div>
                    </div>
                    <div class="shipping__items style2 d-flex align-items-center">
                        <div class="shipping__icon">
                            <img src="{{asset('assets/img/shipping2.webp')}}" alt="icon-img">
                        </div>
                        <div class="shipping__content">
                            <h2 class="shipping__content--title h3">24/7 Access</h2>
                            <p class="shipping__content--desc">Contact us 24 hours a day</p>
                        </div>
                    </div>
                    <div class="shipping__items style2 d-flex align-items-center">
                        <div class="shipping__icon">
                            <img src="{{asset('assets/img/shipping3.webp')}}" alt="icon-img">
                        </div>
                        <div class="shipping__content">
                            <h2 class="shipping__content--title h3">Reliable & Accurate</h2>
                            <p class="shipping__content--desc">You have 30 days to Return</p>
                        </div>
                    </div>
                    <div class="shipping__items style2 d-flex align-items-center">
                        <div class="shipping__icon">
                            <img src="{{asset('assets/img/shipping4.webp')}}" alt="icon-img">
                        </div>
                        <div class="shipping__content">
                            <h2 class="shipping__content--title h3">Secure & Confidential</h2>
                            <p class="shipping__content--desc">Your data and activity are always protected</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End shipping section -->

    </main>
@endsection
