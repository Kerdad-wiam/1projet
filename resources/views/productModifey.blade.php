@extends('default')

@section('title', 'edit product')

@section('content')

    <form action="{{ route('update', $product->id) }}" method="post" class="col-md-5 mx-auto mt-5 p-4 shadow rounded">

        <h3 class="text-center mb-4" style="color: rgb(245, 153, 168)">modifey product</h3>

        <input type="hidden" name="id" id="" value="{{ $product->id }}">
        <label class="form-label" for="article">titre</label>
        <input type="text" name="article" class="form-control mb-3" placeholder="Enter article" id="article"
            value= '{{ $product->titre }}'>

        <label class="form-label" for="prix">Prix :</label>
        <input type="number" name="prix" class="form-control mb-4 " placeholder="Enter price" id="prix"
            value='{{ $product->prix }}'>

        <input type="submit" name="add" class="btn w-100 mw-bold fw-bold" style="background: pink" value="Add">

    </form>

@endsection
