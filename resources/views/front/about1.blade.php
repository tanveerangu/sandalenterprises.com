@extends('layouts.front')
@section('content')
    @include('front.partials.redesign-styles')

    <main class="main__content_wrapper">
        <div class="ab">
            <section class="ab-hero">
                <img src="{{ asset('assets/img/about/press-line.webp') }}" alt="Line of power presses in the Sandal Enterprises workshop">
                <div class="container">
                    <h1>Precision sheet metal components, made in Ludhiana</h1>
                    <p>Sandal Enterprises Pvt. Ltd. manufactures and supplies components for OEMs and Tier 1 suppliers across industrial sectors.</p>
                </div>
            </section>

            <div class="container">
                <dl class="ab-block">
                    <div><dt>Established</dt><dd>2009</dd></div>
                    <div><dt>Industry experience</dt><dd>30+ years</dd></div>
                    <div><dt>Works</dt><dd>Ludhiana, Punjab</dd></div>
                    <div><dt>Certified to</dt><dd>ISO 9001:2015<br>IATF 16949:2016</dd></div>
                </dl>
            </div>

            <section class="ab-section">
                <div class="container">
                    <div class="ab-story">
                        <div>
                            <h2 class="ab-h2">Who we are</h2>
                            <p>Led by Mr. Sukhminder Singh and Mr. Gurvinder Singh, Sandal Enterprises is a trusted name in precision sheet metal components. Our company stands for quality, reliability and trustworthiness.</p>
                            <p>We craft our products from quality-assured raw materials sourced from reliable vendors, for better performance, durability and uptime.</p>
                            <p>Customer satisfaction is our top priority. Advanced manufacturing techniques, stringent quality control and a dedicated workforce help us deliver dependable products that meet international quality standards at leading industry prices.</p>
                            <div class="ab-lead">
                                <h3>Gurwinder Singh</h3>
                                <span>Company CEO</span>
                            </div>
                        </div>
                        <img src="{{ asset('assets/img/about/laser-cutting.webp') }}" alt="Fibre laser cutting machine" loading="lazy">
                    </div>

                    <dl class="ab-numbers">
                        <div><dt>Skilled team members</dt><dd>50</dd></div>
                        <div><dt>Happy customers</dt><dd>1000</dd></div>
                        <div><dt>Products</dt><dd>50</dd></div>
                    </dl>
                </div>
            </section>

            <section class="ab-section ab-floor">
                <div class="container">
                    <h2 class="ab-h2">Inside our works</h2>
                    <div class="ab-photos">
                        <figure>
                            <img src="{{ asset('assets/img/about/die-racks.webp') }}" alt="Racks of press dies" loading="lazy">
                            <figcaption>Die storage</figcaption>
                        </figure>
                        <figure>
                            <img src="{{ asset('assets/img/about/tool-bench.webp') }}" alt="Machines on a workshop bench" loading="lazy">
                            <figcaption>Machine bench</figcaption>
                        </figure>
                        <figure>
                            <img src="{{ asset('assets/img/about/cmm-inspection.webp') }}" alt="Coordinate measuring machine" loading="lazy">
                            <figcaption>Inspection on the coordinate measuring machine</figcaption>
                        </figure>
                    </div>
                    <p style="margin: 28px 0 0"><a href="{{ route('infrastructure') }}" style="text-decoration: underline">See all our infrastructure</a></p>
                </div>
            </section>

            <section class="ab-section ab-purpose">
                <div class="container">
                    <div>
                        <h2 class="ab-h2">Our mission</h2>
                        <p>To deliver high-quality, precision-engineered sheet metal components that exceed customer expectations in performance and reliability. We are committed to innovation, continuous improvement, and building long-term partnerships with OEMs and Tier 1 suppliers through excellence in manufacturing, integrity, and customer-centric service.</p>
                    </div>
                    <div>
                        <h2 class="ab-h2">Our vision</h2>
                        <p>To be recognized as a leading and trusted name in the sheet metal component industry, setting benchmarks in quality, technology and customer satisfaction, while contributing to the growth of India's manufacturing sector and becoming a preferred partner globally.</p>
                    </div>
                </div>
            </section>

            <section class="ab-section">
                <div class="container">
                    @include('front.partials.certificates')
                </div>
            </section>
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
            <section class="ab-section ab-contact">
                <div class="container">
                    <h2 class="ab-h2">Need a sheet metal component made?</h2>
                    <a href="{{ route('contact') }}" class="search__filter--btn primary__btn w-auto">Contact us</a>
                </div>
            </section>
        </div>
    </main>
@endsection
