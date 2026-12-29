@if ($testimonials->count())
<style>
    .ab-t-head{display:flex;justify-content:space-between;align-items:flex-end;gap:24px;flex-wrap:wrap;margin-bottom:40px}
    .ab-t-nav{display:flex;gap:10px}
    .ab-t-nav button{width:52px;height:52px;border:2px solid var(--ink);background:transparent;color:var(--ink);font-size:18px;transition:background .3s,color .3s,border-color .3s}
    .ab-t-nav button:hover{background:var(--accent);border-color:var(--accent);color:#fff}
    .ab-t-track{display:grid;grid-auto-flow:column;grid-auto-columns:calc((100% - 48px)/3);gap:24px;overflow-x:auto;scroll-snap-type:x mandatory;scroll-behavior:smooth;scrollbar-width:none;padding:8px 0 30px}
    .ab-t-track::-webkit-scrollbar{display:none}
    .ab .ab-t-card{scroll-snap-align:start;display:flex;flex-direction:column;margin:0;padding:36px 32px;background:#fff;border-top:4px solid var(--accent);box-shadow:0 12px 28px rgba(16,24,33,.1);transition:transform .35s}
    .ab .ab-t-card:hover{transform:translateY(-6px)}
    .ab-t-card>i{font-size:38px;color:var(--accent);margin-bottom:20px}
    .ab-t-card blockquote{flex:1;margin:0 0 28px;font-size:16px;line-height:1.75}
    .ab-t-card figcaption{display:flex;align-items:center;gap:14px;border-top:1px solid var(--line);padding-top:20px;font:700 22px 'Barlow Semi Condensed','Arial Narrow',sans-serif}
    .ab .ab-t-card figcaption img{width:58px;height:58px;border-radius:50%;object-fit:cover}
    @media(max-width:991px){.ab-t-track{grid-auto-columns:calc((100% - 24px)/2)}}
    @media(max-width:575px){.ab-t-track{grid-auto-columns:100%}.ab .ab-t-card{padding:28px 22px}}
</style>
<section class="ab-section ab-soft ab-testimonials">
    <div class="container">
        <div class="ab-t-head" data-rv>
            <div><h2>What people are saying</h2><i class="ab-cut"></i></div>
            <div class="ab-t-nav">
                <button type="button" data-dir="-1" aria-label="Previous testimonial"><i class="fa-solid fa-arrow-left"></i></button>
                <button type="button" data-dir="1" aria-label="Next testimonial"><i class="fa-solid fa-arrow-right"></i></button>
            </div>
        </div>
        <div class="ab-t-track" data-rv tabindex="0">
            @foreach ($testimonials as $item)
                <figure class="ab-t-card">
                    <i class="fa-solid fa-quote-left" aria-hidden="true"></i>
                    <blockquote>{!! $item->content !!}</blockquote>
                    <figcaption><img src="{{ asset($item->image_url) }}" alt="" loading="lazy">{{ $item->name }}</figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
<script>
(function () {
    var box = document.querySelector('.ab-testimonials'), track = box.querySelector('.ab-t-track');
    function move(dir) {
        var max = track.scrollWidth - track.clientWidth, step = track.firstElementChild.offsetWidth + 24;
        var to = track.scrollLeft + dir * step;
        if (dir > 0 && track.scrollLeft >= max - 5) to = 0;
        if (dir < 0 && track.scrollLeft <= 5) to = max;
        track.scrollTo({ left: to });
    }
    box.querySelectorAll('[data-dir]').forEach(function (b) { b.addEventListener('click', function () { move(+b.dataset.dir); }); });
    if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
        setInterval(function () { if (!box.matches(':hover, :focus-within')) move(1); }, 5000);
    }
})();
</script>
@endif
