<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            /* 1. Global Page Background */
            body, .min-h-screen {
                background-color: #000000 !important;
                color: white !important;
            }

            /* 2. Header Style */
            header {
                background-color: #0f172a !important; /* Dark Slate */
                border-bottom: 1px solid #0891b2 !important; /* Cyan border */
            }

            /* 3. THE GLOBAL INPUT FIX - Para makita ang tina-type mo */
            input[type="text"], 
            input[type="email"], 
            input[type="password"], 
            input[type="number"],
            textarea,
            select {
                background-color: #1e293b !important; /* Darker background para sa box */
                color: #22d3ee !important; /* Cyan na text para kitang-kita */
                border: 1px solid #0891b2 !important; /* Cyan border */
                border-radius: 0.375rem;
            }

            /* Kapag cliniclick ang input box */
            input:focus {
                outline: none !important;
                border-color: #22d3ee !important;
                box-shadow: 0 0 10px rgba(34, 211, 238, 0.5) !important;
            }

            /* Para sa mga labels at description sa Profile page */
            label, p, h2, span {
                color: #e2e8f0 !important; /* Off-white para mabasa */
            }

            /* Hover effect sa mga buttons */
            button {
                transition: all 0.3s ease;
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-black text-white">
        <div class="min-h-screen bg-black">
            @include('layouts.navigation')

            @if (isset($header))
                <header class="shadow-lg">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>