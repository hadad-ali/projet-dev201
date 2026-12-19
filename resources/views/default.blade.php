<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('tt')</title>
    <style>
        h1 {
            background: red;
        }
    </style>
</head>

<body>

    @include('composants.navbar')

    @yield('content')

</body>

</html>
