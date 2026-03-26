@extends('template.index')

@section('content')
    <div class="container mx-auto px-4 py-12">

        @if (request('search'))
            <div class="mb-8">
                <p class="text-gray-600 text-lg">
                    Menampilkan hasil pencarian untuk:
                    <span class="font-bold text-gray-900">"{{ request('search') }}"</span>
                </p>
                <a href="{{ route('home') }}" class="text-red-600 text-sm hover:underline flex items-center mt-1">
                    &larr; Kembali ke semua berita
                </a>
            </div>
        @else
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold text-gray-800 mb-4">Berita Terkini</h1>
                <p class="text-gray-600">Update informasi terbaru dan terpercaya untuk Anda</p>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

            <div class="lg:col-span-2">
                @forelse($news as $item)
                    <article
                        class="group flex flex-col md:flex-row bg-white border border-gray-100 shadow-sm rounded-lg overflow-hidden hover:shadow-md transition-all duration-300 mb-6">

                        <div class="w-full md:w-1/3 relative overflow-hidden h-48 md:h-auto">
                            <a href="{{ route('news.show', $item->slug) }}">
                                @if ($item->img)
                                    <img src="{{ asset('storage/' . $item->img) }}" alt="{{ $item->title }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-400">
                                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                    </div>
                                @endif
                            </a>
                            <div class="absolute top-3 left-3 flex flex-wrap gap-1">
                                @foreach ($item->categories->take(3) as $category)
                                    <span
                                        class="bg-red-600 text-white text-[10px] font-bold px-2 py-1 uppercase tracking-wider rounded-sm shadow-sm">
                                        {{ $category->name }}
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        <div class="w-full md:w-2/3 p-5 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center text-xs text-gray-500 mb-2 space-x-2">
                                    <span class="font-medium text-gray-900">{{ $item->user->username ?? 'Redaksi' }}</span>
                                    <span>&bull;</span>
                                    <time>{{ $item->created_at->translatedFormat('d F Y') }}</time>
                                </div>

                                <h3
                                    class="text-xl font-bold text-gray-900 mb-2 leading-snug group-hover:text-red-700 transition-colors">
                                    <a href="{{ route('news.show', $item->slug) }}">
                                        {{ $item->title }}
                                    </a>
                                </h3>

                                <p class="text-gray-600 text-sm line-clamp-2 md:line-clamp-3 mb-4">
                                    {{ Str::limit(strip_tags($item->body), 130) }}
                                </p>
                            </div>

                            <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-100">
                                <a href="{{ route('news.show', $item->slug) }}"
                                    class="text-xs font-bold text-red-600 uppercase tracking-wide hover:underline">
                                    Baca Selengkapnya
                                </a>
                                <form action="{{ route('news.bookmark', $item->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="group/btn relative">
                                        @if ($item->isBookmarked())
                                            <svg class="w-6 h-6 text-red-600 fill-current hover:scale-110 transition-transform"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                                            </svg>
                                            <span
                                                class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 px-2 py-1 text-xs text-white bg-gray-800 rounded opacity-0 group-hover/btn:opacity-100 transition-opacity whitespace-nowrap">
                                                Hapus Bookmark
                                            </span>
                                        @else
                                            <svg class="w-6 h-6 text-gray-400 hover:text-red-500 hover:fill-red-50 transition-colors"
                                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
                                            </svg>
                                            <span
                                                class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 px-2 py-1 text-xs text-white bg-gray-800 rounded opacity-0 group-hover/btn:opacity-100 transition-opacity whitespace-nowrap">
                                                Baca Nanti
                                            </span>
                                        @endif
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @empty
                    <div
                        class="col-span-1 lg:col-span-2 text-center py-16 bg-gray-50 rounded-xl border border-dashed border-gray-300">
                        <div class="mb-4 text-gray-300">
                            <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>

                        @if (request('search'))
                            <h3 class="text-lg font-bold text-gray-900">Tidak ada hasil ditemukan</h3>
                            <p class="text-gray-500 mb-6">Pencarian untuk <span
                                    class="font-bold">"{{ request('search') }}"</span> tidak cocok dengan berita manapun.
                            </p>
                            <a href="{{ route('news.index') }}"
                                class="inline-block px-6 py-2 bg-red-600 text-white font-bold rounded-lg hover:bg-red-700 transition">
                                Reset Pencarian
                            </a>
                        @else
                            <h3 class="text-lg font-bold text-gray-900">Belum ada berita</h3>
                            <p class="text-gray-500">Silakan cek kembali nanti.</p>
                        @endif
                    </div>
                @endforelse

                <div class="mt-8">
                    {{ $news->links() }}
                </div>
            </div>

            <div class="lg:col-span-1 relative">
                <div class="sticky top-24 space-y-8">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <h3 class="text-lg font-bold text-gray-800 border-l-4 border-red-600 pl-3 mb-6">
                            Sedang Populer
                        </h3>

                        <div class="space-y-6">
                            @foreach ($popularNews ?? [] as $index => $pop)
                                <article class="group flex gap-4 items-start cursor-pointer">
                                    <span
                                        class="text-4xl font-black text-gray-200 group-hover:text-red-100 transition-colors -mt-2 leading-none">
                                        {{ $index + 1 }}
                                    </span>

                                    <div class="flex-1">
                                        <h4
                                            class="text-sm font-bold text-gray-800 group-hover:text-red-600 leading-snug mb-1 transition-colors">
                                            <a href="{{ route('news.show', $pop->slug) }}">
                                                {{ Str::limit($pop->title, 55) }}
                                            </a>
                                        </h4>
                                        <div class="flex items-center text-xs text-gray-400 gap-2">
                                            <span class="flex items-center">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                    </path>
                                                </svg>
                                                {{ number_format($pop->views ?? 0) }}
                                            </span>
                                            <span>&bull;</span>
                                            <span>{{ $pop->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                </article>
                            @endforeach

                            @if (empty($popularNews))
                                <p class="text-sm text-gray-400 text-center py-4">Belum ada data populer.</p>
                            @endif
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded-xl border border-gray-200 p-6">
                        <h3 class="text-sm font-bold text-gray-600 uppercase tracking-wider mb-4">Topik Hangat</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($topics as $topic)
                                <a href="#"
                                    class="text-xs px-3 py-1 bg-white border border-gray-300 rounded-full hover:border-red-500 hover:text-red-600 transition">{{ $topic->name }}</a>
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <script>
        async function toggleBookmark(button, newsId) {
            // Ambil elemen icon berdasarkan ID unik
            const iconFilled = document.getElementById(`icon-filled-${newsId}`);
            const iconOutline = document.getElementById(`icon-outline-${newsId}`);
            const tooltip = document.getElementById(`tooltip-${newsId}`);

            try {
                // Kirim Request ke Laravel
                const response = await fetch(`/news/${newsId}/bookmark`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        // Ambil CSRF Token dari meta tag head laravel
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                            'content')
                    },
                    body: JSON.stringify({})
                });

                // Cek jika user belum login (Biasanya return 401)
                if (response.status === 401) {
                    alert("Silakan login terlebih dahulu untuk menyimpan berita.");
                    window.location.href = '/login'; // Redirect ke login
                    return;
                }

                const data = await response.json();

                if (data.status === 'success') {
                    // UPDATE TAMPILAN SECARA REALTIME
                    if (data.bookmarked) {
                        // Jika status sekarang "Disimpan"
                        iconFilled.classList.remove('hidden'); // Munculkan icon merah
                        iconOutline.classList.add('hidden'); // Sembunyikan icon abu
                        tooltip.innerText = "Hapus Bookmark";

                        // Efek animasi kecil
                        iconFilled.classList.add('scale-110');
                        setTimeout(() => iconFilled.classList.remove('scale-110'), 200);
                    } else {
                        // Jika status sekarang "Dihapus"
                        iconFilled.classList.add('hidden'); // Sembunyikan icon merah
                        iconOutline.classList.remove('hidden'); // Munculkan icon abu
                        tooltip.innerText = "Baca Nanti";
                    }
                }

            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan koneksi.');
            }
        }
    </script>
@endsection
