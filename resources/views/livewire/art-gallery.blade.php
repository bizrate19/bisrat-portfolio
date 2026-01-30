<div x-data="{ open: false, image: '' }" class="max-w-6xl mx-auto p-6 bg-gray-50 min-h-screen">

    <div class="text-center mb-12">
        <h1 class="text-5xl font-extrabold text-gray-900 mb-4 tracking-tighter">BISRAT'S PORTFOLIO</h1>
        <p class="text-gray-500 text-lg uppercase tracking-widest">Pen • Pencil • Paint</p>
    </div>

    <div class="flex flex-wrap justify-center gap-3 mb-12">
        @foreach(['All', 'Pen', 'Pencil', 'Paint'] as $cat)
            <button
                wire:click="setCategory('{{ $cat }}')"
                class="px-8 py-2 rounded-full font-bold text-sm transition-all duration-300 {{ $activeCategory == $cat ? 'bg-black text-white shadow-xl scale-105' : 'bg-white text-gray-400 border border-gray-200 hover:border-black hover:text-black' }}">
                {{ $cat }}
            </button>
        @endforeach
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
        @foreach($drawings as $drawing)
            <div class="bg-white rounded-3xl shadow-sm overflow-hidden border border-gray-100 transition-all duration-500 hover:shadow-2xl group cursor-pointer"
                 @click="open = true; image = '{{ asset('storage/' . $drawing->image) }}'">

                <div class="overflow-hidden bg-gray-200">
                    <img src="{{ asset('storage/' . $drawing->image) }}"
                         class="w-full h-80 object-cover transition-transform duration-700 group-hover:scale-110">
                </div>

                <div class="p-6">
                    <span class="px-3 py-1 text-[10px] font-black uppercase tracking-widest bg-gray-100 text-gray-600 rounded-full">
                        {{ $drawing->category }}
                    </span>
                    <h2 class="text-2xl font-bold text-gray-800 mt-3 capitalize tracking-tight">{{ $drawing->title }}</h2>
                    <p class="text-gray-400 mt-2 text-sm italic">{{ $drawing->description }}</p>
                </div>
            </div>
        @endforeach
    </div>

    @if($drawings->isEmpty())
        <div class="text-center py-20">
            <p class="text-gray-400 text-xl font-medium">No artwork found in "{{ $activeCategory }}" yet.</p>
        </div>
    @endif

    <div x-show="open"
         x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/95 backdrop-blur-sm p-4"
         @keydown.escape.window="open = false"
         style="display: none;">

        <button @click="open = false" class="absolute top-8 right-8 text-white/50 hover:text-white text-5xl font-light transition">&times;</button>

        <img :src="image"
             @click.away="open = false"
             class="max-w-full max-h-[90vh] rounded-lg shadow-2xl transition-transform duration-300 transform scale-100">
    </div>
</div>
