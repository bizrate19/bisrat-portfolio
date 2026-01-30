<div class="max-w-4xl mx-auto p-6 bg-white shadow-xl rounded-2xl my-10 border border-gray-100">
    <h2 class="text-3xl font-bold text-gray-800 mb-2">Contact Bisrat</h2>
    <p class="text-gray-600 mb-8">Have a question or want to request a custom drawing? Send a message!</p>

    @if($successMessage)
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ $successMessage }}
        </div>
    @endif

    <form wire:submit.prevent="sendMessage" class="space-y-6">
        <div>
            <label class="block text-sm font-medium text-gray-700">Name</label>
            <input type="text" wire:model="name" class="w-full mt-1 p-3 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
            @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Email</label>
            <input type="email" wire:model="email" class="w-full mt-1 p-3 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
            @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Message</label>
            <textarea wire:model="message" rows="5" class="w-full mt-1 p-3 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"></textarea>
            @error('message') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="w-full bg-black text-white py-3 rounded-lg font-bold hover:bg-gray-800 transition">
            Send Message
        </button>
        <div class="mt-16 pt-10 border-t border-gray-100 text-center">
        <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-6">Find me on social media</p>

        <div class="flex flex-wrap justify-center gap-8">
            <a href="https://t.me/bizrate19" target="_blank" class="group flex flex-col items-center">
                <div class="w-14 h-14 flex items-center justify-center rounded-full bg-gray-50 group-hover:bg-blue-50 transition-all duration-300">
                    <svg class="w-7 h-7 text-gray-400 group-hover:text-blue-500" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 0c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm5.891 8.146l-2.103 9.917c-.159.703-.578.878-1.167.548l-3.203-2.359-1.545 1.485c-.171.171-.315.315-.645.315l.23-3.26 5.934-5.362c.258-.23-.056-.358-.401-.122l-7.332 4.618-3.158-1.037c-.687-.215-.701-.687.143-1.018l12.333-4.752c.571-.208 1.071.134.897.962z"/>
                    </svg>
                </div>
                <span class="text-[10px] font-bold mt-2 text-gray-400 group-hover:text-blue-500 uppercase tracking-tighter transition-colors">Telegram</span>
            </a>

            <a href="https://instagram.com/bisratbizrate" target="_blank" class="group flex flex-col items-center">
                <div class="w-14 h-14 flex items-center justify-center rounded-full bg-gray-50 group-hover:bg-pink-50 transition-all duration-300">
                    <svg class="w-7 h-7 text-gray-400 group-hover:text-pink-500" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>
                </div>
                <span class="text-[10px] font-bold mt-2 text-gray-400 group-hover:text-pink-500 uppercase tracking-tighter transition-colors">Instagram</span>
            </a>

            <a href="https://www.tiktok.com/@bizrate19" target="_blank" class="group flex flex-col items-center">
                <div class="w-14 h-14 flex items-center justify-center rounded-full bg-gray-50 group-hover:bg-black transition-all duration-300">
                    <svg class="w-7 h-7 text-gray-400 group-hover:text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.17-2.86-.6-4.12-1.31a8.13 8.13 0 0 1-1.89-1.39v6.23c0 1.9-.38 3.84-1.44 5.39-1.12 1.67-3 2.74-4.99 2.86-1.92.11-3.92-.47-5.32-1.82-1.55-1.5-2.22-3.79-1.78-5.87.31-1.45 1.12-2.82 2.31-3.66 1.48-1.05 3.42-1.42 5.19-1.02V9.69c-1.43-.22-3.03-.01-4.22.84-1.16.83-1.8 2.23-1.81 3.63-.01 1.4.52 2.82 1.52 3.79 1.05.99 2.62 1.39 4.02 1.05 1.42-.36 2.5-1.63 2.73-3.04.13-.78.11-1.58.11-2.37.01-4.25 0-8.49.01-12.74z"/>
                    </svg>
                </div>
                <span class="text-[10px] font-bold mt-2 text-gray-400 group-hover:text-black uppercase tracking-tighter transition-colors">TikTok</span>
            </a>
        </div>
    </div>
    </form>
</div>
