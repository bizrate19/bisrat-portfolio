<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bisrat Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class' }
    </script>
    <script>
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    @livewireStyles
</head>
<body class="bg-gray-50 dark:bg-gray-950 font-sans antialiased transition-colors duration-300">
    <nav class="bg-white dark:bg-[#0f172a] shadow-md sticky top-0 z-40 border-b dark:border-gray-800 transition-colors">
        <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
        <a href="/" class="flex items-center">
            @php
                // Load site logos from settings.
                // Note: show `logo_dark` in light mode and `logo_light` in dark mode.
                $logoLight = \App\Models\SiteSetting::where('key', 'logo_light')->value('value');
                $logoDark = \App\Models\SiteSetting::where('key', 'logo_dark')->value('value');
            @endphp

            @if($logoDark || $logoLight)
                @if($logoDark)
                    <img src="{{ asset('storage/' . $logoDark) }}" alt="Logo" class="h-10 w-auto dark:hidden">
                @endif

                @if($logoLight)
                    <img src="{{ asset('storage/' . $logoLight) }}" alt="Logo" class="h-10 w-auto hidden dark:block">
                @endif
            @else
                <span class="text-2xl font-bold uppercase tracking-tighter text-gray-900 dark:text-white">
                    Bisrat's Portfolio
                </span>
            @endif
        </a>

            <div class="flex items-center space-x-8">
                <div class="space-x-8 font-bold text-sm uppercase tracking-widest hidden md:block">
                    <a href="/" class="text-gray-600 dark:text-gray-400 hover:text-black dark:hover:text-white transition">Gallery</a>
                    <a href="/contact" class="text-gray-600 dark:text-gray-400 hover:text-black dark:hover:text-white transition">Contact</a>
                </div>

                <button id="mobile-menu-button" class="md:hidden p-2 rounded-lg bg-gray-100 dark:bg-gray-800 text-gray-500 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>

                <button id="theme-toggle" class="p-2 rounded-lg bg-gray-100 dark:bg-gray-800 text-gray-500 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700 transition">
                    <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                    <svg id="theme-toggle-light-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.464 5.05l-.707-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z"></path></svg>
                </button>
            </div>
        </div>

        <div id="mobile-menu" class="hidden md:hidden bg-white dark:bg-[#0f172a] border-t dark:border-gray-800">
            <div class="px-6 py-4 space-y-4">
                <a href="/" class="block text-gray-600 dark:text-gray-400 hover:text-black dark:hover:text-white transition font-bold text-sm uppercase tracking-widest">Gallery</a>
                <a href="/contact" class="block text-gray-600 dark:text-gray-400 hover:text-black dark:hover:text-white transition font-bold text-sm uppercase tracking-widest">Contact</a>
            </div>
        </div>
    </nav>

    <main>{{ $slot }}</main>

    @livewireScripts
    <script>
        var themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
        var themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');
        if (document.documentElement.classList.contains('dark')) { themeToggleLightIcon.classList.remove('hidden'); } else { themeToggleDarkIcon.classList.remove('hidden'); }
        document.getElementById('theme-toggle').addEventListener('click', function() {
            themeToggleDarkIcon.classList.toggle('hidden');
            themeToggleLightIcon.classList.toggle('hidden');
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('color-theme', 'light');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('color-theme', 'dark');
            }
        });

        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>
</body>
</html>
