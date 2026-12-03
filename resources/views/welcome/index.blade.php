@php
    $brandName  = 'TIPTOP WINDOW';
    $phone      = general()->mobile ?? '';
    $email      = general()->email ?? '';
    $img        = fn ($f) => asset('welcome/images/tiptop/' . $f);

    // Hero slider, product types and videos come from Admin > Theme Setting.
    $slides     = \App\Models\HomeItem::section('hero')->active()->get();
    $categories = \App\Models\HomeItem::section('category')->active()->get();
    $videos     = \App\Models\HomeItem::section('video')->active()->get();
    $banners    = \App\Models\HomeItem::section('banner')->active()->take(2)->get();

    $address    = general()->address_one ?? '';
    $socials = array_filter([
        'Facebook'  => general()->facebook_link,
        'YouTube'   => general()->youtube_link,
        'Instagram' => general()->instagram_link,
        'X'         => general()->twitter_link,
        'LinkedIn'  => general()->linkedin_link,
        'Pinterest' => general()->pinterest_link,
    ]);
@endphp
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- SEO from Admin > General Setting > SEO Optimize (falls back to the site title) --}}
    @php
        $seoTitle = trim((string) general()->meta_title) ?: (general()->title ?: 'Tiptop Window');
        $seoDesc  = trim((string) general()->meta_description) ?: ($seoTitle . ' — হানিকম্ব, শাংগ্রি-লা, রোমান, রোলার, জেব্রা ও ভিনিসিয়ান ব্লাইন্ডস।');
        $seoImage = asset(general()->logo ? general()->logo() : general()->favicon());
    @endphp
    <title>{{ $seoTitle }}</title>
    <meta name="title" content="{{ $seoTitle }}">
    <meta name="description" content="{{ $seoDesc }}">
    @if(general()->meta_keyword)<meta name="keywords" content="{{ general()->meta_keyword }}">@endif

    @if(general()->meta_author)<meta name="author" content="{{ general()->meta_author }}">@endif

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ general()->title ?: $seoTitle }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDesc }}">
    <meta property="og:url" content="{{ route('index') }}">
    <meta property="og:image" content="{{ $seoImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDesc }}">
    <meta name="twitter:image" content="{{ $seoImage }}">
    <link rel="canonical" href="{{ route('index') }}">
    <link rel="icon" href="{{ asset(general()->favicon()) }}">
    <link rel="apple-touch-icon" href="{{ asset(general()->favicon()) }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Noto+Serif+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --accent: #e9a95b;
            --accent-dark: #d8913d;
            --text: #1d1d1d;
            --muted: #555;
            --cream: #faf6f0;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Noto Serif Bengali', Georgia, serif; color: var(--text); background: #fff; line-height: 1.6; }
        a { color: inherit; text-decoration: none; }
        img { display: block; max-width: 100%; }
        ul { list-style: none; }
        /* Bootstrap 5 .container: same breakpoints and widths as the rest of the site's framework */
        .container { width: 100%; margin-right: auto; margin-left: auto; padding-right: .75rem; padding-left: .75rem; }
        @media (min-width: 576px)  { .container { max-width: 540px; } }
        @media (min-width: 768px)  { .container { max-width: 720px; } }
        @media (min-width: 992px)  { .container { max-width: 960px; } }
        @media (min-width: 1200px) { .container { max-width: 1140px; } }
        @media (min-width: 1400px) { .container { max-width: 1320px; } }
        svg.icon { width: 1em; height: 1em; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

        /* ---------- Header ---------- */
        .site-header { position: absolute; top: 0; left: 0; right: 0; z-index: 50; color: #fff; transition: background .3s, color .3s, box-shadow .3s; }
        .site-header.scrolled { position: fixed; background: #fff; color: var(--text); box-shadow: 0 2px 16px rgba(0,0,0,.08); }
        .navbar { display: flex; justify-content: space-between; align-items: center; gap: 20px; padding: 26px 20px; transition: padding .3s; }
        .site-header.scrolled .navbar { padding: 14px 20px; }
        .logo { font-family: 'Archivo Black', sans-serif; font-size: 34px; letter-spacing: 4px; line-height: 1; white-space: nowrap; }
        .logo-img { display: inline-flex; background: #fff; border-radius: 10px; padding: 4px 8px; box-shadow: 0 2px 10px rgba(0,0,0,.12); }
        .logo-img img { display: block; height: 110px; width: auto; transition: height .3s; }
        .site-header.scrolled .logo-img { box-shadow: none; }
        .site-header.scrolled .logo-img img { height: 56px; }
        .header-right { display: flex; align-items: center; gap: 28px; }
        .header-contact { display: inline-flex; align-items: center; gap: 8px; font-size: 15px; white-space: nowrap; transition: color .2s; }
        .header-contact svg { color: var(--accent); }
        .header-contact:hover { color: var(--accent); }
        .btn-accent { display: inline-block; background: var(--accent); color: #fff; border-radius: 999px; padding: 9px 20px; font-size: 15px; white-space: nowrap; transition: background .2s; }
        .btn-accent:hover { background: var(--accent-dark); }

        /* ---------- Hero slider ---------- */
        /* Height follows the width at the slide images' 1920x800 shape, so the image fills it at every screen size: no black band */
        .hero { position: relative; aspect-ratio: 1920 / 800; overflow: hidden; background: #222; }
        .slide { position: absolute; inset: 0; opacity: 0; transition: opacity 1s ease; }
        .slide.active { opacity: 1; }
        .slide img { width: 100%; height: 100%; object-fit: cover; transform: scale(1.06); transition: transform 6s ease; }
        .slide.active img { transform: scale(1); }
        .slide::after { content: ''; position: absolute; inset: 0; background: linear-gradient(to bottom, rgba(0,0,0,.45) 0%, rgba(0,0,0,0) 30%, rgba(0,0,0,0) 75%, rgba(0,0,0,.35) 100%); }
        .slide-caption { position: absolute; left: 0; right: 0; bottom: 58px; text-align: center; color: #fff; font-size: 30px; z-index: 2; text-shadow: 0 2px 12px rgba(0,0,0,.4); opacity: 0; transform: translateY(20px); transition: .8s .4s; }
        .slide.active .slide-caption { opacity: 1; transform: none; }
        .hero-arrow { position: absolute; top: 47%; z-index: 5; width: 80px; height: 40px; border: 1.5px solid #fff; border-radius: 999px; background: rgba(0,0,0,.1); color: #fff; font-size: 20px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: background .2s, color .2s; }
        .hero-arrow:hover { background: #fff; color: var(--text); }
        .hero-arrow.prev { left: 70px; }
        .hero-arrow.next { right: 70px; }
        .hero-dots { position: absolute; left: 50%; bottom: 22px; transform: translateX(-50%); z-index: 5; display: flex; gap: 10px; align-items: center; }
        .hero-dots button { width: 10px; height: 10px; border-radius: 50%; border: 0; background: rgba(255,255,255,.6); cursor: pointer; padding: 0; transition: .2s; }
        .hero-dots button.active { width: 14px; height: 14px; background: transparent; border: 2px solid #fff; }

        /* ---------- Product types ---------- */
        .section { padding: 80px 0 110px; }
        .section-head { text-align: center; margin-bottom: 44px; }
        .section-head h2 { font-size: 38px; font-weight: 600; line-height: 1.3; margin-bottom: 10px; }
        .section-head p { color: var(--muted); font-size: 15px; }
        .cat-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 50px 30px; }
        .cat-card .thumb { overflow: hidden; aspect-ratio: 466 / 297; }
        .cat-card img { width: 100%; height: 100%; object-fit: cover; transition: transform .6s ease; }
        .cat-card:hover img { transform: scale(1.07); }
        .cat-card h3 { text-align: center; font-size: 19px; font-weight: 500; margin-top: 18px; transition: color .2s; }
        .cat-card:hover h3 { color: var(--accent); }

        /* ---------- Split section ---------- */
        .split { display: grid; grid-template-columns: 1fr 1fr; }
        .split.single { grid-template-columns: 1fr; }
        .split-item { position: relative; height: 650px; overflow: hidden; color: #fff; }
        .split-item img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; filter: grayscale(100%) brightness(.72); transition: transform .8s ease; }
        .split-item:hover img { transform: scale(1.04); }
        .split-content { position: absolute; z-index: 2; }
        .split-item.left .split-content { left: 172px; bottom: 75px; }
        .split-item.right .split-content { left: 75px; top: 70px; }
        .split-content h2 { font-size: 52px; font-weight: 600; line-height: 1.3; }

        /* ---------- CTA band ---------- */
        .cta { position: relative; height: 220px; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 18px; color: #fff; text-align: center; overflow: hidden; }
        .cta img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; filter: grayscale(100%) brightness(.55); z-index: -1; }
        .cta h2 { font-size: 26px; font-weight: 500; padding: 0 20px; }
        .cta .btn-accent { padding: 11px 26px; font-size: 15px; }

        /* ---------- Video section ---------- */
        .video-sec { background: var(--cream); padding: 80px 0 110px; }
        .video-eyebrow { display: inline-block; color: var(--accent); font-size: 14px; letter-spacing: 2px; margin-bottom: 8px; }
        .video-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; }
        .video-card { position: relative; display: block; width: 100%; padding: 8px; border: 0; border-radius: 18px; background: #fff; cursor: pointer; box-shadow: 0 14px 34px -18px rgba(0,0,0,.35); transition: transform .35s ease, box-shadow .35s ease; }
        .video-card:hover, .video-card:focus-visible { transform: translateY(-6px); box-shadow: 0 24px 44px -18px rgba(0,0,0,.45); outline: none; }
        .video-card .thumb { position: relative; display: block; overflow: hidden; border-radius: 12px; aspect-ratio: 16 / 10; background: #000; }
        .video-card img { display: block; width: 100%; height: 100%; object-fit: cover; transition: transform .7s ease; }
        .video-card:hover img { transform: scale(1.06); }
        .video-card .thumb::after { content: ''; position: absolute; inset: 0; background: linear-gradient(180deg, rgba(0,0,0,.05) 35%, rgba(0,0,0,.55)); transition: background .3s; }
        .video-card:hover .thumb::after { background: linear-gradient(180deg, rgba(0,0,0,.2) 0%, rgba(0,0,0,.6)); }
        .play-btn { position: absolute; top: 50%; left: 50%; z-index: 2; width: 74px; height: 74px; margin: -37px 0 0 -37px; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: rgba(255,255,255,.22); -webkit-backdrop-filter: blur(6px); backdrop-filter: blur(6px); border: 1.5px solid rgba(255,255,255,.7); transition: transform .3s ease, background .3s ease; }
        .play-btn::before { content: ''; position: absolute; inset: 8px; border-radius: 50%; background: var(--accent); animation: pulse 2s infinite; }
        .play-btn svg { position: relative; width: 24px; height: 24px; margin-left: 3px; fill: #fff; }
        .video-card:hover .play-btn { transform: scale(1.12); background: rgba(255,255,255,.35); }
        @keyframes pulse { 0% { box-shadow: 0 0 0 0 rgba(233,169,91,.6); } 70% { box-shadow: 0 0 0 20px rgba(233,169,91,0); } 100% { box-shadow: 0 0 0 0 rgba(233,169,91,0); } }

        .video-modal { position: fixed; inset: 0; z-index: 100; background: rgba(0,0,0,.85); display: none; align-items: center; justify-content: center; padding: 20px; }
        .video-modal.open { display: flex; }
        .video-modal-box { position: relative; width: 100%; max-width: 960px; aspect-ratio: 16 / 9; background: #000; border-radius: 12px; }
        #videoFrame { position: absolute; inset: 0; border-radius: 12px; overflow: hidden; }
        .video-modal-box iframe { width: 100%; height: 100%; border: 0; display: block; }
        .video-soon { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 10px; color: #fff; text-align: center; padding: 20px; }
        .video-soon strong { font-size: 22px; }
        .video-soon span { color: #bbb; font-size: 15px; }
        .video-close { position: absolute; top: -46px; right: 0; width: 38px; height: 38px; border-radius: 50%; border: 0; background: #fff; color: #111; font-size: 22px; line-height: 1; cursor: pointer; }

        /* ---------- Contact form ---------- */
        .contact-sec { background: var(--cream); padding: 80px 0 90px; scroll-margin-top: 90px; }
        .contact-wrap { display: block; }
        .contact-form { background: #fff; border-radius: 16px; padding: 44px 48px; box-shadow: 0 10px 40px -20px rgba(0,0,0,.25); }
        .contact-form h3 { font-size: 24px; font-weight: 600; margin-bottom: 6px; }
        .contact-form .sub { color: var(--muted); font-size: 14px; margin-bottom: 24px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
        .form-row.three { grid-template-columns: repeat(3, 1fr); }
        .contact-form .form-head { text-align: center; }
        .form-field { display: flex; flex-direction: column; gap: 6px; margin-bottom: 18px; }
        .form-field label { font-size: 14px; font-weight: 500; }
        .form-field label .req { color: #d23c3c; }
        .form-field input, .form-field textarea { font: inherit; font-size: 15px; color: var(--text); background: #fbfaf8; border: 1px solid #e3ded6; border-radius: 10px; padding: 12px 14px; outline: none; transition: border-color .2s, box-shadow .2s, background .2s; width: 100%; }
        .form-field textarea { min-height: 130px; resize: vertical; }
        .form-field input:focus, .form-field textarea:focus { border-color: var(--accent); background: #fff; box-shadow: 0 0 0 3px rgba(233,169,91,.2); }
        .form-field.has-error input, .form-field.has-error textarea { border-color: #d23c3c; }
        .field-error { color: #d23c3c; font-size: 13px; }
        .contact-form .btn-accent { border: 0; cursor: pointer; font: inherit; font-size: 16px; padding: 13px 34px; }
        .form-alert { border-radius: 10px; padding: 12px 16px; font-size: 14px; margin-bottom: 20px; }
        .form-alert.ok { background: #e9f7ee; color: #1c6b3a; border: 1px solid #bfe5cc; }
        .form-alert.err { background: #fdecec; color: #9b2323; border: 1px solid #f3c4c4; }

        /* ---------- Footer ---------- */
        .footer { background-color: var(--cream); background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='600' height='300' viewBox='0 0 600 300'%3E%3Cg fill='none' stroke='%23ece3d6' stroke-width='1'%3E%3Cpath d='M0 40 C150 0 250 90 400 50 S600 30 600 30'/%3E%3Cpath d='M0 80 C150 40 250 130 400 90 S600 70 600 70'/%3E%3Cpath d='M0 120 C150 80 250 170 400 130 S600 110 600 110'/%3E%3Cpath d='M0 160 C150 120 250 210 400 170 S600 150 600 150'/%3E%3Cpath d='M0 200 C150 160 250 250 400 210 S600 190 600 190'/%3E%3Cpath d='M0 240 C150 200 250 290 400 250 S600 230 600 230'/%3E%3C/g%3E%3C/svg%3E"); padding: 70px 0 60px; }
        .footer-grid { display: grid; grid-template-columns: 1.3fr 1fr 1fr; gap: 40px; align-items: start; }
        .footer-logo { font-family: 'Archivo Black', sans-serif; font-size: 34px; letter-spacing: 4px; color: #fff; -webkit-text-stroke: 1.2px #bdbdbd; text-shadow: 0 1px 3px rgba(0,0,0,.08); align-self: center; display: flex; flex-direction: column; align-items: center; gap: 14px; text-align: center; }
        .footer-logo-img { display: inline-flex; background: #fff; border-radius: 12px; padding: 6px 10px; box-shadow: 0 2px 12px rgba(0,0,0,.08); }
        .footer-logo-img img { display: block; height: 130px; width: auto; }
        .footer h4 { font-size: 21px; font-weight: 600; margin-bottom: 22px; }
        .footer-contact { list-style: none; display: flex; flex-direction: column; gap: 16px; }
        .footer-contact li { display: flex; align-items: flex-start; gap: 12px; font-size: 15px; }
        .footer-contact .ico { width: 38px; height: 38px; border-radius: 50%; background: #fff; color: var(--accent); display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 2px 8px rgba(0,0,0,.06); }
        .footer-contact small { display: block; color: var(--muted); font-size: 13px; }
        .footer-contact a:hover { color: var(--accent); }
        .footer-social p { color: var(--muted); font-size: 15px; margin-bottom: 18px; }
        .social-list { display: flex; flex-wrap: wrap; gap: 12px; }
        .social-list a { width: 44px; height: 44px; border-radius: 50%; background: #fff; color: var(--text); display: inline-flex; align-items: center; justify-content: center; box-shadow: 0 2px 8px rgba(0,0,0,.08); transition: background .2s, color .2s, transform .2s; }
        .social-list a:hover { background: var(--accent); color: #fff; transform: translateY(-2px); }
        .social-list svg { width: 18px; height: 18px; fill: currentColor; }
        .copyright { background: #f2f0ee; text-align: center; font-size: 14px; padding: 12px 20px; color: #333; }


        /* Scroll reveal */
        .reveal { opacity: 0; transform: translateY(30px); transition: opacity .8s ease, transform .8s ease; }
        .reveal.in { opacity: 1; transform: none; }
        .video-card.reveal.in { transition: opacity .8s ease, transform .35s ease, box-shadow .35s ease; }
        .video-card.reveal.in:hover, .video-card.reveal.in:focus-visible { transform: translateY(-6px); }

        /* ---------- Responsive ---------- */
        @media (max-width: 1200px) {
            .header-right { gap: 18px; }
            .split-item.left .split-content { left: 60px; }
            .split-item.right .split-content { left: 60px; }
        }
        @media (max-width: 991px) {
            .video-grid { grid-template-columns: repeat(2, 1fr); }
            .form-row.three { grid-template-columns: 1fr 1fr; }
            .hero-arrow.prev { left: 20px; } .hero-arrow.next { right: 20px; }
            .cat-grid { grid-template-columns: repeat(2, 1fr); }
            .split { grid-template-columns: 1fr; }
            .split-item { height: 480px; }
            .split-content h2 { font-size: 40px; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
            .footer-logo { grid-column: 1 / -1; }
            .logo { font-size: 28px; letter-spacing: 3px; }
        }
        @media (max-width: 1100px) {
            .header-contact span.txt { display: none; }
            .header-contact { font-size: 20px; }
            /* Phone stays readable as a tappable pill; email stays icon-only */
            .header-contact.is-phone { font-size: 14px; font-weight: 600; gap: 6px; padding: 6px 12px; border-radius: 999px; background: var(--accent); color: #fff; }
            .header-contact.is-phone svg { color: #fff; font-size: 15px; }
            .header-contact.is-phone span.txt { display: inline; }
            .header-contact.is-phone:hover { background: var(--accent-dark); color: #fff; }
            .header-right .btn-accent { padding: 7px 14px; font-size: 13px; }
        }
        @media (max-width: 600px) {
            /* Phones: header is its own white bar above the hero (not on top of the image) and sticks on scroll */
            .site-header, .site-header.scrolled { position: sticky; top: 0; background: #fff; color: var(--text); box-shadow: 0 2px 12px rgba(0,0,0,.08); }
            .navbar, .site-header.scrolled .navbar { padding: 10px 12px; }
            .logo-img, .site-header.scrolled .logo-img { box-shadow: none; padding: 0; }
            .header-right { gap: 12px; }
            .header-right .btn-accent { display: none; }
            .logo { font-size: 22px; letter-spacing: 2px; }
            .logo-img img, .site-header.scrolled .logo-img img { height: 52px; }
            .hero-arrow { width: 54px; height: 32px; top: 50%; }
            .slide-caption { font-size: 16px; padding: 0 20px; bottom: 34px; }
            .hero-dots { bottom: 12px; }
            .section { padding: 56px 0 70px; }
            .section-head h2 { font-size: 30px; }
            .cat-grid { grid-template-columns: repeat(2, 1fr); gap: 24px 12px; }
            .cat-card .thumb { aspect-ratio: 1 / 1; }
            .cat-card h3 { font-size: 14px; margin-top: 10px; line-height: 1.4; }
            .video-sec { padding: 60px 0 70px; }
            .video-grid { grid-template-columns: 1fr; gap: 22px; }
            .play-btn { width: 62px; height: 62px; margin: -31px 0 0 -31px; }
            .split-item { height: 380px; }
            .split-item.left .split-content, .split-item.right .split-content { left: 28px; }
            .split-content h2 { font-size: 32px; }
            .cta h2 { font-size: 20px; }
            .footer-grid { grid-template-columns: 1fr; }
            .contact-sec { padding: 56px 0 64px; }
            .contact-form { padding: 28px 20px; }
            .form-row, .form-row.three { grid-template-columns: 1fr; gap: 0; }
        }
    </style>
</head>
<body>

{{-- ============ Header ============ --}}
<header class="site-header" id="siteHeader">
    <div class="container navbar">
        @if(general()->logo)
        <a href="{{ route('index') }}" class="logo-img" aria-label="{{ $brandName }}"><img src="{{ asset(general()->logo()) }}" alt="{{ $brandName }}"></a>
        @else
        <a href="{{ route('index') }}" class="logo">{{ $brandName }}</a>
        @endif

        <div class="header-right">
            @if($phone)
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="header-contact is-phone" aria-label="Call {{ $phone }}">
                <svg class="icon" viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/></svg>
                <span class="txt">{{ $phone }}</span>
            </a>
            @endif
            @if($email)
            <a href="mailto:{{ $email }}" class="header-contact">
                <svg class="icon" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 6-10 7L2 6"/></svg>
                <span class="txt">{{ $email }}</span>
            </a>
            @endif
            <a href="#contact" class="btn-accent">আমাদের সাথে যোগাযোগ করুন</a>
        </div>
    </div>
</header>

{{-- ============ Hero slider ============ --}}
<section class="hero" id="hero">
    @foreach($slides as $i => $slide)
        <div class="slide {{ $i === 0 ? 'active' : '' }}">
            <img src="{{ $slide->imageUrl() }}" alt="{{ $slide->title }}" @if($i > 0) loading="lazy" @endif>
            @if($slide->title)<div class="slide-caption">{{ $slide->title }}</div>@endif
        </div>
    @endforeach

    @if($slides->count() > 1)
    <button class="hero-arrow prev" id="heroPrev" aria-label="Previous slide">
        <svg class="icon" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
    </button>
    <button class="hero-arrow next" id="heroNext" aria-label="Next slide">
        <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
    </button>
    <div class="hero-dots" id="heroDots">
        @foreach($slides as $i => $slide)
            <button class="{{ $i === 0 ? 'active' : '' }}" aria-label="Slide {{ $i + 1 }}"></button>
        @endforeach
    </div>
    @endif
</section>

{{-- ============ Product types ============ --}}
@if($categories->count())
<section class="section" id="products">
    <div class="container">
        <div class="section-head reveal">
            <h2>পণ্যের ধরন</h2>
            <p>আমরা সবসময় এমন পণ্য এবং সমাধান ডিজাইন করতে প্রতিশ্রুতিবদ্ধ যা মানুষের জীবনযাত্রার মান উন্নত করে।</p>
        </div>
        <div class="cat-grid">
            @foreach($categories as $cat)
                <a href="#contact-form" class="cat-card reveal">
                    <div class="thumb"><img src="{{ $cat->imageUrl() }}" alt="{{ $cat->title ?: 'Window blinds' }}" loading="lazy"></div>
                    @if($cat->title)<h3>{{ $cat->title }}</h3>@endif
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============ Video section ============ --}}
@if($videos->count())
<section class="video-sec" id="videos">
    <div class="container">
        <div class="section-head reveal">
            <span class="video-eyebrow">ভিডিও গ্যালারি</span>
            <h2>দেখুন আমাদের কাজ</h2>
            <p>ইনস্টলেশন, ব্যবহার ও যত্নের টিপস — ছোট ভিডিওতে সবকিছু।</p>
        </div>
        <div class="video-grid">
            @foreach($videos as $v)
            <button type="button" class="video-card reveal" data-youtube="{{ $v->youtube }}" aria-label="ভিডিও চালান{{ $v->title ? ': '.$v->title : '' }}">
                <span class="thumb">
                    <img src="{{ $v->imageUrl() }}" alt="" loading="lazy">
                    <span class="play-btn"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg></span>
                </span>
            </button>
            @endforeach
        </div>
    </div>
</section>

<div class="video-modal" id="videoModal" aria-hidden="true">
    <div class="video-modal-box">
        <button type="button" class="video-close" id="videoClose" aria-label="বন্ধ করুন">&times;</button>
        <div id="videoFrame"></div>
    </div>
</div>
@endif

{{-- ============ Brand service / World exhibition ============ --}}
@if($banners->count())
<section class="split {{ $banners->count() === 1 ? 'single' : '' }}">
    @foreach($banners as $i => $banner)
    <div class="split-item {{ $i === 0 ? 'left' : 'right' }}">
        <img src="{{ $banner->imageUrl() }}" alt="{{ $banner->title }}" loading="lazy">
        @if($banner->title)
        <div class="split-content reveal">
            <h2>{{ $banner->title }}</h2>
        </div>
        @endif
    </div>
    @endforeach
</section>
@endif

{{-- ============ CTA band ============ --}}
<section class="cta" id="contact">
    <img src="{{ $img('cta-bg.jpg') }}" alt="" loading="lazy">
    <h2 class="reveal">মানসম্মত ব্লাইন্ডস ও পর্দার বিশ্বস্ত ঠিকানা — TipTop Window</h2>
    <a href="#contact-form" class="btn-accent reveal">আমাদের সাথে যোগাযোগ করুন</a>
</section>

{{-- ============ Contact form ============ --}}
<section class="contact-sec" id="contact-form">
    <div class="container">
        <div class="contact-wrap">
            <form class="contact-form reveal" method="POST" action="{{ route('contactMail') }}">
                @csrf
                <div class="form-head">
                <h3>আমাদের মেসেজ পাঠান</h3>
                <p class="sub">ফর্মটি পূরণ করুন, আমাদের টিম দ্রুত আপনার সাথে যোগাযোগ করবে। তারকা (<span style="color:#d23c3c">*</span>) চিহ্নিত ঘরগুলো পূরণ করা আবশ্যক।</p>
                </div>

                @if(session('success'))
                <div class="form-alert ok">ধন্যবাদ! আপনার মেসেজ পাঠানো হয়েছে। আমরা শীঘ্রই আপনার সাথে যোগাযোগ করব।</div>
                @endif
                @if($errors->any())
                <div class="form-alert err">অনুগ্রহ করে নিচের ঘরগুলো ঠিকভাবে পূরণ করুন।</div>
                @endif

                <div class="form-row three">
                    <div class="form-field {{ $errors->has('name') ? 'has-error' : '' }}">
                        <label for="cf-name">আপনার নাম <span class="req">*</span></label>
                        <input id="cf-name" type="text" name="name" value="{{ old('name') }}" maxlength="100" required placeholder="পূর্ণ নাম লিখুন">
                        @error('name')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-field {{ $errors->has('phone') ? 'has-error' : '' }}">
                        <label for="cf-phone">মোবাইল নম্বর</label>
                        <input id="cf-phone" type="tel" name="phone" value="{{ old('phone') }}" maxlength="11" pattern="[0-9]{11}" inputmode="numeric" placeholder="01XXXXXXXXX">
                        @error('phone')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-field {{ $errors->has('email') ? 'has-error' : '' }}">
                        <label for="cf-email">ইমেইল <span class="req">*</span></label>
                        <input id="cf-email" type="email" name="email" value="{{ old('email') }}" maxlength="100" required placeholder="you@example.com">
                        @error('email')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="form-field {{ $errors->has('subject') ? 'has-error' : '' }}">
                    <label for="cf-subject">বিষয় <span class="req">*</span></label>
                    <input id="cf-subject" type="text" name="subject" value="{{ old('subject') }}" maxlength="100" required placeholder="যেমন: রোলার ব্লাইন্ডসের দাম">
                    @error('subject')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-field {{ $errors->has('message') ? 'has-error' : '' }}">
                    <label for="cf-message">মেসেজ</label>
                    <textarea id="cf-message" name="message" maxlength="500" placeholder="জানালার মাপ, পছন্দের ব্লাইন্ডস বা আপনার প্রশ্ন লিখুন...">{{ old('message') }}</textarea>
                    @error('message')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <button type="submit" class="btn-accent">মেসেজ পাঠান</button>
            </form>
        </div>
    </div>
</section>

{{-- ============ Footer ============ --}}
<footer class="footer">
    <div class="container footer-grid">
        <div class="footer-logo">
            @if(general()->logo)
            <a href="{{ route('index') }}" class="footer-logo-img" aria-label="{{ $brandName }}"><img src="{{ asset(general()->logo()) }}" alt="{{ $brandName }}" loading="lazy"></a>
            @endif
            <span>{{ $brandName }}</span>
        </div>
        <div>
            <h4>যোগাযোগ</h4>
            <ul class="footer-contact">
                @if($phone)
                <li>
                    <span class="ico"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1L6.6 10.8z"/></svg></span>
                    <div><small>ফোন</small><a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">{{ $phone }}</a></div>
                </li>
                @endif
                @if($email)
                <li>
                    <span class="ico"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4.2-8 5-8-5V6l8 5 8-5v2.2z"/></svg></span>
                    <div><small>ইমেইল</small><a href="mailto:{{ $email }}">{{ $email }}</a></div>
                </li>
                @endif
                @if($address)
                <li>
                    <span class="ico"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/></svg></span>
                    <div><small>ঠিকানা</small>{{ $address }}</div>
                </li>
                @endif
            </ul>
        </div>
        <div class="footer-social">
            <h4>আমাদের ফলো করুন</h4>
            <p>নতুন ডিজাইন ও অফারের খবর পেতে সোশ্যাল মিডিয়ায় আমাদের সাথে থাকুন।</p>
            @php
                $socialIcons = [
                    'Facebook'  => '<path d="M14 8.5V6.8c0-.8.5-1 1-1h2.4V2.1L14.1 2C10.5 2 9.8 4.6 9.8 6.3v2.2H7.4v3.8h2.4V22h4.2v-9.7h3l.4-3.8H14z"/>',
                    'YouTube'   => '<path d="M23 7.2a3 3 0 0 0-2.1-2.1C19 4.6 12 4.6 12 4.6s-7 0-8.9.5A3 3 0 0 0 1 7.2 31 31 0 0 0 .5 12a31 31 0 0 0 .5 4.8 3 3 0 0 0 2.1 2.1c1.9.5 8.9.5 8.9.5s7 0 8.9-.5a3 3 0 0 0 2.1-2.1 31 31 0 0 0 .5-4.8 31 31 0 0 0-.5-4.8zM9.7 15V9l5.8 3-5.8 3z"/>',
                    'Instagram' => '<path d="M12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10zm0 8.2a3.2 3.2 0 1 1 0-6.4 3.2 3.2 0 0 1 0 6.4zM17.3 5.5a1.2 1.2 0 1 0 0 2.4 1.2 1.2 0 0 0 0-2.4z"/><path d="M16.5 2h-9A5.5 5.5 0 0 0 2 7.5v9A5.5 5.5 0 0 0 7.5 22h9a5.5 5.5 0 0 0 5.5-5.5v-9A5.5 5.5 0 0 0 16.5 2zm3.7 14.5a3.7 3.7 0 0 1-3.7 3.7h-9a3.7 3.7 0 0 1-3.7-3.7v-9a3.7 3.7 0 0 1 3.7-3.7h9a3.7 3.7 0 0 1 3.7 3.7v9z"/>',
                    'X'         => '<path d="M17.8 2.5h3.3l-7.2 8.2 8.5 11.2h-6.6l-5.2-6.8-5.9 6.8H1.4l7.7-8.8L1 2.5h6.8l4.7 6.2 5.3-6.2zm-1.2 17.5h1.8L7.5 4.3H5.5L16.6 20z"/>',
                    'LinkedIn'  => '<path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9.5h4V21H3V9.5zm6.5 0h3.8v1.6h.1c.5-1 1.8-2 3.8-2 4 0 4.8 2.6 4.8 6V21h-4v-5.2c0-1.2 0-2.8-1.7-2.8s-2 1.3-2 2.7V21h-4V9.5z"/>',
                    'Pinterest' => '<path d="M12 2a10 10 0 0 0-3.6 19.3c-.1-.8-.2-2 0-2.9l1.2-5s-.3-.6-.3-1.5c0-1.4.8-2.5 1.8-2.5.9 0 1.3.7 1.3 1.4 0 .9-.6 2.2-.9 3.4-.2 1 .5 1.9 1.6 1.9 1.9 0 3.3-2 3.3-4.9 0-2.5-1.8-4.3-4.4-4.3-3 0-4.8 2.3-4.8 4.6 0 .9.3 1.9.8 2.4.1.1.1.2.1.3l-.3 1.2c0 .2-.2.3-.4.2-1.3-.6-2.2-2.6-2.2-4.2 0-3.4 2.5-6.6 7.2-6.6 3.8 0 6.7 2.7 6.7 6.3 0 3.8-2.4 6.8-5.7 6.8-1.1 0-2.2-.6-2.5-1.3l-.7 2.6c-.2 1-.9 2.2-1.4 2.9A10 10 0 1 0 12 2z"/>',
                ];
            @endphp
            <div class="social-list">
                @foreach($socials as $label => $link)
                    <a href="{{ $link }}" target="_blank" rel="noopener" aria-label="{{ $label }}" title="{{ $label }}"><svg viewBox="0 0 24 24" aria-hidden="true">{!! $socialIcons[$label] !!}</svg></a>
                @endforeach
            </div>
        </div>
    </div>
</footer>
<div class="copyright">কপিরাইট © {{ date('Y') }} TipTop Window. সর্বস্বত্ব সংরক্ষিত।</div>

@include(general()->theme.'.layouts.floatActions')

<script>
(function () {
    @if(session('success') || $errors->any())
    // Back from the contact form: jump to it so the result is visible
    var cf = document.getElementById('contact-form');
    if (cf) { window.addEventListener('load', function () { cf.scrollIntoView(); }); }
    @endif
    // Video section: pick a video from the list, play it in a popup
    var vModal = document.getElementById('videoModal');
    if (vModal) {
        var vFrame = document.getElementById('videoFrame');
        function openVideo(id) {
            vFrame.innerHTML = id
                ? '<iframe src="https://www.youtube.com/embed/' + encodeURIComponent(id) + '?autoplay=1&rel=0" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>'
                : '<div class="video-soon"><strong>ভিডিও শীঘ্রই আসছে</strong><span>এই ভিডিওটি খুব শীঘ্রই যোগ করা হবে।</span></div>';
            vModal.classList.add('open'); vModal.setAttribute('aria-hidden', 'false');
        }
        function closeVideo() { vModal.classList.remove('open'); vModal.setAttribute('aria-hidden', 'true'); vFrame.innerHTML = ''; }
        document.querySelectorAll('.video-card').forEach(function (card) {
            card.addEventListener('click', function () { openVideo(card.getAttribute('data-youtube')); });
        });
        document.getElementById('videoClose').addEventListener('click', closeVideo);
        vModal.addEventListener('click', function (e) { if (e.target === vModal) closeVideo(); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && vModal.classList.contains('open')) closeVideo(); });
    }

    // Sticky header (back-to-top lives in the floatActions partial)
    var header = document.getElementById('siteHeader');
    function onScroll() {
        header.classList.toggle('scrolled', window.scrollY > 160);
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    // Hero slider
    var slides = document.querySelectorAll('#hero .slide');
    var dots = document.querySelectorAll('#heroDots button');
    var current = 0, timer;
    if (slides.length > 1) {
    function go(n) {
        slides[current].classList.remove('active');
        dots[current].classList.remove('active');
        current = (n + slides.length) % slides.length;
        slides[current].classList.add('active');
        dots[current].classList.add('active');
        restart();
    }
    function restart() { clearInterval(timer); timer = setInterval(function () { go(current + 1); }, 5000); }
    document.getElementById('heroPrev').addEventListener('click', function () { go(current - 1); });
    document.getElementById('heroNext').addEventListener('click', function () { go(current + 1); });
    dots.forEach(function (d, i) { d.addEventListener('click', function () { go(i); }); });
    restart();
    }

    // Scroll reveal
    var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
    }, { threshold: 0.15 });
    document.querySelectorAll('.reveal').forEach(function (el) { io.observe(el); });
})();
</script>
</body>
</html>
