<div class="max-w-4xl mx-auto mt-12 bg-gray-50 rounded-xl p-6 md:p-8 border border-gray-100">

    <div class="flex items-center justify-between mb-6">
        <h3 class="text-xl font-bold text-gray-800">
            Diskusi ({{ $news->comments->count() }})
        </h3>
    </div>

    @auth
        <form action="{{ route('comments.store', $news->id) }}" method="POST" class="mb-10">
            @csrf
            <div class="flex items-start space-x-4">
                <div class="flex-shrink-0">
                    <img class="w-10 h-10 rounded-full border border-gray-200"
                        src="https://ui-avatars.com/api/?name={{ Auth::user()->username }}&background=random" alt="Avatar">
                </div>

                <div class="flex-1">
                    <textarea name="body" rows="3"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-red-500 focus:border-red-500 transition resize-none text-sm text-gray-700"
                        placeholder="Tulis pendapat Anda tentang berita ini..." required></textarea>

                    <div class="mt-2 flex justify-end">
                        <button type="submit"
                            class="px-6 py-2 bg-red-600 text-white text-sm font-bold rounded-lg hover:bg-red-700 transition shadow-sm">
                            Kirim Komentar
                        </button>
                    </div>
                </div>
            </div>
        </form>
    @else
        <div class="bg-blue-50 border border-blue-100 rounded-lg p-6 text-center mb-10">
            <p class="text-blue-800 mb-3 font-medium">Ingin bergabung dalam diskusi?</p>
            <a href="{{ route('login') }}"
                class="inline-block px-6 py-2 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 transition">
                Login untuk Berkomentar
            </a>
        </div>
    @endauth

    <div class="space-y-6">
        @forelse($news->comments as $comment)
            <div class="flex space-x-4 group">
                <div class="flex-shrink-0">
                    <img class="w-10 h-10 rounded-full"
                        src="https://ui-avatars.com/api/?name={{ $comment->user->username }}&background=random"
                        alt="{{ $comment->user->username }}">
                </div>

                <div class="flex-1 bg-white p-4 rounded-lg border border-gray-100 shadow-sm relative">
                    <div class="flex items-center justify-between mb-2">
                        <div>
                            <span class="font-bold text-gray-900 text-sm block">{{ $comment->user->username }}</span>
                            <span class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>

                        @if (Auth::id() === $comment->user_id)
                            <form action="{{ route('comments.destroy', $comment->id) }}" method="POST"
                                onsubmit="return confirm('Hapus komentar ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-gray-400 hover:text-red-600 transition p-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                        </path>
                                    </svg>
                                </button>
                            </form>
                        @endif
                    </div>

                    <p class="text-gray-700 text-sm leading-relaxed">
                        {{ $comment->body }}
                    </p>
                </div>
            </div>
        @empty
            <div class="text-center py-8">
                <div class="inline-block p-3 rounded-full bg-gray-100 text-gray-400 mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                        </path>
                    </svg>
                </div>
                <p class="text-gray-500 text-sm">Belum ada komentar. Jadilah yang pertama!</p>
            </div>
        @endforelse
    </div>
</div>
