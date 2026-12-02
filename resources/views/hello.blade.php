@extends('default')
@section('title', 'Hello')
@section('content')

        @isset($nom)
        <h1> hello {{$nom}}</h1>
        @else
        <h1> hello</h1>
        @endisset
@endsection
