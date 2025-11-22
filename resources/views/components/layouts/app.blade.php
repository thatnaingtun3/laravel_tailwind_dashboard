<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Page Title' }}</title>

    {{-- Styles --}}
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
    @stack('styles')
    @livewireStyles
</head>

<body>
    {{ $slot }}

    {{-- Scripts --}}
    @vite('resources/js/app.js')
    <script defer src="{{ asset('assets/bundle.js') }}"></script>
    @livewireScripts
    @stack('scripts')
    <!-- html -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('myComponent', () => ({
                loaded() {
                    console.log('myComponent loaded');
                },
                init() {
                    this.loaded();
                }
            }));
        });
    </script>


    <!-- somewhere -->
    <div x-init="loaded()"></div>
</body>

</html>
