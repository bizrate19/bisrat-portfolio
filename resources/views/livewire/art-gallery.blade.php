<div class="py-12 px-6">
    <!-- Page content uses the main layout header/navigation (no duplicate header here) -->

    <div class="max-w-6xl mx-auto pt-20">
        <div class="text-center mb-16">
            <h1 class="text-6xl font-black text-gray-900 dark:text-white tracking-tighter uppercase mb-2">Bisrat's Portfolio</h1>
            <p class="text-gray-500 dark:text-gray-400 font-bold tracking-widest uppercase text-sm">Pen • Pencil • Paint</p>
        </div>

        <div class="flex justify-center gap-4 mb-12">
            @foreach(['All', 'Pen', 'Pencil', 'Paint'] as $cat)
                <button wire:click="$set('activeCategory', '{{ $cat }}')"
                    class="px-6 py-2 rounded-full text-sm font-bold transition-all
                    {{ $activeCategory === $cat
                        ? 'bg-black text-white dark:bg-white dark:text-black shadow-lg'
                        : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-400 border dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700'
                    }}">
                    {{ $cat }}
                </button>
            @endforeach
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            @foreach($drawings as $drawing)
                <a href="/drawing/{{ $drawing->id }}" class="group block bg-white dark:bg-gray-800 rounded-3xl shadow-xl overflow-hidden border border-gray-100 dark:border-gray-700 transition-all hover:-translate-y-2">
                    @php $thumb = $drawing->images[0] ?? $drawing->image ?? null; @endphp
                    <img src="{{ $thumb ? asset('storage/' . $thumb) : asset('storage/default.jpg') }}" class="w-full h-96 object-cover">
                    <div class="p-8">
                        <span class="text-[10px] font-black uppercase tracking-widest text-gray-400 dark:text-gray-500 bg-gray-50 dark:bg-gray-900 px-2 py-1 rounded">{{ $drawing->category }}</span>
                        <h3 class="text-3xl font-black mt-3 text-gray-900 dark:text-white tracking-tight italic">{{ $drawing->title }}</h3>
                        <p class="text-gray-500 dark:text-gray-400 mt-2 font-medium">{{ $drawing->description }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

</div>
