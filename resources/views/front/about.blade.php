@extends('layouts.front')
@section('content')
    <main class="main__content_wrapper">

        <!-- Start breadcrumb section -->
        <section class="breadcrumb__section breadcrumb__bg">
            <div class="container" data-aos="fade-up" data-aos-duration=
            "1500">
                <div class="row row-cols-1">
                    <div class="col">
                        <div class="breadcrumb__content text-center">
                            <ul class="breadcrumb__content--menu d-flex justify-content-center">
                                <li class="breadcrumb__content--menu__items"><a href="{{ route('index') }}">Home</a></li>
                                <li class="breadcrumb__content--menu__items"><span>About Us</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End breadcrumb section -->

        <!-- Start about section -->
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
                    <div class="col-md-6 mb-3">
                        <h4>Our Mission</h4>
                        <p class="about__content--desc">
                            To deliver high-quality, precision-engineered sheet metal components that exceed customer
                            expectations in performance and reliability. We are committed to innovation, continuous
                            improvement, and building long-term partnerships with OEMs and Tier 1 suppliers through
                            excellence in manufacturing, integrity, and customer-centric service.
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h4>OUR VISION</h4>
                        <p class="about__content--desc">
                            To be recognized as a leading and trusted name in the sheet metal component industry—setting
                            benchmarks in quality, technology, and customer satisfaction—while contributing to the growth of
                            India's manufacturing sector and becoming a preferred partner globally.
                        </p>
                    </div>
                    <div class="col-md-6">
                        <img src="{{ asset('assets/img/c1.png') }}" class="img-fluid">
                    </div>
                    <div class="col-md-6">
                        <img src="{{ asset('assets/img/c2.png') }}" class="img-fluid">
                    </div>
                </div>
            </div>
        </section>
        <!-- End about section -->

        <!-- Start counterup banner section -->
        <div class="counterup__banner--section counterup__banner__bg2" id="funfactId">
            <div class="container">
                <div class="row row-cols-1 align-items-center">
                    <div class="col">
                        <div
                            class="counterup__banner--inner position__relative d-flex align-items-center justify-content-between">

                            <div class="counterup__items text-center">
                                <div class="counterup__icon mb-2">
                                    <i class="fas fa-calendar-alt fa-2x" style="color: #f39c12;"></i>
                                </div>
                                <h2 class="counterup__title">YEARS OF <br> FOUNDATION</h2>
                                <span class="counterup__number js-counter" data-count="10">10</span>
                            </div>

                            <div class="counterup__items text-center">
                                <div class="counterup__icon mb-2">
                                    <i class="fas fa-users fa-2x" style="color: #3498db;"></i>
                                </div>
                                <h2 class="counterup__title">SKILLED TEAM <br> MEMBERS</h2>
                                <span class="counterup__number js-counter" data-count="50">50</span>
                            </div>

                            <div class="counterup__items text-center">
                                <div class="counterup__icon mb-2">
                                    <i class="fas fa-smile fa-2x" style="color: #2ecc71;"></i>
                                </div>
                                <h2 class="counterup__title">HAPPY <br> CUSTOMERS</h2>
                                <span class="counterup__number js-counter" data-count="1000">1000</span>
                            </div>

                            <div class="counterup__items text-center">
                                <div class="counterup__icon mb-2">
                                    <i class="fas fa-box-open fa-2x" style="color: #e74c3c;"></i>
                                </div>
                                <h2 class="counterup__title">OUR <br> PRODUCTS</h2>
                                <span class="counterup__number js-counter" data-count="50">50</span>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End counterup banner section -->


        <!-- Start testimonial section -->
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
                                        <img class="testimonial__items--thumbnail__img" src="{{ asset($item->image_url) }}"
                                            alt="{{ $item->title }}">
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

        <!-- Start shipping section -->
        <section class="shipping__section">
            <div class="container">
                <div class="shipping__inner style2 d-flex">
                    <div class="shipping__items style2 d-flex align-items-center">
                        <div class="shipping__icon">
                            <img src="assets/img/other/shipping1.webp" alt="icon-img">
                        </div>
                        <div class="shipping__content">
                            <h2 class="shipping__content--title h3">Trusted Expertise</h2>
                            <p class="shipping__content--desc">Access well-researched</p>
                        </div>
                    </div>
                    <div class="shipping__items style2 d-flex align-items-center">
                        <div class="shipping__icon">
                            <img src="assets/img/other/shipping2.webp" alt="icon-img">
                        </div>
                        <div class="shipping__content">
                            <h2 class="shipping__content--title h3">24/7 Access</h2>
                            <p class="shipping__content--desc">Contact us 24 hours a day</p>
                        </div>
                    </div>
                    <div class="shipping__items style2 d-flex align-items-center">
                        <div class="shipping__icon">
                            <img src="assets/img/other/shipping3.webp" alt="icon-img">
                        </div>
                        <div class="shipping__content">
                            <h2 class="shipping__content--title h3">Reliable & Accurate</h2>
                            <p class="shipping__content--desc">You have 30 days to Return</p>
                        </div>
                    </div>
                    <div class="shipping__items style2 d-flex align-items-center">
                        <div class="shipping__icon">
                            <img src="assets/img/other/shipping4.webp" alt="icon-img">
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
