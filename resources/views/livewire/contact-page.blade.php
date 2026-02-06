<div class="py-10">

    <div class="max-w-4xl mx-auto p-10 bg-white dark:bg-gray-800 shadow-2xl rounded-3xl border border-gray-100 dark:border-gray-700 transition-colors">
        <h2 class="text-4xl font-black text-gray-800 dark:text-white mb-2 tracking-tighter">Contact Bisrat</h2>
        <p class="text-gray-600 dark:text-gray-400 mb-8 font-medium">Have a question or want to request a custom drawing? Send a message!</p>

        <form wire:submit.prevent="sendMessage" class="space-y-6">
            <div>
                <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 dark:text-gray-400 mb-2">Name</label>
                <input type="text" wire:model="name" class="w-full p-4 border dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-white outline-none focus:ring-2 focus:ring-blue-500 transition-all">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 dark:text-gray-400 mb-2">Email</label>
                <input type="email" wire:model="email" class="w-full p-4 border dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-white outline-none focus:ring-2 focus:ring-blue-500 transition-all">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 dark:text-gray-400 mb-2">Message</label>
                <textarea wire:model="message" rows="5" class="w-full p-4 border dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-white outline-none focus:ring-2 focus:ring-blue-500 transition-all"></textarea>
            </div>
            <button type="submit" class="w-full bg-black dark:bg-white text-white dark:text-black py-4 rounded-xl font-black uppercase tracking-widest hover:opacity-90 transition">Send Message</button>
        </form>

        @if($successMessage)
            <div class="mt-6 p-4 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded-xl text-center font-bold">
                {{ $successMessage }}
            </div>
        @endif
    </div>

    <div class="flex justify-center gap-10 mt-32 mb-10">
        @php
            $socials = \App\Models\SocialLink::where('is_active', true)->orderBy('sort_order')->get();
        @endphp

        @foreach($socials as $social)
            @php
                // Determine hover color based on platform name
                $name = strtolower($social->platform);
                $hoverClass = 'group-hover:bg-blue-500'; // Default

                if (str_contains($name, 'instagram')) $hoverClass = 'group-hover:bg-gradient-to-tr from-yellow-400 via-red-500 to-purple-600';
                if (str_contains($name, 'telegram')) $hoverClass = 'group-hover:bg-[#229ED9]';
                if (str_contains($name, 'tiktok')) $hoverClass = 'group-hover:bg-black';
                $name = strtolower($social->platform);
                $hoverClass = 'group-hover:bg-blue-500'; // Default

                if (str_contains($name, 'instagram')) {
                    $hoverClass = 'group-hover:bg-gradient-to-tr from-[#f9ce34] via-[#ee2a7b] to-[#6228d7]';
                } elseif (str_contains($name, 'telegram')) {
                    $hoverClass = 'group-hover:bg-[#229ED9]';
                } elseif (str_contains($name, 'tiktok')) {
                    // TikTok Signature Gradient (Cyan and Pink/Red)
                    $hoverClass = 'group-hover:bg-gradient-to-r from-[#25F4EE] to-[#FE2C55]';
                }
            @endphp

            <a href="{{ $social->url }}" target="_blank" class="flex flex-col items-center group">
                <div class="w-14 h-14 flex items-center justify-center rounded-full bg-gray-900 {{ $hoverClass }} transition-all duration-300 shadow-lg group-hover:shadow-2xl group-hover:-translate-y-1">
                    <div class="w-6 h-6 text-gray-400 group-hover:text-white transition-colors">
                        {!! $social->icon !!}
                    </div>
                </div>
                <span class="text-[10px] font-bold mt-2 text-gray-400 uppercase tracking-widest group-hover:text-white transition-colors">
                    {{ $social->platform }}
                </span>
            </a>
        @endforeach
    </div>

</div> 
