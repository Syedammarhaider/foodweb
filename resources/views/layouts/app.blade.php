<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
       <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="stylesheet" href="/build/css/app.css">
<script src="/build/js/app.js"></script>
    </head>
    <body>
        <div id="app">
            @yield('content')
        </div>
    </body>
</html>
