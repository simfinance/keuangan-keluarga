<!DOCTYPE html>
<html lang="id"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#0b1320">
<title>@yield('title', 'Terjadi Kesalahan') - Keuangan Keluarga</title>
<link rel="icon" type="image/png" href="{{ asset('icons/favicon-32.png') }}">
<link rel="stylesheet" href="{{ asset('css/errors.css') }}">
</head><body><main class="error-page">
<div class="glow glow-a"></div><div class="glow glow-b"></div>
<section class="error-card">
<a class="brand" href="{{ url('/') }}"><span class="brand-icon">₿</span><span>Keuangan <b>Keluarga</b></span></a>
<div class="illustration"><div class="orbit orbit-a"></div><div class="orbit orbit-b"></div><span class="symbol">@yield('symbol', '!')</span></div>
<p class="code">@yield('code', 'ERROR')</p><h1>@yield('heading', 'Terjadi kesalahan')</h1>
<p class="message">@yield('message', 'Maaf, halaman yang Anda buka belum dapat ditampilkan.')</p>
<div class="actions"><a class="btn primary" href="{{ url('/') }}">Kembali ke beranda</a><button class="btn secondary" type="button" onclick="window.history.length > 1 ? window.history.back() : window.location.href='{{ url('/') }}'">Kembali</button></div>
<p class="footnote">Data keuangan Anda tetap menjadi prioritas kami.</p>
</section><footer>© {{ date('Y') }} Keuangan Keluarga</footer></main></body></html>