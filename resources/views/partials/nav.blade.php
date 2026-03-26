<style>
    <style>.no-scrollbar::-webkit-scrollbar {
        display: none;
    }

    .no-scrollbar {
        -ms-overflow-style: none;
        /* IE and Edge */
        scrollbar-width: none;
        /* Firefox */
    }
</style>
<div class="bg-gray-900 text-gray-300 text-xs py-2 border-b border-gray-800">
    <div class="container mx-auto px-4 flex justify-between items-center">

        <div class="hidden md:flex items-center gap-4">
            <span>{{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}</span>
            <span class="text-gray-600">|</span>
            <a href="#" class="hover:text-white transition">Tentang Kami</a>
            <a href="#" class="hover:text-white transition">Kontak</a>
        </div>

        <div class="flex items-center gap-4 ml-auto">
            <div class="flex gap-2 pr-4 border-r border-gray-700">
                <a href="#" class="hover:text-blue-400"><svg class="w-4 h-4" fill="currentColor"
                        viewBox="0 0 24 24">
                        <path
                            d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z" />
                    </svg></a>
                <a href="#" class="hover:text-pink-500"><svg class="w-4 h-4" fill="currentColor"
                        viewBox="0 0 24 24">
                        <path
                            d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                    </svg></a>
            </div>

            @guest
                <a href="{{ route('login') }}" class="font-bold hover:text-white transition">Masuk</a>
                <span class="text-gray-600">/</span>
                <a href="{{ route('auth.register') }}" class="font-bold hover:text-white transition">Daftar</a>
            @else
                <div class="relative group">
                    <button class="flex items-center gap-2 font-bold hover:text-white">
                        <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=random"
                            class="w-5 h-5 rounded-full">
                        {{ Str::limit(Auth::user()->name, 10) }}
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div
                        class="absolute right-0 mt-2 w-48 bg-white text-gray-800 rounded shadow-xl py-2 invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all z-50 transform origin-top-right">
                        <a href="{{ route('profile.index') }}" class="block px-4 py-2 hover:bg-gray-100 text-sm">Profile
                            Saya</a>
                        @if (Auth::user()->role_id == 2)
                            <a href="{{ route('news.create') }}" class="block px-4 py-2 hover:bg-gray-100 text-sm">Tambah
                                Berita</a>
                        @endif
                        <a href="{{ route('profile.bookmarks') }}" class="block px-4 py-2 hover:bg-gray-100 text-sm">Baca
                            Nanti</a>
                        <div class="border-t my-1"></div>
                        <form method="POST" action="{{ route('logout.store') }}">
                            @csrf
                            <button type="submit"
                                class="block w-full text-left px-4 py-2 hover:bg-gray-100 text-sm text-red-600 cursor-pointer">Keluar</button>
                        </form>
                    </div>
                </div>
            @endguest
        </div>
    </div>
</div>

<div class="bg-white py-6 shadow-sm relative z-30">
    <div class="container mx-auto px-4 flex flex-col md:flex-row justify-between items-center gap-4">

        <a href="/" class="flex items-center gap-2 group">
            <div
                class="w-10 h-10 bg-red-600 text-white flex items-center justify-center font-black text-2xl rounded transform group-hover:rotate-6 transition">
                N</div>
            <div class="flex flex-col">
                <span class="text-3xl font-black text-gray-900 tracking-tighter leading-none">PORTAL<span
                        class="text-red-600">BERITA</span></span>
                <span class="text-xs text-gray-500 tracking-widest uppercase">Berita Terkini & Terpercaya</span>
            </div>
        </a>

        <div class="w-full md:w-1/2 lg:w-1/3">
            <form action="{{ route('home') }}" method="GET" class="relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari berita..."
                    class="w-full pl-4 pr-12 py-3 bg-gray-100 border border-gray-200 rounded-lg focus:bg-white focus:border-red-500 focus:ring-1 focus:ring-red-500 transition outline-none text-sm">
                <button type="submit"
                    class="absolute right-0 top-0 h-full px-4 text-gray-400 hover:text-red-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</div>

<nav class="bg-red-700 text-white shadow-md sticky top-0 z-40">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center h-12">

            <ul class="flex md:flex space-x-1 h-full overflow-x-auto no-scrollbar w-full">
                <li class="h-full">
                    <a href="/"
                        class="h-full flex items-center px-4 bg-red-800 font-bold text-sm tracking-wide">Home</a>
                </li>
                @php
                    $categories = \App\Models\Category::take(7)->get(); // Ambil 7 kategori
                @endphp

                @foreach ($categories as $cat)
                    <li class="h-full">
                        <a href="{{ route('news.index', ['category' => $cat->slug]) }}"
                            class="h-full flex items-center px-4 hover:bg-red-600 font-medium text-sm transition border-r border-red-600/30 whitespace-nowrap">
                            {{ $cat->name }}
                        </a>
                    </li>
                @endforeach

                <li class="h-full group relative">
                    <a href="#"
                        class="h-full flex items-center px-4 hover:bg-red-600 font-medium text-sm transition">
                        Lainnya
                        <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </a>
                    <div
                        class="absolute left-0 top-full w-48 bg-white shadow-xl py-2 rounded-b-lg invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all">
                        <a href="#" class="block px-4 py-2 text-gray-800 hover:bg-gray-100 text-sm">Indeks
                            Berita</a>
                        <a href="#" class="block px-4 py-2 text-gray-800 hover:bg-gray-100 text-sm">Redaksi</a>
                        <a href="#" class="block px-4 py-2 text-gray-800 hover:bg-gray-100 text-sm">Pedoman
                            Media</a>
                    </div>
                </li>
            </ul>

            <button id="mobile-menu-btn" class="md:hidden p-2 text-white hover:bg-red-600 rounded">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="hidden md:hidden bg-red-800 border-t border-red-600">
        <ul class="flex flex-col">
            <li><a href="/" class="block px-4 py-3 hover:bg-red-700 border-b border-red-700/50">Home</a></li>
            @foreach ($categories as $cat)
                <li>
                    <a href="{{ route('news.index', ['category' => $cat->slug]) }}"
                        class="block px-4 py-3 hover:bg-red-700 border-b border-red-700/50">
                        {{ $cat->name }}
                    </a>
                </li>
            @endforeach
            <li><a href="#" class="block px-4 py-3 hover:bg-red-700">Indeks Berita</a></li>
        </ul>
    </div>
</nav>

<div class="bg-gray-100 border-b border-gray-200 py-2 overflow-hidden">
    <div class="container mx-auto px-4 flex items-center">
        <span
            class="bg-red-600 text-white text-[10px] font-bold px-2 py-1 rounded uppercase mr-3 shrink-0 animate-pulse">
            Breaking News
        </span>
        <div class="flex-1 overflow-hidden relative h-5">
            <div class="absolute whitespace-nowrap animate-marquee flex gap-8">

                @foreach ($breakingNews as $news)
                    <a href="{{ route('news.show', $news->slug) }}"
                        class="text-sm font-medium text-gray-800 hover:text-red-600 cursor-pointer flex items-center">
                        <span class="w-1.5 h-1.5 bg-red-500 rounded-full mr-2"></span>
                        {{ Str::limit($news->title, 60) }}
                    </a>
                @endforeach

            </div>
        </div>
    </div>
</div>

<script>
    const btn = document.getElementById('mobile-menu-btn');
    const menu = document.getElementById('mobile-menu');

    btn.addEventListener('click', () => {
        menu.classList.toggle('hidden');
    });
</script>

<style>
    /* Custom Animation untuk Marquee */
    @keyframes marquee {
        0% {
            transform: translateX(100%);
        }

        100% {
            transform: translateX(-100%);
        }
    }

    .animate-marquee {
        animation: marquee 20s linear infinite;
    }

    .animate-marquee:hover {
        animation-play-state: paused;
    }
</style>
