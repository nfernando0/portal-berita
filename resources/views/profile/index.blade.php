@extends('template.index')

@section('content')
    <div class="container mx-auto px-4 pb-12 max-w-6xl">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6 text-center mb-6">
                    <img src="{{ $user->avatar }}" alt="Avatar"
                        class="w-24 h-24 rounded-full mx-auto mb-4 object-cover border-4 border-gray-50">
                    <h2 class="text-lg font-bold text-gray-900">{{ $users->username }}</h2>
                    <p class="text-sm text-gray-500 mb-3">{{ $users->email }}</p>

                    @if ($user->is_premium)
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                            Member Premium
                        </span>
                    @else
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Member
                            Gratis</span>
                    @endif
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
                    <nav class="flex flex-col">
                        <a href="#"
                            class="flex items-center px-6 py-3 text-red-700 bg-red-50 font-medium border-l-4 border-red-600">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                                </path>
                            </svg>
                            Ringkasan
                        </a>
                        <a href="#"
                            class="flex items-center px-6 py-3 text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
                            </svg>
                            Berita Disimpan
                        </a>
                        <a href="#"
                            class="flex items-center px-6 py-3 text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z">
                                </path>
                            </svg>
                            Komentar Saya
                        </a>
                        <a href="#"
                            class="flex items-center px-6 py-3 text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z">
                                </path>
                            </svg>
                            Langganan & Tagihan
                        </a>
                        <a href="#"
                            class="flex items-center px-6 py-3 text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition border-t border-gray-100">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                </path>
                            </svg>
                            Keluar
                        </a>
                    </nav>
                </div>
            </div>

            <div class="lg:col-span-3 space-y-8">

                @if ($user->is_premium)
                    {
                    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6 relative overflow-hidden">
                        <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-red-50 rounded-full opacity-50"></div>

                        <div class="flex flex-col md:flex-row justify-between items-center relative z-10">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">Status Langganan</h3>
                                <p class="text-sm text-gray-600 mt-1">
                                    Paket saat ini: <span class="font-semibold text-red-600">{{ $user->plan_name }}</span>
                                </p>
                                <p class="text-xs text-gray-500 mt-1">Pembaruan otomatis pada {{ $user->next_billing }}</p>
                            </div>
                            <div class="mt-4 md:mt-0 flex space-x-3">
                                <button
                                    class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded text-sm font-medium hover:bg-gray-50">Ubah
                                    Paket</button>
                                <button
                                    class="px-4 py-2 bg-red-600 text-white rounded text-sm font-medium hover:bg-red-700 shadow-sm">Perpanjang</button>
                            </div>
                        </div>
                    </div>
                    }
                @endif

                <div>
                    <div class="flex justify-between items-end mb-4">
                        <h3 class="text-xl font-bold text-gray-900 border-l-4 border-red-600 pl-3">Berita saya</h3>
                        <a href="#" class="text-sm text-red-600 hover:underline font-medium">Lihat Semua</a>
                    </div>

                    <div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
                        @foreach ($bookmarks as $article)
                            <div
                                class="flex flex-col md:flex-row p-4 border-b border-gray-100 last:border-0 hover:bg-gray-50 transition group cursor-pointer">
                                <div
                                    class="w-full md:w-32 h-20 flex-shrink-0 overflow-hidden rounded bg-gray-200 mb-3 md:mb-0 md:mr-4">
                                    <img src="{{ asset('storage/' . $article->img) }}" alt="{{ $article->title }}"
                                        alt="News"
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center space-x-2 mb-1">
                                        @foreach ($article->categories->take(3) as $category)
                                            <span
                                                class="bg-red-100 text-red-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wide">
                                                {{ $category->name }}
                                            </span>
                                        @endforeach
                                        <span class="text-xs text-gray-400">&bull;</span>
                                        <span
                                            class="text-xs text-gray-500">{{ $article->created_at->translatedFormat('d F Y') }}</span>
                                    </div>
                                    <h4
                                        class="text-base font-bold text-gray-900 leading-tight group-hover:text-red-700 article-title">
                                        {{ Str::limit(strip_tags($article->body), 100) }}
                                    </h4>
                                    <div class="mt-2 flex space-x-3">
                                        <button class="text-xs text-gray-500 hover:text-red-600 flex items-center">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                </path>
                                            </svg>
                                            Hapus
                                        </button>
                                        <button class="text-xs text-gray-500 hover:text-blue-600 flex items-center">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z">
                                                </path>
                                            </svg>
                                            Bagikan
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h3 class="text-xl font-bold text-gray-900 border-l-4 border-red-600 pl-3 mb-4">Aktivitas Diskusi</h3>
                    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-0">
                        @foreach ($comments as $comment)
                            <div class="p-5 border-b border-gray-100 last:border-0">
                                <div class="flex justify-between items-start">
                                    <p class="text-xs font-semibold text-gray-400 mb-1">Mengomentari: <span
                                            class="text-red-600">{{ $comment->news->title }}</span></p>
                                    <span class="text-xs text-gray-400">{{ $comment->date }}</span>
                                </div>
                                <p
                                    class="text-gray-700 text-sm mt-1 italic bg-gray-50 p-3 rounded border-l-2 border-gray-300">
                                    "{{ $comment->body }}"
                                </p>
                                <div class="mt-2 text-right">
                                    <a href="{{ route('news.show', $news->slug) }}"
                                        class="text-xs font-medium text-blue-600 hover:underline">Lihat di
                                        artikel &rarr;</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-gray-50 rounded-lg p-6 border border-dashed border-gray-300">
                    <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wide mb-3">Topik Favorit Anda</h4>
                    <div class="flex flex-wrap gap-2">
                        <span
                            class="bg-white border border-gray-200 px-3 py-1 rounded-full text-sm text-gray-600 cursor-pointer hover:border-red-500 hover:text-red-600 transition">Politik</span>
                        <span
                            class="bg-white border border-gray-200 px-3 py-1 rounded-full text-sm text-gray-600 cursor-pointer hover:border-red-500 hover:text-red-600 transition">Ekonomi
                            Global</span>
                        <span
                            class="bg-white border border-red-500 px-3 py-1 rounded-full text-sm text-red-600 cursor-pointer shadow-sm">Teknologi</span>
                        <span
                            class="bg-white border border-gray-200 px-3 py-1 rounded-full text-sm text-gray-600 cursor-pointer hover:border-red-500 hover:text-red-600 transition">Olahraga</span>
                        <button class="text-xs text-gray-500 underline ml-2">+ Atur Preferensi</button>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
