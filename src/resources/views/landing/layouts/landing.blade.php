<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <meta charset="UTF-8">
    <title>
        @yield('title')
    </title>
</head>
<body>
    <header>
        @include('_partials.nav')
        @yield('header')
    </header>

    <main>
        @yield('content')
        <x-alert type="success" class="mb-4">
  <x-slot:actions>
    <a href="{{ route('home') }}" class="underline">Volver</a>
  </x-slot:actions>
</x-alert>
    </main>

    @include('_partials.footer')
    
</body>
</html>
