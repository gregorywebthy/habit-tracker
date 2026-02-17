<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>{{ config('app.name') }}</title>
        @vite('resources/css/app.css')
    </head>
    <body class="bg-[#FFEDD6]">
        {{-- HEADER --}}
        <x-header />
        {{-- FIM HEADER --}}

        <!-- aqui começa meu slot -->
        {{ $slot }}
        <!-- aqui termina meu slot -->

        {{-- FOOTER --}}
        <x-footer />
        {{-- FIM FOOTER --}}
    </body>
</html>
