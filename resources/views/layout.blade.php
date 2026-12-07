<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Perpustakaan')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ivory: '#faf8f3',
                        cream: '#f3efe6',
                        charcoal: '#1f1d1a',
                        gold: '#b08d57',
                        goldlight: '#c9a86a',
                        ink: '#3b3733',
                        muted: '#6b655c',
                        line: '#e5dfd4'
                    },
                    fontFamily: {
                        serif: ['Georgia', 'Times New Roman', 'serif']
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-ivory text-ink font-sans">

    <header class="bg-charcoal border-b-2 border-gold">
        <div class="max-w-5xl mx-auto px-5 py-4 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <a href="/buku" class="font-serif text-xl text-cream tracking-wide">Perpustakaan.</a>
            <nav class="flex gap-1">
                <a href="/buku" class="px-4 py-1.5 text-xs uppercase tracking-widest text-goldlight border-b border-gold">Daftar Buku</a>
                <a href="/buku/create" class="px-4 py-1.5 text-xs uppercase tracking-widest text-gray-400 hover:text-goldlight">Tambah Buku</a>
            </nav>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-5 py-10">

        @if (session('success'))
            <div class="mb-6 px-5 py-3 bg-green-50 border-l-4 border-green-600 text-green-800 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')

    </main>

    <footer class="bg-charcoal border-t-2 border-gold text-center py-5 mt-10">
        <p class="text-xs text-gray-400 tracking-wide">Final Project &mdash; Devin Pra Setya Kamalah | Axioo Class Program</p>
    </footer>

</body>
</html>
