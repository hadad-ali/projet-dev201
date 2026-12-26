@extends('default')
@section('tt', 'Bonjour')

@section('content')

    {{-- @isset($nom)

@else

@endisset --}}



    @if (isset($nom))
        <h1>Bonjour {{ $nom }} </h1>
    @else
        <h1>Bonjour à tous</h1>
    @endif



@endsection
