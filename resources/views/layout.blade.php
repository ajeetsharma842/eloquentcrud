<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Eloquent ORM</title>
</head>

<body class="min-vh-100">

    <div class="container     mt-4 ">

        <div class="row  bg-custom">
            <div class="col-12">
                <h1 class="text-center">Eloquent Crud</h1>
            </div>
        </div>
        <div class="row border    bg-border  ">
            <div class="col-12 ">

                <h5 class="mt-2">@yield('title')</h5>
            </div>
        </div>
        @yield('btn')



        @yield('content')
    </div>

</body>

</html>