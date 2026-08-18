@extends('layout');

@section('title')
All Data User

@endsection


@section('btn')

<div class="row">
    <div class="col-12">

        <a href="{{route('user.create')}}" class=" btn btn-success mt-2">Add User</a>
    </div>
</div>

@endsection


@section('content')
<div class="row">
    <div class="col-8">

        @if (session('status'))

            <div class="alert alert-danger ms-5">
                {{ session('status') }}
            </div>

        @endif

    </div>
</div>

<div class="row">
    <div class="col-12">
        <table class="table table-striped table-hover table-bordered mt-4 text-center w-100">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Age</th>
                    <th>City</th>
                    <th>View</th>
                    <th>Update</th>
                    <th>Delete</th>
                </tr>
            </thead>

            <tbody>

                @foreach($user as $u)

                <tr>
                    <td>{{ $u->id }}</td>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->age }}</td>
                    <td>{{ $u->city }}</td>


                    <td>
                        <!-- View -->
                        <a href="{{route('user.show',$u->id)}} " class="btn btn-primary btn-sm">
                            View
                        </a>
                    </td>
                    <!-- Update -->
                    <td>
                        <a href="{{route('user.edit',$u->id)}}" class="btn btn-warning btn-sm">
                            Update
                        </a>
                    </td>
                    <!-- Delete -->
                    <td>

                           <form action="{{route('user.destroy',$u->id)}}" method='POST'>
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm"> Delete</button>

                           </form>
                      
                    </td>


                </tr>

                @endforeach

            </tbody>
        </table>

    </div>

</div>
<div class="row">
    <div class="col-8">
        {{$user->links('pagination::bootstrap-5')}}
    </div>
</div>

@endsection