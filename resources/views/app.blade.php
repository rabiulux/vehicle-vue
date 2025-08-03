<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @class(['dark' => ($appearance ?? 'system') == 'dark'])>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Inline script to detect system dark mode preference and apply it immediately --}}
    <script>
        (function() {
            const appearance = '{{ $appearance ?? 'system' }}';

            if (appearance === 'system') {
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

                if (prefersDark) {
                    document.documentElement.classList.add('dark');
                }
            }
        })();
    </script>

    {{-- Inline style to set the HTML background color based on our theme in app.css --}}
    <style>
        html {
            background-color: oklch(1 0 0);
            scroll-behavior: smooth
        }

        html.dark {
            background-color: oklch(0.145 0 0);
        }

        /* Custom color utility classes */

        /* Background colors */
        .bg-primary-red {
            background-color: #e60000;
        }

        .bg-primary-dark {
            background-color: #cc0000;
        }

        .bg-primary-light {
            background-color: #ff3333;
        }

        .bg-sidebar-dark {
            background-color: #1e293b;
        }

        .bg-sidebar-darker {
            background-color: #0f172a;
        }

        /* Text colors */
        .text-primary-red {
            color: #e60000;
        }

        .text-primary-dark {
            color: #cc0000;
        }

        .text-primary-light {
            color: #ff3333;
        }

        .text-sidebar-dark {
            color: #1e293b;
        }

        .text-sidebar-darker {
            color: #0f172a;
        }

        /* Border colors */
        .border-primary-red {
            border-color: #e60000;
        }

        .border-primary-dark {
            border-color: #cc0000;
        }

        .border-primary-light {
            border-color: #ff3333;
        }

        .border-sidebar-dark {
            border-color: #1e293b;
        }

        .border-sidebar-darker {
            border-color: #0f172a;
        }
    </style>

    <title inertia>{{ config('app.name', 'Laravel') }}</title>

    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    @routes
    @vite(['resources/js/app.ts', "resources/js/pages/{$page['component']}.vue"])
    @inertiaHead
</head>

<body class="font-sans antialiased">
    @inertia
</body>

</html>
