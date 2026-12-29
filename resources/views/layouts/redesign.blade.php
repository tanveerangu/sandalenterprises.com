@php
    $list = fn ($v) => is_array($v) ? $v : (json_decode($v ?? '', true) ?: []);
    $social = array_filter($list($settings->social_links));
    $phones = array_values(array_filter($list($settings->contact_phones)));
    $emails = array_values(array_filter($list($settings->contact_emails)));
    $nav = [
        ['home1', 'Home'],
        ['about1', 'About Us'],
        ['products', 'Our Products'],
        ['infrastructure', 'Infrastructure'],
        ['contact', 'Contact'],
    ];
@endphp
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>{{ $settings->site_name }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset($settings->favicon) }}">

    <!-- ======= All CSS Plugins here ======== -->
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/glightbox.min.css') }}">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700&family=Rubik:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,300;1,400;1,500&display=swap"
        rel="stylesheet">

    <!-- Plugin css -->
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/bootstrap.min.css') }}">

    <!-- Custom Style CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Semi+Condensed:wght@500;600;700&display=swap">
    <style>
        .rd-top,.rd-head,.rd-foot,.rd-float{--ink:#101821;--line:#d3dae0;--accent:var(--secondary-color)}
        .rd-top{background:var(--ink);color:#c5ced6;font-size:14px}
        .rd-top .container{display:flex;justify-content:space-between;gap:20px;padding-top:9px;padding-bottom:9px}
        .rd-top a{color:#fff;margin-right:24px}
        .rd-top a i{color:var(--accent);margin-right:8px}
        .rd-head{position:sticky;top:0;z-index:99;background:#fff;border-bottom:1px solid var(--line);transition:box-shadow .3s}
        .rd-head.scrolled{box-shadow:0 10px 30px rgba(16,24,33,.14)}
        .rd-head .container{display:flex;align-items:center;justify-content:space-between;gap:20px;min-height:86px;transition:min-height .3s}
        .rd-head.scrolled .container{min-height:68px}
        .rd-brand{display:flex;align-items:center;gap:12px;color:var(--ink);font:700 23px/1 'Barlow Semi Condensed','Arial Narrow',sans-serif}
        .rd-brand img{height:56px;width:auto;transition:height .3s}
        .rd-head.scrolled .rd-brand img{height:46px}
        .rd-nav{display:flex;align-items:center;gap:30px;margin:0}
        .rd-nav a{position:relative;display:block;padding:10px 0;color:var(--ink);font:600 18px 'Barlow Semi Condensed','Arial Narrow',sans-serif}
        .rd-nav a::after{content:'';position:absolute;left:0;right:0;bottom:2px;height:3px;background:var(--accent);transform:scaleX(0);transform-origin:left;transition:transform .35s}
        .rd-nav a:hover::after,.rd-nav a.active::after{transform:scaleX(1)}
        .rd-nav .rd-quote a{background:var(--accent);color:#fff;padding:12px 24px}
        .rd-nav .rd-quote a::after{display:none}
        .rd-toggle{display:none;background:none;border:1px solid var(--line);padding:8px 14px;font-size:22px;color:var(--ink)}
        .rd-foot{background:var(--ink);color:#aab6c1;font-size:15px;line-height:1.7;border-top:4px solid var(--accent)}
        .rd-foot .main__footer{padding:72px 0 48px}
        .rd-cols{display:grid;grid-template-columns:1.5fr .8fr 1.2fr 1.3fr;gap:40px}
        .rd-foot h2{color:#fff;font:600 22px 'Barlow Semi Condensed','Arial Narrow',sans-serif;margin-bottom:18px}
        .rd-foot h2::after{content:'';display:block;width:36px;height:3px;background:var(--accent);margin-top:10px}
        .rd-foot p{color:#aab6c1;font-size:15px;line-height:1.7;margin-bottom:14px}
        .rd-foot a{color:#d9e0e6;transition:color .25s,padding .25s}
        .rd-foot a:hover{color:#fff}
        .rd-links a{display:inline-block;padding:4px 0}
        .rd-links a:hover{padding-left:8px}
        .rd-contact li{display:flex;gap:12px;margin-bottom:12px;overflow-wrap:anywhere}
        .rd-contact i{color:var(--accent);margin-top:6px;width:16px}
        .rd-logo{display:inline-block;background:#fff;padding:8px 14px;margin-bottom:18px}
        .rd-logo img{height:60px;width:auto}
        .rd-social{display:flex;gap:10px}
        .rd-social a{width:40px;height:40px;display:grid;place-items:center;border:1px solid rgba(255,255,255,.25)}
        .rd-social a:hover{background:var(--accent);border-color:var(--accent)}
        .rd-map iframe{width:100%;height:220px;border:0;display:block}
        .rd-bottom{border-top:1px solid rgba(255,255,255,.12);padding:20px 0;font-size:14px}
        .rd-float{position:fixed;left:18px;bottom:18px;z-index:98;display:flex;flex-direction:column;gap:10px}
        .rd-float a{width:52px;height:52px;border-radius:50%;display:grid;place-items:center;color:#fff;font-size:24px;box-shadow:0 8px 20px rgba(0,0,0,.25);transition:transform .25s}
        .rd-float a:hover{transform:scale(1.1);color:#fff}
        .rd-head a:focus-visible,.rd-foot a:focus-visible,.rd-float a:focus-visible,.rd-toggle:focus-visible{outline:3px solid #ffb000;outline-offset:3px}
        @media(max-width:991px){
            .rd-top{display:none}
            .rd-toggle{display:block}
            .rd-nav{display:none;position:absolute;left:0;right:0;top:100%;background:#fff;flex-direction:column;align-items:stretch;gap:0;padding:8px 20px 20px;box-shadow:0 20px 30px rgba(16,24,33,.15);max-height:75vh;overflow:auto}
            .rd-head.open .rd-nav{display:flex}
            .rd-nav .rd-quote{margin-top:12px;text-align:center}
            .rd-cols{grid-template-columns:1fr 1fr}
        }
        @media(max-width:575px){
            .rd-cols{grid-template-columns:1fr}
            .rd-brand span{font-size:19px}
        }
    </style>
</head>

<body>
    <div class="rd-top">
        <div class="container">
            <div>
                @if ($phones)
                    <a href="tel:+91{{ preg_replace('/\D/', '', $phones[0]) }}"><i class="fa-solid fa-phone"></i>+91 {{ $phones[0] }}</a>
                @endif
                @if ($emails)
                    <a href="mailto:{{ $emails[0] }}"><i class="fa-solid fa-envelope"></i>{{ $emails[0] }}</a>
                @endif
            </div>
            <div>ISO 9001:2015 and IATF 16949:2016 certified</div>
        </div>
    </div>

    <header class="rd-head" id="rdHead">
        <div class="container">
            <a class="rd-brand" href="{{ route('home1') }}">
                <img src="{{ asset($settings->light_logo) }}" alt="">
                <span>{{ $settings->site_name }}</span>
            </a>
            <button type="button" class="rd-toggle" aria-label="Menu" aria-expanded="false" aria-controls="rdNav"><i class="fa-solid fa-bars"></i></button>
            <nav>
                <ul class="rd-nav" id="rdNav">
                    @foreach ($nav as [$name, $label])
                        <li class="{{ $name === 'contact' ? 'rd-quote' : '' }}">
                            <a class="{{ request()->routeIs($name) ? 'active' : '' }}" href="{{ route($name) }}">{{ $name === 'contact' ? 'Contact us' : $label }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </div>
    </header>

    @yield('content')

    <footer class="rd-foot">
        <div class="container">
            <div class="main__footer">
                <div class="rd-cols">
                    <div>
                        <span class="rd-logo"><img src="{{ asset($settings->light_logo) }}" alt="{{ $settings->site_name }}"></span>
                        <p>{{ $settings->footer_text }}</p>
                        <div class="rd-social">
                            @foreach ($social as $network => $url)
                                <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($network) }}"><i class="fa-brands fa-{{ $network === 'twitter' ? 'x-twitter' : ($network === 'facebook' ? 'facebook-f' : $network) }}"></i></a>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <h2>Quick links</h2>
                        <ul class="rd-links">
                            @foreach ($nav as [$name, $label])
                                <li><a href="{{ route($name) }}">{{ $label }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    <div>
                        <h2>Contact</h2>
                        <ul class="rd-contact">
                            @if ($settings->address)
                                <li><i class="fa-solid fa-location-dot"></i><span>{{ $settings->address }}</span></li>
                            @endif
                            @foreach ($phones as $phone)
                                <li><i class="fa-solid fa-phone"></i><a href="tel:+91{{ preg_replace('/\D/', '', $phone) }}">+91 {{ $phone }}</a></li>
                            @endforeach
                            @foreach ($emails as $email)
                                <li><i class="fa-solid fa-envelope"></i><a href="mailto:{{ $email }}">{{ $email }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    <div>
                        <h2>Find us</h2>
                        <div class="rd-map">{!! $settings->map_iframe !!}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="rd-bottom">
            <div class="container">&copy; {{ date('Y') }} {{ $settings->site_name }}. All rights reserved. Powered by <a href="https://digitalconnexions.in/" target="_blank" rel="noopener">Digital Connexions</a>.</div>
        </div>
    </footer>

    <div class="rd-float">
        @if ($settings->whatsapp_number)
            <a href="https://wa.me/{{ $settings->whatsapp_number }}" style="background:#1fae55" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
        @endif
        @if ($phones)
            <a href="tel:+91{{ preg_replace('/\D/', '', $phones[0]) }}" style="background:var(--accent)" aria-label="Call us"><i class="fa-solid fa-phone"></i></a>
        @endif
    </div>

    <button id="scroll__top" aria-label="Back to top"><i class="fa-solid fa-arrow-up"></i></button>

    <script>
        (function () {
            var head = document.getElementById('rdHead'), btn = head.querySelector('.rd-toggle');
            addEventListener('scroll', function () { head.classList.toggle('scrolled', scrollY > 40); }, { passive: true });
            btn.addEventListener('click', function () {
                btn.setAttribute('aria-expanded', head.classList.toggle('open'));
            });
        })();
    </script>
    <!-- All Script JS Plugins here  -->
    <!-- Aos -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
    <script src="{{ asset('assets/js/vendor/popper.js') }}" defer="defer"></script>
    <script src="{{ asset('assets/js/vendor/bootstrap.min.js') }}" defer="defer"></script>
    <script src="{{ asset('assets/js/plugins/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/glightbox.min.js') }}"></script>

    <!-- Customscript js -->
    <script src="{{ asset('assets/js/script.js') }}"></script>

</body>

</html>
