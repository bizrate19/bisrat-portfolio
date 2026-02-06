<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BISRAT.ART | Artist Portfolio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class' }
    </script>
    <script>
        // Prevent flash of wrong theme - use same localStorage key as app layout
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    <style>
        /* Custom styles for transitions and animations */
        * {
            transition: background-color 0.4s ease, color 0.4s ease, border-color 0.4s ease, box-shadow 0.4s ease;
        }

        /* Simple Fade In Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .card {
            animation: fadeIn 0.8s ease backwards;
        }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-950 font-sans antialiased transition-colors duration-300">

    <header class="fixed top-0 left-0 right-0 z-50 bg-white/80 dark:bg-gray-900/90 backdrop-blur-md border-b border-gray-200 dark:border-gray-800">
        <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
            @php
                // Fetch the logos from your SiteSetting model
                $logoLight = \App\Models\SiteSetting::where('key', 'logo_light')->first()?->value;
                $logoDark = \App\Models\SiteSetting::where('key', 'logo_dark')->first()?->value;
            @endphp

            @if($logoLight || $logoDark)
                @if($logoLight)
                    <img src="{{ asset('storage/' . $logoLight) }}"
                        alt="Logo"
                        class="h-8 dark:hidden">
                @endif

                @if($logoDark)
                    <img src="{{ asset('storage/' . $logoDark) }}"
                        alt="Logo"
                        class="h-8 hidden dark:block">
                @endif
            @else
                <a href="#" class="text-2xl font-bold text-gray-900 dark:text-white">BISRAT.ART</a>
            @endif

            <nav class="flex items-center gap-8">
                <div class="hidden md:flex gap-8 font-semibold text-sm uppercase tracking-wider">
                    <a href="#gallery" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white transition">Gallery</a>
                    <a href="#contact" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white transition">Contact</a>
                </div>

                <button class="p-2 rounded-lg bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700 transition" id="theme-toggle">
                    <svg id="sun-icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="5"></circle>
                        <line x1="12" y1="1" x2="12" y2="3"></line>
                        <line x1="12" y1="21" x2="12" y2="23"></line>
                        <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                        <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                        <line x1="1" y1="12" x2="3" y2="12"></line>
                        <line x1="21" y1="12" x2="23" y2="12"></line>
                        <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                        <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                    </svg>
                    <svg id="moon-icon" class="hidden w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                    </svg>
                </button>
            </nav>
        </div>
    </header>

    <main class="pt-20">
        <section class="hero py-32 px-6 text-center">
            <h1 class="text-6xl md:text-8xl font-black text-gray-900 dark:text-white mb-4 tracking-tighter">BISRAT'S PORTFOLIO</h1>
            <p class="text-xl md:text-2xl text-gray-600 dark:text-gray-400 font-medium">PEN • PENCIL • PAINT</p>
        </section>

        <div class="filters flex justify-center gap-4 mb-16 px-6">
            <button class="filter-btn px-6 py-3 rounded-full font-semibold text-sm uppercase tracking-wider transition-all bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700" data-filter="all">All</button>
            <button class="filter-btn px-6 py-3 rounded-full font-semibold text-sm uppercase tracking-wider transition-all bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700" data-filter="pen">Pen</button>
            <button class="filter-btn px-6 py-3 rounded-full font-semibold text-sm uppercase tracking-wider transition-all bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700" data-filter="pencil">Pencil</button>
            <button class="filter-btn px-6 py-3 rounded-full font-semibold text-sm uppercase tracking-wider transition-all bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700" data-filter="paint">Paint</button>
        </div>

        <section class="gallery grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8 px-6 pb-20" id="gallery">
            <!-- Cards will be rendered by JS -->
        </section>
    </main>

    <script>
        const artworks = [
            { id: 1, title: 'Ambesa', category: 'pen', tag: 'Pen', desc: 'Yellow paper, Fine liner', img: '/assets/pen_1.png' },
            { id: 2, title: 'Timket', category: 'pen', tag: 'Pen', desc: 'Ink on paper', img: '/assets/pen_2.png' },
            { id: 3, title: 'Elegance', category: 'pencil', tag: 'Pencil', desc: 'Graphite on A4', img: '/assets/pencil_1.png' },
            { id: 4, title: 'Serenity', category: 'pencil', tag: 'Pencil', desc: 'Pencil sketch', img: '/assets/pencil_2.png' },
            { id: 5, title: 'Vibrance', category: 'paint', tag: 'Paint', desc: 'Oil on canvas', img: '/assets/paint_1.png' },
            { id: 6, title: 'Soft Petals', category: 'paint', tag: 'Paint', desc: 'Watercolor', img: '/assets/paint_2.png' }
        ];

        const gallery = document.getElementById('gallery');
        const filterBtns = document.querySelectorAll('.filter-btn');
        const themeToggle = document.getElementById('theme-toggle');
        const sunIcon = document.getElementById('sun-icon');
        const moonIcon = document.getElementById('moon-icon');

        // Theme Logic - use same system as app layout
        var sunIcon = document.getElementById('sun-icon');
        var moonIcon = document.getElementById('moon-icon');

        // Set initial icon state based on current theme
        if (document.documentElement.classList.contains('dark')) {
            sunIcon.classList.add('hidden');
            moonIcon.classList.remove('hidden');
        } else {
            sunIcon.classList.remove('hidden');
            moonIcon.classList.add('hidden');
        }

        document.getElementById('theme-toggle').addEventListener('click', function() {
            sunIcon.classList.toggle('hidden');
            moonIcon.classList.toggle('hidden');
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('color-theme', 'light');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('color-theme', 'dark');
            }
        });

        // Gallery Logic
        function renderGallery(filter = 'all') {
            gallery.innerHTML = '';
            const filtered = filter === 'all' ? artworks : artworks.filter(a => a.category === filter);

            filtered.forEach((art, index) => {
                const card = document.createElement('div');
                card.className = 'card bg-white dark:bg-gray-800 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden';
                card.style.animationDelay = `${index * 0.1}s`;
                card.innerHTML = `
                    <div class="card-img">
                        <img src="${art.img}" alt="${art.title}" loading="lazy" class="w-full h-64 object-cover">
                    </div>
                    <div class="card-info p-6">
                        <span class="card-tag inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-3 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300">${art.tag}</span>
                        <h3 class="card-title text-xl font-bold text-gray-900 dark:text-white mb-2">${art.title}</h3>
                        <p class="card-desc text-gray-600 dark:text-gray-400">${art.desc}</p>
                    </div>
                `;
                gallery.appendChild(card);
            });
        }

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                filterBtns.forEach(b => {
                    b.classList.remove('bg-black', 'dark:bg-white', 'text-white', 'dark:text-black');
                    b.classList.add('bg-gray-100', 'dark:bg-gray-800', 'text-gray-600', 'dark:text-gray-400');
                });
                btn.classList.remove('bg-gray-100', 'dark:bg-gray-800', 'text-gray-600', 'dark:text-gray-400');
                btn.classList.add('bg-black', 'dark:bg-white', 'text-white', 'dark:text-black');
                renderGallery(btn.dataset.filter);
            });
        });

        // Set initial active state for "All" button
        const allButton = document.querySelector('[data-filter="all"]');
        if (allButton) {
            allButton.classList.remove('bg-gray-100', 'dark:bg-gray-800', 'text-gray-600', 'dark:text-gray-400');
            allButton.classList.add('bg-black', 'dark:bg-white', 'text-white', 'dark:text-black');
        }

        renderGallery();
    </script>
</body>
</html>
