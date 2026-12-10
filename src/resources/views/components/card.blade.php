@props(['title', 'imagen', 'precio', 'dias', 'link'])

<div class="card">
    <h2>{{ $title }}</h2>
    <img src="{{ asset('assets/images/' . $imagen) }}" alt="{{ $title }}">
    <p><strong>Precio:</strong> {{ $precio }} €</p>
    <p><strong>Duración:</strong> {{ $dias }} días</p>
    <p>{{ $slot }}</p>
    <a href="{{ $link }}" target="_blank" rel="noopener">Más información</a>
</div>
