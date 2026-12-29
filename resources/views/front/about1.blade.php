@extends('layouts.redesign')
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
@include('front.partials.testimonials')
<section class="ab-section ab-dark ab-cta"><div class="container">
    <div data-rv><h2>Need a sheet metal component made?</h2><i class="ab-cut"></i></div>
    <a href="{{ route('contact') }}" class="ab-btn" data-rv>Contact us</a>
</div></section>
</div>
</main>
@include('front.partials.redesign-script')
@endsection
