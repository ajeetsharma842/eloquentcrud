@extends('layout')

@section('title')
Update user
@endsection

@section('content')

<div class="row">

    <div class="col-12">

        {{-- <h2 class="mb-4">Add User</h2> --}}

        <form action="{{ route('user.update',$user->id) }}" method="POST">

            @csrf
            @method('PUT');

            <!-- Name -->
            <div class="mb-3">
                <label for="name" class="form-label">
                    Name
                </label>

                <input type="text" value={{$user->name}} name="name" id="name" class="form-control" placeholder="Enter
                name">
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label">
                    Email
                </label>

                <input type="email" value={{$user->email}} name="email" id="email" class="form-control"
                placeholder="Enter email">
            </div>

            <!-- Age -->
            <div class="mb-3">
                <label for="age" class="form-label">
                    Age
                </label>

                <input type="number" value={{$user->age}} name="age" id="age" class="form-control" placeholder="Enter
                age">
            </div>

            <!-- City -->
            <div class="mb-3">
                <label for="city" class="form-label">
                    City
                </label>

                <input type="text" value={{$user->city}} name="city" id="city" class="form-control" placeholder="Enter
                city">
            </div>

            <!-- Buttons -->
            <button type="submit" class="btn btn-success">
                Update
            </button>

            <a href="{{ route('user.index') }}" class="btn btn-danger">
                Back
            </a>

        </form>

    </div>

</div>

@endsection