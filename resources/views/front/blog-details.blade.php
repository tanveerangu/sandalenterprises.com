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
                                <li class="breadcrumb__content--menu__items"><span>Blog Details</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End breadcrumb section -->

        <!-- Start blog details section -->
        <section class="blog__details--section section--padding">
            <div class="container">
                <div class="row">
                    <div class="col-xl-9 col-lg-8" data-aos="fade-right" data-aos-duration="1500">
                        <div class="blog__details--wrapper">
                            <div class="entry__blog">
                                <div class="blog__post--header mb-30">
                                    <h2 class="post__header--title mb-15">{{ $blogs->title }}</h2>
                                    @php
                                        $date = \Carbon\Carbon::parse($blogs->created_at);
                                    @endphp
                                    <p class="blog__post--meta">{{ $date->format('d') }} {{ $date->format('M') }}</p>
                                </div>
                                <div class="blog__thumbnail mb-30">
                                    <img class="blog__thumbnail--img border-radius-10" src="{{ asset($blogs->image_url) }}"
                                        alt="blog-img" style="width: 100%">
                                </div>
                                <div class="blog__details--content">
                                    {!! $blogs->content !!}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4" data-aos="fade-left" data-aos-duration="1500">
                        <div class="blog__sidebar--widget left widget__area">
                            <div class="single__widget widget__bg">
                                <h2 class="widget__title h3">Latest Blogs</h2>
                                @foreach ($latestBlogs as $latest)
                                    <div class="widget__post--article">
                                        <div class="post__article--items d-flex align-items-center mb-3">
                                            <div class="post__article--thumbnail">
                                                <a class="display-block" href="{{ route('blog.details', $latest->slug) }}">
                                                    <img class="post__article--thumbnail__img"
                                                        src="{{ asset($latest->image_url) }}" alt="article-img">
                                                </a>
                                            </div>
                                            <div class="post__article--content">
                                                <h3 class="post__article--content__title">
                                                    <a href="{{ route('blog.details', $latest->slug) }}">
                                                        {{ \Illuminate\Support\Str::limit($latest->title, 35) }}
                                                    </a>
                                                </h3>
                                                <span
                                                    class="meta__deta">{{ \Carbon\Carbon::parse($latest->created_at)->format('M d, Y') }}</span>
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
        <!-- End blog details section -->
    </main>
@endsection
