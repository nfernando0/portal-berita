@extends('template.index')

@section('content')
    <div id="progress-bar" class="fixed top-0 left-0 h-1 bg-red-600 z-50 w-0 transition-all duration-300"></div>

    <div class="bg-white min-h-screen pb-12">

        <div class="bg-gray-50 border-b border-gray-200">
            <div class="container mx-auto px-4 py-8 max-w-7xl">
                <nav class="text-sm text-gray-500 mb-4 flex items-center gap-2">
                    <a href="{{ route('home') }}" class="hover:text-red-600">Beranda</a>
                    <span>/</span>
                    <span class="text-gray-900 font-medium">{{ $news->categories->first()->name ?? 'Umum' }}</span>
                </nav>

                <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 leading-tight mb-6 font-serif">
                    {{ $news->title }}
                </h1>

                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-t border-gray-200 pt-6">

                    <div class="flex items-center gap-4">
                        <img src="https://ui-avatars.com/api/?name={{ $news->user->username }}&background=random"
                            class="w-12 h-12 rounded-full border-2 border-white shadow-sm">
                        <div>
                            <p class="text-sm font-bold text-gray-900">{{ $news->user->username }}</p>
                            <p class="text-xs text-gray-500">
                                {{ $news->created_at->translatedFormat('l, d F Y - H:i') }} WIB
                                <span class="mx-1">&bull;</span>
                                {{ ceil(str_word_count(strip_tags($news->body)) / 200) }} menit baca
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="flex gap-2 mr-4 border-r pr-4 border-gray-300">
                            <button
                                class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center hover:bg-blue-700">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z" />
                                </svg>
                            </button>
                            <button
                                class="w-8 h-8 rounded-full bg-blue-800 text-white flex items-center justify-center hover:bg-blue-900">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z" />
                                </svg>
                            </button>
                        </div>

                        <button onclick="toggleBookmark(this, {{ $news->id }})"
                            class="group flex items-center gap-2 px-4 py-2 rounded-full border border-gray-300 hover:border-red-500 hover:text-red-600 transition bg-white">
                            <svg id="icon-filled-{{ $news->id }}"
                                class="w-5 h-5 text-red-600 fill-current {{ $news->isBookmarked() ? '' : 'hidden' }}"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                            </svg>
                            <svg id="icon-outline-{{ $news->id }}"
                                class="w-5 h-5 text-gray-400 group-hover:text-red-500 {{ $news->isBookmarked() ? 'hidden' : '' }}"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
                            </svg>
                            <span id="tooltip-{{ $news->id }}" class="text-sm font-medium">
                                {{ $news->isBookmarked() ? 'Tersimpan' : 'Simpan' }}
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="container mx-auto px-4 py-10 max-w-7xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

                <article class="lg:col-span-8">

                    <figure class="mb-10 rounded-xl overflow-hidden shadow-lg">
                        @if ($news->img)
                            <img src="{{ asset('storage/' . $news->img) }}" alt="{{ $news->title }}"
                                class="w-full h-auto object-cover">
                        @else
                            <img src="https://via.placeholder.com/1200x600?text=No+Image"
                                class="w-full h-auto object-cover">
                        @endif
                        <figcaption class="bg-gray-100 p-3 text-xs text-gray-500 italic text-center">
                            Ilustrasi: {{ $news->title }} (Sumber: {{ $news->user->username }})
                        </figcaption>
                    </figure>

                    <div class="prose prose-lg prose-red max-w-none text-gray-800 leading-loose font-serif">
                        {!! $news->body !!}
                    </div>

                    <div class="mt-10 pt-6 border-t border-gray-100">
                        <h4 class="text-sm font-bold text-gray-700 uppercase mb-3">Topik Terkait:</h4>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($news->topics as $topic)
                                <a href="#"
                                    class="px-4 py-1.5 bg-gray-100 text-gray-600 rounded-full text-sm font-medium hover:bg-red-50 hover:text-red-600 transition">
                                    #{{ $topic->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-12 bg-gray-50 p-6 rounded-xl border border-gray-100 flex items-center gap-4">
                        <img src="https://ui-avatars.com/api/?name={{ $news->user->username }}"
                            class="w-16 h-16 rounded-full">
                        <div>
                            <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Tentang Penulis</p>
                            <h3 class="text-lg font-bold text-gray-900">{{ $news->user->username }}</h3>
                            <p class="text-sm text-gray-600 mt-1">Jurnalis yang berfokus pada isu teknologi dan gaya hidup
                                digital.</p>
                            <a href="#" class="text-xs text-red-600 font-bold mt-2 inline-block hover:underline">Lihat
                                Artikel Lainnya &rarr;</a>
                        </div>
                    </div>

                    <div class="mt-16">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6 border-l-4 border-red-600 pl-4">Berita Terkait</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            {{-- @foreach ($relatedNews as $related)
                                <div class="group cursor-pointer">
                                    <div class="overflow-hidden rounded-lg mb-3 h-40">
                                        <img src="{{ $related->img ? asset('storage/' . $related->img) : 'https://via.placeholder.com/400' }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                    </div>
                                    <h4 class="font-bold text-gray-800 leading-snug group-hover:text-red-600">
                                        <a
                                            href="{{ route('news.show', $related->slug) }}">{{ Str::limit($related->title, 50) }}</a>
                                    </h4>
                                </div>
                            @endforeach --}}
                        </div>
                    </div>

                    <div class="mt-12">
                        @include('news.comment')

                    </div>

                </article>

                <aside class="lg:col-span-4 space-y-8">

                    <div class="bg-gray-100 rounded-xl p-6">
                        <form action="{{ route('news.index') }}" method="GET">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Cari Berita</label>
                            <div class="relative">
                                <input type="text" name="search" placeholder="Kata kunci..."
                                    class="w-full pl-4 pr-10 py-3 rounded-lg border-transparent focus:border-red-500 focus:bg-white focus:ring-0 text-sm transition">
                                <button type="submit" class="absolute right-2 top-2 text-gray-400 hover:text-red-600">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="sticky top-8">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
                                <span class="w-1 h-6 bg-red-600 rounded-full mr-3"></span>
                                Sedang Populer
                            </h3>

                            <div class="space-y-6">
                                @foreach ($popularNews as $index => $pop)
                                    <div class="flex items-start gap-4 group">
                                        <span
                                            class="text-3xl font-black text-gray-200 group-hover:text-red-100 transition leading-none -mt-1">{{ $index + 1 }}</span>
                                        <div>
                                            <h4
                                                class="text-sm font-bold text-gray-800 leading-snug group-hover:text-red-600 mb-1">
                                                <a href="{{ route('news.show', $pop->slug) }}">
                                                    {{ Str::limit($pop->title, 60) }}
                                                </a>
                                            </h4>
                                            <span class="text-xs text-gray-400">{{ $pop->views }} Pembaca</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div
                            class="mt-8 bg-gray-200 h-64 rounded-xl flex items-center justify-center text-gray-400 text-sm">
                            Space Iklan
                        </div>
                    </div>

                </aside>

            </div>
        </div>
    </div>

    <script>
        window.onscroll = function() {
            let winScroll = document.body.scrollTop || document.documentElement.scrollTop;
            let height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            let scrolled = (winScroll / height) * 100;
            document.getElementById("progress-bar").style.width = scrolled + "%";
        };
    </script>
@endsection
