
@extends('landing.layouts.landing')
@section('title', 'Contacto')
@section('header')
    <h1>Contacto</h1>
@endsection
@section('content')
    <p>Nombre: Mateo Pascual Sánchez</p>
    <p>Telefono:<a href="tel:123456789">123 456 789</a></p>
    <p>Email: <a href="mailto:matpassan@alu.edu.gva.es">matpassan@alu.edu.gva.es</a></p>
    <p>Direccion: Calle Escalante</p>
    <img class="portada" src="{{ asset('assets/images/mapa.jpg') }}" alt="Mapa">
@endsection