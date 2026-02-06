<x-layouts.app>
<div class="max-w-4xl mx-auto py-12 px-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div>
            @php $images = $drawing->images ?? ($drawing->image ? [$drawing->image] : []); @endphp
            <div class="space-y-4">
                @foreach($images as $img)
                    <img src="{{ asset('storage/' . $img) }}" class="w-full rounded-2xl shadow-lg object-cover">
                @endforeach
            </div>
        </div>

        <div>
            <h1 class="text-4xl font-black mb-4 text-gray-900 dark:text-white">{{ $drawing->title }}</h1>
            <p class="text-gray-600 dark:text-gray-400 mb-6">{{ $drawing->description }}</p>

            @if($drawing->created_date)
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">Date: {{ $drawing->created_date->format('F j, Y') }}</p>
            @endif

            @if($drawing->price)
                <p class="text-xl font-bold text-gray-900 dark:text-white">Price: ${{ number_format($drawing->price, 2) }}</p>
            @endif

            <a href="/" class="inline-block mt-6 text-sm font-bold text-gray-700 dark:text-gray-300">Back to gallery</a>
        </div>
    </div>
</div>
</x-layouts.app>
