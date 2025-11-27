<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'NewsEconomics') | Portfólio Souki</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@glidejs/glide/dist/css/glide.core.min.css">

  <link rel="stylesheet" href="{{ asset('css/economia/app.css') }}">
  <link rel="stylesheet" href="{{ asset('css/economia/theme.css') }}">

  @stack('head')
</head>

<body>

  {{-- 🔝 Cabeçalho Global --}}
  @include('layouts.api_economics_layouts.header')

  {{-- 📰 Carrossel abaixo do header --}}
  @include('layouts.api_economics_layouts.carrosel')

  {{-- 🧱 Conteúdo Principal --}}
  <main>
    <div class="pt-5 mt-4 container">
      @yield('content')
    </div>
  </main>

  {{-- 🦶 Rodapé Global --}}
  @include('layouts.api_economics_layouts.footer')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@glidejs/glide"></script>
  <script src="{{ asset('js/economia/carrosel.js') }}"></script>
  <script src="{{ asset('js/app.js') }}"></script>

</body>
</html>
