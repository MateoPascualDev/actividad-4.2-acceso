@extends('landing.layouts.landing')
@section('title', 'Servicios')

@section('header')
    <h1>Servicios</h1>
@endsection

@section('content')
    <div class="grid">
        <x-card title="paris" imagen="paris.jpg" precio="350" dias="4" link="https://parisjetaime.com">
            La ciudad de la torre Eiffel
        </x-card>

        <x-card title="roma" imagen="roma.jpg" precio="300" dias="3" link="https://www.turismoroma.it">
        Donde luchaban los gladiadores
    </x-card>

        <x-card title="londres" imagen="londres.jpg" precio="400" dias="5" link="https://www.visitlondon.com">
        La ciudad del Big Ben
        </x-card>
    </div>
@endsection