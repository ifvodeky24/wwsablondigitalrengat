@extends('frontend.layouts.app')

@section('title', 'WWSablonDigital | Jasa Sablon Kaos Profesional')
@section('description', 'Jasa sablon kaos custom berkualitas tinggi di Riau. Proses cepat, hasil rapi & harga terjangkau.')

@section('content')

{{-- ===================== --}}
{{-- HERO SECTION --}}
{{-- ===================== --}}
<section id="hero"
  style="
    position:relative;
    padding:120px 20px;
    color:white;
    text-align:center;
    overflow:hidden;
    font-family:Inter, system-ui, sans-serif;
  "
>

  {{-- BACKGROUND IMAGE --}}
  <div
    style="
      position:absolute;
      inset:0;
      background:url('{{ $settings['heroImage'] ?? '' }}') center/cover no-repeat;
      filter: blur(8px);
      transform: scale(1.1);
      z-index:0;
    ">
  </div>

  {{-- DARK OVERLAY --}}
  <div
    style="
      position:absolute;
      inset:0;
      background:rgba(0,0,0,.6);
      z-index:1;
    ">
  </div>

  {{-- CONTENT --}}
  <div
    style="
      position:relative;
      z-index:2;
      max-width:900px;
      margin:auto;
    ">

    {{-- ICON BRAND --}}
    <img
        src="{{ asset($settings['heroLogo'] ?? 'images/logo-ww-sablon.png') }}"
        alt="WW Sablon Digital – Jasa Sablon Kaos Custom"
        width="72"
        height="72"
        loading="eager"
    >


    {{-- H1 (SEO UTAMA) --}}
    <h1
      style="
        font-size:44px;
        font-weight:800;
        margin:0;
        letter-spacing:-.5px;
      ">
      {{ $settings['heroTitle'] ?? 'Jasa Sablon Kaos Digital Profesional' }}
    </h1>

    {{-- SUBTITLE --}}
    <p
      style="
        margin-top:20px;
        font-size:18px;
        line-height:1.7;
        color:#e5e7eb;
        max-width:720px;
        margin-left:auto;
        margin-right:auto;
      ">
      <i class="fa-solid fa-circle-check" style="color:#60a5fa;margin-right:6px" aria-hidden="true"></i>
      {{ $settings['heroSubtitle'] ?? 'Pesan kaos custom berkualitas premium, cepat & terpercaya di Riau' }}
    </p>

    {{-- CTA --}}
    <a href="https://wa.me/{{ $settings['whatsapp'] ?? '' }}?text={{ urlencode('Halo Admin WW Sablon, saya ingin memesan produk Anda') }}"
      aria-label="Pesan sablon kaos via WhatsApp"
      style="
            display:inline-flex;
            align-items:center;
            gap:10px;
            margin-top:34px;
            background:#234FBF;
            color:white;
            padding:15px 32px;
            border-radius:12px;
            font-weight:600;
            font-size:16px;
            text-decoration:none;
            box-shadow:0 10px 25px rgba(35,79,191,.45);
      ">
        <i class="fa-brands fa-whatsapp" style="font-size:18px" aria-hidden="true"></i>
        Pesan Sekarang
    </a>


  </div>
</section>

{{-- ===================== --}}
{{-- FEATURES --}}
{{-- ===================== --}}
@include('frontend.sections.features')

{{-- ===================== --}}
{{-- GALLERY --}}
{{-- ===================== --}}
@include('frontend.sections.gallery')

{{-- ===================== --}}
{{-- PRODUCTS --}}
{{-- ===================== --}}
@include('frontend.sections.products')

{{-- ===================== --}}
{{-- PRICING --}}
{{-- ===================== --}}
@include('frontend.sections.pricing')

{{-- ===================== --}}
{{-- TESTIMONIALS --}}
{{-- ===================== --}}
@include('frontend.sections.testimonials')

{{-- ===================== --}}
{{-- CTA / KONTAK --}}
{{-- ===================== --}}
<section id="kontak"
    style="
        padding:80px 20px;
        text-align:center;
        background:#0f172a;
        color:white;
    ">

    <h2 style="margin-bottom:16px; font-size:32px; font-weight:700;">
        <i class="fa-solid fa-headset" style="margin-right:8px;color:#60a5fa" aria-hidden="true"></i>
        {{ $settings['ctaTitle'] ?? 'Hubungi Kami Sekarang' }}
    </h2>

    <p style="opacity:.9; font-size:17px;">
        {{ $settings['ctaSubtitle'] ?? 'Respon cepat, konsultasi gratis & siap melayani pesanan Anda' }}
    </p>

    <a href="https://wa.me/{{ $settings['whatsapp'] ?? '' }}?text={{ urlencode('Halo Admin WW Sablon, saya ingin memesan produk Anda') }}"
      aria-label="Chat WhatsApp WWSablonDigital"
      style="
            display:inline-flex;
            align-items:center;
            gap:10px;
            margin-top:28px;
            background:#25D366;
            padding:15px 32px;
            border-radius:12px;
            color:white;
            font-weight:600;
            text-decoration:none;
      ">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
        Chat WhatsApp
    </a>

</section>

@endsection
