@extends('default')

@section('title', 'add product')

@section('content')

<form action="/store" method="post" class="col-md-5 mx-auto mt-5 p-4 shadow rounded">

    <h3 class="text-center mb-4" style="color: rgb(245, 153, 168)">Add new product</h3>

    <label class="form-label" for="article">Article :</label>
    <input type="text" name="article" class="form-control mb-3" placeholder="Enter article" id="article">

    <label class="form-label" for="prix">Prix :</label>
    <input type="number" name="prix" class="form-control mb-4 " placeholder="Enter price" id="prix">

    <input type="submit" name="add" class="btn w-100 mw-bold fw-bold" style="background: pink" value="Add" >

</form>

@endsection
