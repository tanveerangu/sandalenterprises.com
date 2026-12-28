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
                                <li class="breadcrumb__content--menu__items">
                                    <a href="{{ route('index') }}">Home</a>
                                </li>
                                <li class="breadcrumb__content--menu__items">
                                    <a href="{{ route('infrastructure') }}">Infrastructure</a>
                                </li>
                                <li class="breadcrumb__content--menu__items">
                                    <span>{{ $infrastructure_category->title }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End breadcrumb section -->

        <!-- Start portfolio section -->
        <section class="portfolio__section section--padding">
            <div class="container">
                <div class="portfolio__section--inner">

                    <div class="row">
                        <div class="col-lg-3 col-md-4 mb-3">
                            <div class="shop__sidebar--widget widget__area">
                                <div class="single__widget widget__bg">
                                    <h2 class="widget__title h3">Categories</h2>
                                    <ul class="widget__categories--menu">
                                        @foreach ($infrastructure_categories as $item)
                                            <li class="widget__categories--menu__list py-2">
                                                <a href="{{ route('infrastructure-Category', $item->slug) }}"
                                                    class="d-block"
                                                    style="{{ $item->slug == $infrastructure_category->slug ? 'color: red;' : '' }}">
                                                    <label
                                                        class="widget__categories--menu__label d-flex align-items-center">
                                                        <span
                                                            class="widget__categories--menu__text">{{ $item->title }}</span>
                                                    </label>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-9 col-md-8">
                            <div class="row row-cols-lg-3 row-cols-md-3 row-cols-sm-2 row-cols-2 mb--n30">
                                @foreach ($infrastructure_category->galleries as $item)
                                    <div class="col mb-30">
                                        <div class="portfolio__items">
                                            <div class="portfolio__items--thumbnail position__relative">
                                                <a class="portfolio__items--thumbnail__link display-block glightbox"
                                                    data-gallery="portfolio" href="{{ asset($item->image_url) }}"><img
                                                        class="portfolio__items--thumbnail__img"
                                                        src="{{ asset($item->image_url) }}" alt="portfolio-img">
                                                    <div class="portfolio__view--icon">
                                                        <span class="portfolio__view--icon__link "><svg
                                                                xmlns="http://www.w3.org/2000/svg" width="25.697"
                                                                height="20.066" viewBox="0 0 39.697 27.066">
                                                                <path
                                                                    d="M20.849,4.5A21.341,21.341,0,0,0,1,18.033a21.322,21.322,0,0,0,39.7,0A21.341,21.341,0,0,0,20.849,4.5Zm0,22.555a9.022,9.022,0,1,1,9.022-9.022A9.025,9.025,0,0,1,20.849,27.055Zm0-14.435a5.413,5.413,0,1,0,5.413,5.413A5.406,5.406,0,0,0,20.849,12.62Z"
                                                                    transform="translate(-1 -4.5)" fill="currentColor">
                                                                </path>
                                                            </svg>
                                                        </span>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </section>
        <!-- End portfolio section -->
    </main>
@endsection
