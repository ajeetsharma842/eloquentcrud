@extends('layout')

@section('title')
Detail of User
@endsection

@section('content')

<a href="{{ route('user.index') }}" class="btn btn-warning mt-5 mb-3">
    Back to Home
</a>

<table class="table table-striped table-hover table-bordered mt-4 text-center w-100">

    <tr>
        <td>ID</td>
        <td>{{ $user->id }}</td>
    </tr>

    <tr>
        <td>Name</td>
        <td>{{ $user->name }}</td>
    </tr>

    <tr>
        <td>Email</td>
        <td>{{ $user->email }}</td>
    </tr>

    <tr>
        <td>Age</td>
        <td>{{ $user->age }}</td>
    </tr>

    <tr>
        <td>City</td>
        <td>{{ $user->city }}</td>
    </tr>

</table>

@endsection