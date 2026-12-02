@extends('default')
@section('title', 'product')
@section('content')

<main  >
    <h1> produit </h1>
        <div class=" w-25">
        <h4> name : {{ $product->titre }}<h4>

        <h4>prix : {{ $product->prix }}<h4>
        </div>
</main>
@endsection
