@foreach ($usuarios as $usuario)
    @switch(true)
        @case($usuario->age < 18)
            <p>{{ $usuario->name }} es menor de edad.</p>
            @break

        @case($usuario->age >= 18 && $usuario->age <= 65)
            <p>{{ $usuario->name }} es adulto.</p>
            @break

        @default
            <p>{{ $usuario->name }} es jubilado.</p>
    @endswitch
@endforeach