    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Semi+Condensed:wght@600;700&display=swap">
    <style>
        .ab { --ink: #18222d; --sheet: #eef1f3; --line: #c5ced6; --accent: var(--secondary-color); color: var(--ink); }
        .ab h1, .ab-h2, .ab h3, .ab dd { font-family: 'Barlow Semi Condensed', 'Arial Narrow', sans-serif; color: var(--ink); line-height: 1.1; }
        .ab p { font-size: 16px; line-height: 1.7; margin-bottom: 16px; max-width: 68ch; }
        .ab-h2 { font-size: clamp(30px, 3.6vw, 44px); margin-bottom: 20px; }
        .ab img { display: block; width: 100%; }
        .ab-section { padding: 80px 0; }
        .ab .section__heading--maintitle { font-family: 'Barlow Semi Condensed', 'Arial Narrow', sans-serif; font-size: clamp(30px, 3.6vw, 44px); text-transform: none; }

        .ab-hero { position: relative; min-height: 520px; display: flex; align-items: flex-end; background: var(--ink); }
        .ab-hero > img { position: absolute; inset: 0; height: 100%; object-fit: cover; }
        .ab-hero::after { content: ''; position: absolute; inset: 0; background: linear-gradient(90deg, rgba(24,34,45,.92) 20%, rgba(24,34,45,.35)); }
        .ab-hero .container { position: relative; z-index: 1; padding-top: 70px; padding-bottom: 130px; }
        .ab-hero h1 { color: #fff; font-size: clamp(38px, 6vw, 72px); max-width: 14em; margin-bottom: 20px; }
        .ab-hero p { color: #e3e8ec; font-size: 18px; max-width: 52ch; margin: 0; }

        /* Title block, as on an engineering drawing */
        .ab-block { position: relative; z-index: 2; margin: -64px 0 0; display: grid; grid-template-columns: 1fr 1fr 1.4fr 2fr; background: #fff; border: 2px solid var(--ink); }
        .ab-block div { padding: 18px 20px; border-left: 1px solid var(--ink); }
        .ab-block div:first-child { border-left: 0; }
        .ab-block dt { font-size: 14px; font-weight: 400; color: #55636f; margin-bottom: 4px; }
        .ab-block dd { font-size: 24px; font-weight: 700; margin: 0; }

        .ab-story { display: grid; grid-template-columns: 1fr 1fr; gap: 56px; align-items: center; }
        .ab-story img { aspect-ratio: 4 / 3; object-fit: cover; }
        .ab-lead { border-left: 4px solid var(--accent); padding-left: 16px; margin-top: 28px; }
        .ab-lead h3 { font-size: 24px; margin-bottom: 2px; }

        .ab-floor { background: var(--sheet); }
        .ab-photos { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 32px; }
        .ab-photos figure { margin: 0; }
        .ab-photos img { aspect-ratio: 4 / 3; object-fit: cover; }
        .ab-photos figcaption { font-size: 15px; padding-top: 10px; border-top: 2px solid var(--ink); margin-top: 10px; }

        .ab-numbers { display: grid; grid-template-columns: repeat(3, 1fr); border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); margin: 56px 0 0; }
        .ab-numbers div { display: flex; flex-direction: column-reverse; justify-content: flex-end; padding: 24px 0; }
        .ab-numbers dt { font-size: 15px; font-weight: 400; }
        .ab-numbers dd { font-size: 48px; font-weight: 700; margin: 0; }

        .ab-purpose { background: var(--ink); }
        .ab-purpose .container { display: grid; grid-template-columns: 1fr 1fr; gap: 56px; }
        .ab-purpose .ab-h2, .ab-purpose p { color: #fff; }
        .ab-purpose p { margin: 0; }

        .ab-contact { border-top: 1px solid var(--line); }
        .ab-contact .container { display: flex; justify-content: space-between; align-items: center; gap: 24px; flex-wrap: wrap; }
        .ab-contact .ab-h2 { margin: 0; }

        .ab-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-top: 32px; }
        .ab-card { display: flex; flex-direction: column; background: #fff; border: 1px solid var(--line); color: var(--ink); }
        .ab a.ab-card:hover { border-color: var(--ink); }
        .ab .ab-card img { aspect-ratio: 1; object-fit: contain; }
        .ab .ab-card h3 { font-size: 20px; margin: 0; padding: 12px 14px; border-top: 1px solid var(--line); }
        .ab-more { margin-top: 32px; text-align: center; }
        .ab .ab-more, .ab .ab-story .primary__btn { max-width: none; }

        @media (max-width: 991px) {
            .ab-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
            .ab-block { grid-template-columns: 1fr 1fr; }
            .ab-block div:nth-child(3) { border-left: 0; }
            .ab-block div:nth-child(n+3) { border-top: 1px solid var(--ink); }
            .ab-story, .ab-purpose .container { grid-template-columns: 1fr; gap: 32px; }
        }
        @media (max-width: 575px) {
            .ab-section { padding: 56px 0; }
            .ab-photos { grid-template-columns: 1fr; }
            .ab-block dd { font-size: 20px; }
            .ab-block div { padding: 14px; }
            .ab-numbers dd { font-size: 34px; }
        }
    </style>
