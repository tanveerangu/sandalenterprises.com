<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Semi+Condensed:wght@500;600;700&display=swap">
<style>
.ab{--ink:#101821;--steel:#1b2734;--sheet:#f0f3f5;--line:#d3dae0;--accent:var(--secondary-color);--ease:cubic-bezier(.2,.7,.2,1);color:var(--ink);overflow:hidden}
.ab h1,.ab h2,.ab h3,.ab dd,.ab .ab-btn,.testimonial__section .section__heading--maintitle{font-family:'Barlow Semi Condensed','Arial Narrow',sans-serif}
.ab h1,.ab h2,.ab h3,.ab dd{color:var(--ink);line-height:1.08;margin:0}
.ab p{font-size:16px;line-height:1.75;margin:0 0 16px}
.ab img{display:block;width:100%}
.ab-section{padding:110px 0}
.ab-soft{background:var(--sheet)}
.ab-dark{background:var(--ink);background-image:linear-gradient(rgba(255,255,255,.045) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.045) 1px,transparent 1px);background-size:48px 48px}
.ab .ab-dark h2,.ab .ab-dark h3,.ab .ab-dark p{color:#fff}
.ab-head{margin-bottom:48px;max-width:720px}
.ab h2{font-size:clamp(32px,4.2vw,54px);font-weight:700}
/* laser cut line: the one recurring motif */
.ab-cut{display:block;position:relative;width:120px;height:3px;margin:20px 0;background:var(--accent);transform-origin:left;transition:transform 1s var(--ease) .2s}
.ab-cut::after{content:'';position:absolute;right:-4px;top:-3px;width:9px;height:9px;border-radius:50%;background:#fff;box-shadow:0 0 6px 2px #ffb000,0 0 18px 6px rgba(255,60,0,.65)}
.ab-btn{display:inline-block;padding:15px 32px;font-size:18px;font-weight:600;border:2px solid var(--accent);background:var(--accent);color:#fff;transition:background .3s,color .3s,transform .3s}
.ab-btn:hover{background:transparent;color:var(--accent);transform:translateY(-3px)}
.ab-btn.ghost{background:transparent;border-color:rgba(255,255,255,.7);color:#fff}
.ab-btn.ghost:hover{background:#fff;color:var(--ink)}
.ab a:focus-visible{outline:3px solid #ffb000;outline-offset:3px}

.ab-hero{position:relative;min-height:min(86vh,760px);display:flex;align-items:center;background:var(--ink);overflow:hidden}
.ab-hero.short{min-height:560px}
.ab-slides,.ab-slides img{position:absolute;inset:0;height:100%;object-fit:cover}
.ab-slides img{opacity:0;animation:ab-slide 18s infinite}
.ab-slides img:first-child{animation-delay:-1.5s}
.ab-slides img:nth-child(2){animation-delay:4.5s}
.ab-slides img:nth-child(3){animation-delay:10.5s}
.ab-slides img:only-child{opacity:1;animation:ab-zoom 14s var(--ease) both}
.ab-hero::after{content:'';position:absolute;inset:0;background:linear-gradient(90deg,rgba(10,16,23,.94) 25%,rgba(10,16,23,.45))}
.ab-hero .container{position:relative;z-index:1;padding-top:80px;padding-bottom:150px}
.ab-hero h1{color:#fff;font-size:clamp(42px,6.6vw,88px);font-weight:700;max-width:13em}
.ab-hero h1 span{display:block;animation:ab-rise 1s var(--ease) both}
.ab-hero h1 span+span{animation-delay:.18s}
.ab-hero p{color:#dbe2e8;font-size:19px;max-width:52ch;margin-bottom:32px;animation:ab-rise 1s var(--ease) .4s both}
.ab-hero .ab-cut{animation:ab-draw 1.4s var(--ease) .5s both;width:220px;margin:28px 0}
.ab-actions{display:flex;flex-wrap:wrap;gap:14px;animation:ab-rise 1s var(--ease) .55s both}

.ab-block{position:relative;z-index:2;margin:-72px 0 0;display:grid;grid-template-columns:1fr 1fr 1.3fr 1.8fr;background:#fff;box-shadow:0 24px 60px rgba(16,24,33,.16);border-top:4px solid var(--accent)}
.ab-block div{padding:26px 28px;border-left:1px solid var(--line)}
.ab-block div:first-child{border:0}
.ab-block dt{font-size:14px;font-weight:400;color:#5a6976;margin-bottom:6px}
.ab-block dd{font-size:28px;font-weight:700}

.ab-story{display:grid;grid-template-columns:1fr 1fr;gap:72px;align-items:center}
.ab-stack{position:relative;padding:0 0 60px}
.ab-stack>img:first-child{width:86%;aspect-ratio:4/5;object-fit:cover}
.ab-stack>img+img{position:absolute;right:0;bottom:0;width:58%;aspect-ratio:4/3;object-fit:cover;border:8px solid #fff;box-shadow:0 20px 40px rgba(16,24,33,.2)}
.ab-lead{border-left:4px solid var(--accent);padding-left:18px;margin-top:28px}
.ab-lead h3{font-size:26px}

.ab-numbers{display:grid;grid-template-columns:repeat(3,1fr);background:var(--accent);margin:0;padding:12px 0}
.ab .ab-numbers div{display:flex;flex-direction:column-reverse;justify-content:flex-end;align-items:center;text-align:center;padding:36px 10px}
.ab .ab-numbers dt,.ab .ab-numbers dd{color:#fff}
.ab-numbers dt{font-size:16px;font-weight:400}
.ab .ab-numbers dd{font-size:clamp(40px,6vw,72px);font-weight:700}

.ab-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:22px}
.ab-tile{position:relative;overflow:hidden;background:var(--steel);aspect-ratio:3/4}
.ab .ab-tile img{height:100%;object-fit:cover;transition:transform .8s var(--ease)}
.ab-tile::after{content:'';position:absolute;inset:40% 0 0;background:linear-gradient(transparent,rgba(10,16,23,.95))}
.ab .ab-tile h3{position:absolute;z-index:1;left:22px;right:18px;bottom:22px;color:#fff;font-size:28px}
.ab-tile h3::after{content:'';display:block;width:40px;height:3px;background:var(--accent);margin-top:12px;transition:width .5s var(--ease)}
.ab-tile:hover img{transform:scale(1.08)}
.ab-tile:hover h3::after{width:100%}

.ab-card{display:flex;flex-direction:column;background:#fff;border:1px solid var(--line);color:var(--ink);transition:transform .4s var(--ease),box-shadow .4s,border-color .4s}
.ab-card:hover{transform:translateY(-8px);box-shadow:0 22px 40px rgba(16,24,33,.14);border-color:var(--accent)}
.ab .ab-card img{aspect-ratio:1;object-fit:contain}
.ab .ab-card h3{font-size:21px;padding:14px 16px;border-top:1px solid var(--line)}

.ab-marquee{overflow:hidden}
.ab-track{display:flex;width:max-content;animation:ab-scroll 40s linear infinite}
.ab-marquee:hover .ab-track,.ab-marquee:focus-within .ab-track{animation-play-state:paused}
.ab-track .ab-card{width:270px;margin:10px 11px}

.ab-two{display:grid;grid-template-columns:1fr 1fr;gap:28px}
.ab-panel{padding:44px;background:rgba(255,255,255,.05);border-top:3px solid var(--accent);height:100%}
.ab .ab-panel h3{font-size:36px;margin-bottom:18px}

.ab-certs{display:grid;grid-template-columns:repeat(2,minmax(0,380px));justify-content:center;gap:40px}
.ab-certs a{display:block;background:#fff;padding:12px;box-shadow:0 14px 34px rgba(16,24,33,.14);transition:transform .45s var(--ease),box-shadow .45s;color:var(--ink);text-align:center}
.ab-certs a:hover{transform:translateY(-10px);box-shadow:0 30px 55px rgba(16,24,33,.24)}
.ab .ab-certs h3{font-size:24px;padding:16px 0 4px}
.ab-certs span{display:block;font-size:14px;color:#5a6976;padding-bottom:6px}

.ab-cta .container{display:flex;justify-content:space-between;align-items:center;gap:30px;flex-wrap:wrap}
.ab-cta h2{max-width:14em}

/* scroll reveal: only hides content when the script is running */
.ab-on [data-rv]{opacity:0;transform:translateY(40px);transition:opacity .9s var(--ease),transform .9s var(--ease);transition-delay:var(--d,0s)}
.ab-on [data-rv].in{opacity:1;transform:none}
.ab-on [data-rv]:not(.in) .ab-cut{transform:scaleX(0)}
.ab-on .ab-card[data-rv].in:hover,.ab-on .ab-certs [data-rv].in a:hover{transition-delay:0s}
.ab-on .ab-card[data-rv].in:hover{transform:translateY(-8px)}

@keyframes ab-slide{0%{opacity:0;transform:scale(1)}8%,33%{opacity:1}41%,100%{opacity:0;transform:scale(1.14)}}
@keyframes ab-zoom{from{transform:scale(1.15)}to{transform:scale(1)}}
@keyframes ab-rise{from{opacity:0;transform:translateY(36px)}to{opacity:1;transform:none}}
@keyframes ab-draw{from{transform:scaleX(0)}to{transform:scaleX(1)}}
@keyframes ab-scroll{to{transform:translateX(-50%)}}

@media(max-width:991px){
.ab-grid{grid-template-columns:repeat(2,1fr);gap:14px}
.ab-block{grid-template-columns:1fr 1fr}
.ab-block div:nth-child(3){border-left:0}
.ab-block div:nth-child(n+3){border-top:1px solid var(--line)}
.ab-story,.ab-two{grid-template-columns:1fr;gap:40px}
}
@media(max-width:575px){
.ab-section{padding:68px 0}
.ab-hero{min-height:620px}
.ab-block div{padding:16px}
.ab-block dd{font-size:21px}
.ab-certs{grid-template-columns:1fr}
.ab-panel{padding:28px}
.ab-numbers dt{font-size:13px}
.ab .ab-tile h3{font-size:20px;left:14px}
.ab-track .ab-card{width:200px}
}
@media(prefers-reduced-motion:reduce){
.ab *,.ab *::after{animation:none!important;transition:none!important}
.ab-slides img:first-child{opacity:1}
.ab-marquee{overflow-x:auto}
}
</style>
