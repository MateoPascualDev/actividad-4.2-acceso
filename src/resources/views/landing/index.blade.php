@extends('landing.layouts.landing')
@section('title', 'Inicio')

@section('header')
    <h1>Viajes</h1>
@endsection

@section('content')
    <img class="portada" src="{{ asset('assets/images/portada.jpg') }}" alt="Portada">
@endsection