<!DOCTYPE html>
<html lang="id">  
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- TITLE --}}
    <title>
        @hasSection('title')
            @yield('title')
        @else
            {{ $settings['siteTitle'] ?? 'WWSablonDigital | Jasa Sablon Baju Profesional' }}
        @endif
    </title>

    {{-- META DESCRIPTION --}}
    <meta name="description" content="@hasSection('description')
        @yield('description')
    @else
        {{ $settings['siteDescription'] ?? 'Jasa sablon kaos custom berkualitas tinggi di Riau' }}
    @endif">

    {{-- KEYWORDS --}}
    <meta name="keywords" content="sablon kaos, sablon digital, kaos custom, jasa sablon">

    {{-- OPEN GRAPH --}}
    <meta property="og:title" content="@yield('title', $settings['siteTitle'] ?? 'WWSablonDigital')">
    <meta property="og:description" content="@yield('description', $settings['siteDescription'] ?? '')">
    <meta property="og:image" content="{{ $settings['ogImage'] ?? 'https://aplikasiharian.com/uploadswwsablon/logo/logo.png' }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:url" content="{{ url()->current() }}">

    {{-- FAVICON --}}
    <link rel="icon" href="{{ $settings['favicon'] ?? '/favicon.ico' }}">

    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.5.2/css/all.css">

    {{-- CSS --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body style="margin:0; font-family:system-ui, -apple-system, sans-serif; background:#ffffff">

    {{-- HEADER --}}
    @include('frontend.partials.header')

    {{-- MAIN CONTENT --}}
    <main>
        @yield('content')
    </main>

    {{-- FOOTER --}}
    @include('frontend.partials.footer')

    {{-- FLOATING BUTTONS --}}
    @include('frontend.partials.floating-buttons')

    {{-- EXTRA SCRIPTS --}}
    @stack('scripts')

</body>
</html>

<script>
setInterval(() => {
  const threshold = 160;
  if (
    window.outerWidth - window.innerWidth > threshold ||
    window.outerHeight - window.innerHeight > threshold
  ) {
    document.body.innerHTML = "<h1>Akses tidak diizinkan</h1>";
  }
}, 1000);

document.addEventListener('contextmenu', e => e.preventDefault());

document.addEventListener('keydown', e => {
  if (
    e.key === 'F12' ||
    (e.ctrlKey && e.shiftKey && ['I','C','J'].includes(e.key)) ||
    (e.ctrlKey && e.key === 'U')
  ) {
    e.preventDefault();
  }
});
</script>
