<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AOWASIANGKO')</title>

    <!-- Tailwind CSS lewat CDN, tidak perlu pnpm/npm build sama sekali -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        background: '#F4FAF7',
                        foreground: '#1A2E23',
                        card: { DEFAULT: '#FFFFFF', foreground: '#1A2E23' },
                        primary: { DEFAULT: '#2D6A4F', foreground: '#FFFFFF' },
                        secondary: { DEFAULT: '#D8EFE2', foreground: '#1A2E23' },
                        muted: { DEFAULT: '#E8F4ED', foreground: '#4D7A60' },
                        accent: { DEFAULT: '#52B788', foreground: '#FFFFFF' },
                        destructive: { DEFAULT: '#C0392B', foreground: '#FFFFFF' },
                        border: 'rgba(45, 106, 79, 0.15)',
                    }
                }
            }
        }
    </script>

    <!-- Ikon Lucide (sama seperti versi React-nya, tapi lewat CDN biasa) -->
    <script src="https://unpkg.com/lucide@latest"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-foreground antialiased">

    @include('partials.nav')

    <main class="pt-16">
        @yield('content')
    </main>

    @include('partials.footer')
</body>
</html>
