<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <base href="{{ asset('') }}">

    {{--page title--}}
    <title>
        @yield('title')
    </title>
    {{--styles--}}
    @include('libraries.styles')
    {{--scripts--}}
    @include('libraries.scripts')
</head>
<body class="{{ Request::is('login') ? 'auth-page' : 'app-page' }}">
    {{--page nav bar--}}
    @include('components.nav')

    <main class="app-main">
        @yield('content')
    </main>

    {{--page footer--}}
    @include('components.footer')
</body>

</html>