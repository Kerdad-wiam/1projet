@extends('default')
@section('title', 'users list')
@section('content')

    <h1 class="text-center text-info">liste des utilisateurs</h1>
    <table class="table table-bordred text-center table-striped">
        <tr >
            <th>id</th>
            <th>name</th>
            <th>email</th>
        </tr>
        @foreach($users as $usr)
        <tr>
            <td>{{$usr->id}}</td>
            <td>{{$usr->name}}</td>
            <td>{{$usr->email}}</td>
        </tr>
        @endforeach
    </table>
@endsection
