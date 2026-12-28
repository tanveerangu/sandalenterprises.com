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
                                <li class="breadcrumb__content--menu__items"><span>Blogs</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="blog__section section--padding">
            <div class="container">
                <div class="blog__section--inner">
                    <div class="row mb--n30">
                        @foreach ($blogs as $item)
                            <div class="col-lg-4 col-md-6 col-sm-6 mb-30" data-aos="flip-right" data-aos-duration="1500">
                                <div class="blog__card">
                                    <div class="blog__card--thumbnail">
                                        <a class="blog__card--thumbnail__link"
                                            href="{{ route('blog.details', $item->slug) }}"><img
                                                class="blog__card--thumbnail__img" src="{{ asset($item->image_url) }}"
                                                alt="blog-img"></a>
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
                    @if ($blogs->total() > $blogs->perPage())
                        <div class="pagination__area bg__gray--color">
                            <nav class="pagination justify-content-center">
                                <ul class="pagination__wrapper d-flex align-items-center justify-content-center">
                                    {{-- Previous Page Link --}}
                                    @if ($blogs->onFirstPage())
                                        <li class="pagination__list disabled">
                                            <span class="pagination__item--arrow link">
                                                <!-- Left arrow SVG -->
                                            </span>
                                        </li>
                                    @else
                                        <li class="pagination__list">
                                            <a href="{{ $blogs->previousPageUrl() }}" class="pagination__item--arrow link">
                                                <!-- Left arrow SVG -->
                                            </a>
                                        </li>
                                    @endif

                                    {{-- Page numbers --}}
                                    @foreach ($blogs->getUrlRange(1, $blogs->lastPage()) as $page => $url)
                                        @if ($page == $blogs->currentPage())
                                            <li class="pagination__list">
                                                <span
                                                    class="pagination__item pagination__item--current">{{ $page }}</span>
                                            </li>
                                        @else
                                            <li class="pagination__list">
                                                <a class="pagination__item link"
                                                    href="{{ $url }}">{{ $page }}</a>
                                            </li>
                                        @endif
                                    @endforeach

                                    {{-- Next Page Link --}}
                                    @if ($blogs->hasMorePages())
                                        <li class="pagination__list">
                                            <a href="{{ $blogs->nextPageUrl() }}" class="pagination__item--arrow link">
                                                <!-- Right arrow SVG -->
                                            </a>
                                        </li>
                                    @else
                                        <li class="pagination__list disabled">
                                            <span class="pagination__item--arrow link">
                                                <!-- Right arrow SVG -->
                                            </span>
                                        </li>
                                    @endif
                                </ul>
                            </nav>
                        </div>
                    @endif
                </div>
            </div>
        </section>

    </main>
@endsection
