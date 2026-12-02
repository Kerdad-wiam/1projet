<style>
    table {
        width: 80%;
        margin: 30px auto;
        font-family: Georgia, 'Times New Roman', Times, serif
    }

    table tr:hover td {
        background-color: #f8bbd0;
    }

    #h1 {
        color: pink;
        font-family: Georgia, 'Times New Roman', Times, serif;
    }
</style>
@extends('default')
@section('title', 'products list')
@section('content')

    <h1 id="h1" class="text-center">liste des produits</h1>
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }} </div>
    @endif

    <table class="table table-bordred text-center">
        <tr>
            <th>id</th>
            <th>titre</th>
            <th>prix</th>
        </tr>
        @foreach ($products as $prd)
            <tr>
                <td>{{ $prd->id }}</td>
                <td>{{ $prd->titre }}</td>
                <td>{{ $prd->prix }}</td>
                <td>
                    <a href="/product/{{ $prd->id }}" class="btn btn-light">details</a>
                </td>
                <td>
                    <a href="/product/edit/{{ $prd->id }}" class="btn btn-light">modifier</a>
                </td>
                <td>
                    <form action="{{ route('deleteProd', $prd->id) }}" method="post">
                        {{-- @method('delete') --}}
                        <button class="btn btn-light" type="submit"> supprimer</button>
                    </form>

                </td>
            </tr>
        @endforeach
    </table>
@endsection
