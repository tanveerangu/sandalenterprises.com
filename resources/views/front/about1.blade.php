@extends('layouts.front')
@section('content')
@include('front.partials.redesign-styles')
<main class="main__content_wrapper">
<div class="ab">
<section class="ab-hero short">
<div class="ab-slides"><img src="{{ asset('assets/img/about/press-line.webp') }}" alt="Line of power presses at Sandal Enterprises"></div>
<div class="container">
<h1><span>Precision sheet metal,</span><span>made in Ludhiana</span></h1>
<i class="ab-cut"></i>
<p>Sandal Enterprises Pvt. Ltd. manufactures and supplies components for OEMs and Tier 1 suppliers across industrial sectors.</p>
</div></section>
<div class="container">
    <dl class="ab-block" data-rv>
        <div><dt>Established</dt><dd>2009</dd></div>
        <div><dt>Industry experience</dt><dd>30+ years</dd></div>
        <div><dt>Works</dt><dd>Ludhiana, Punjab</dd></div>
        <div><dt>Certified to</dt><dd>ISO 9001:2015<br>IATF 16949:2016</dd></div>
    </dl>
</div>
<section class="ab-section"><div class="container"><div class="ab-story">
<div class="ab-stack" data-rv><img src="{{ asset('assets/img/about/laser-cutting.webp') }}" alt="Fibre laser cutting machine"><img src="{{ asset('assets/img/about/tool-bench.webp') }}" alt="Machines on a workshop bench"></div>
<div data-rv style="--d:.15s">
<h2>Who we are</h2><i class="ab-cut"></i>
<p>Led by Mr. Sukhminder Singh and Mr. Gurvinder Singh, Sandal Enterprises is a trusted name in precision sheet metal components. Our company stands for quality, reliability and trustworthiness.</p>
<p>We craft our products from quality-assured raw materials sourced from reliable vendors, for better performance, durability and uptime.</p>
<p>Customer satisfaction is our top priority. Advanced manufacturing techniques, stringent quality control and a dedicated workforce help us deliver dependable products that meet international quality standards at leading industry prices.</p>
<div class="ab-lead"><h3>Gurwinder Singh</h3><span>Company CEO</span></div>
</div></div></div></section>
<dl class="ab-numbers" data-rv>
    <div><dt>Skilled team members</dt><dd data-count="50">50</dd></div>
    <div><dt>Happy customers</dt><dd data-count="1000">1000</dd></div>
    <div><dt>Products</dt><dd data-count="50">50</dd></div>
</dl>
<section class="ab-section ab-soft"><div class="container">
<div class="ab-head" data-rv><h2>What we work with</h2><i class="ab-cut"></i><p>Sheet metal, welded and machined components, made and checked at our works in Ludhiana.</p></div>
<div class="ab-grid"><div class="ab-tile" data-rv style="--d:0.0s"><img src="{{ asset('assets/img/about/die-racks.webp') }}" alt="Press dies on racks" loading="lazy"><h3>Press shop and dies</h3></div><div class="ab-tile" data-rv style="--d:0.12s"><img src="{{ asset('assets/img/about/laser-cutting.webp') }}" alt="Fibre laser cutting machine" loading="lazy"><h3>Laser cutting</h3></div><div class="ab-tile" data-rv style="--d:0.24s"><img src="{{ asset('assets/img/about/laser-welding.webp') }}" alt="Laser welding machine" loading="lazy"><h3>Laser welding</h3></div><div class="ab-tile" data-rv style="--d:0.36s"><img src="{{ asset('assets/img/about/microscope.webp') }}" alt="Weld section viewed under a microscope" loading="lazy"><h3>Inspection</h3></div></div>
<p style="margin:32px 0 0" data-rv><a href="{{ route('infrastructure') }}" style="text-decoration:underline">See all our infrastructure</a></p>
</div></section>
<section class="ab-section ab-dark"><div class="container"><div class="ab-two">
<div data-rv><div class="ab-panel"><h3>Our mission</h3><p>To deliver high-quality, precision-engineered sheet metal components that exceed customer expectations in performance and reliability. We are committed to innovation, continuous improvement, and building long-term partnerships with OEMs and Tier 1 suppliers through excellence in manufacturing, integrity, and customer-centric service.</p></div></div>
<div data-rv style="--d:.15s"><div class="ab-panel"><h3>Our vision</h3><p>To be recognized as a leading and trusted name in the sheet metal component industry, setting benchmarks in quality, technology and customer satisfaction, while contributing to the growth of India's manufacturing sector and becoming a preferred partner globally.</p></div></div>
</div></div></section>
<section class="ab-section"><div class="container">
<div class="ab-head" data-rv><h2>Certified quality</h2><i class="ab-cut"></i><p>Audited by TÜV Rheinland. Select a certificate to read it in full.</p></div>
<div class="ab-certs"><div data-rv style="--d:0.0s"><a class="glightbox" data-gallery="certificates" href="{{ asset('assets/img/iso-9001-2026.webp') }}"><img src="{{ asset('assets/img/iso-9001-2026.webp') }}" alt="ISO 9001:2015 certificate" loading="lazy"><h3>ISO 9001:2015</h3><span>Valid until 11 May 2029</span></a></div><div data-rv style="--d:0.15s"><a class="glightbox" data-gallery="certificates" href="{{ asset('assets/img/iatf-16949-2026.webp') }}"><img src="{{ asset('assets/img/iatf-16949-2026.webp') }}" alt="IATF 16949:2016 certificate" loading="lazy"><h3>IATF 16949:2016</h3><span>Valid until 11 May 2029</span></a></div></div>
</div></section>
</div>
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
<div class="ab">
<section class="ab-section ab-dark ab-cta"><div class="container">
    <div data-rv><h2>Need a sheet metal component made?</h2><i class="ab-cut"></i></div>
    <a href="{{ route('contact') }}" class="ab-btn" data-rv>Contact us</a>
</div></section>
</div>
</main>
@include('front.partials.redesign-script')
@endsection
