<!doctype html>
<html>
    <head>
        <title> @yield('title', 'Thibitisha') </title>
    </head>
    <body>
        @include('test.partials.header')
        @yield('content')
        @include('test.partials.footer')
    </body>
</html>