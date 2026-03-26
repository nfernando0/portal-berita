@extends('Dashboard.template.index')

@section('content.admin')
    <style>
        trix-toolbar [data-trix-button-group="file-tools"] {
            display: none;
        }
    </style>
    <form action="{{ route('news.store') }}" class="mt-10" id="news-form" enctype="multipart/form-data">
        @csrf
        <div x-data="imagePreview()">
            <label class="block text-sm font-medium text-gray-700 mb-2">
                Gambar Unggulan (Thumbnail)
            </label>

            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md relative hover:bg-gray-50 transition"
                :class="{ 'border-blue-400 bg-blue-50': isDragging }" @dragover.prevent="isDragging = true"
                @dragleave.prevent="isDragging = false" @drop.prevent="handleDrop($event)">

                <div x-show="!imageUrl" class="space-y-1 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                        <path
                            d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-8m32-8l-3-9a2 2 0 00-1.79-1.11h-5.38a2 2 0 00-1.85 1.24l-1.98 5.93m-6.04 2.83l-1.98-5.93a2 2 0 00-1.85-1.24H5.38a2 2 0 00-1.79 1.11L1.5 24h45zM2 36v-8m44 8v-8M24 18v-5m0 0v-5m0 5h5m-5 0H19"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                    </svg>
                    <div class="flex text-sm text-gray-600 justify-center">
                        <label for="thumbnail"
                            class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500 px-2">
                            <span>Upload gambar</span>
                            <input id="thumbnail" name="img" type="file" class="sr-only" @change="fileChosen">
                        </label>
                        <p class="pl-1">atau drag ke sini</p>
                    </div>
                    <p class="text-xs text-gray-500">PNG, JPG, GIF up to 2MB</p>
                </div>

                <div x-show="imageUrl" class="text-center relative w-full" style="display: none;">
                    <img :src="imageUrl" class="mx-auto h-64 object-cover rounded-md shadow-sm" alt="Preview">

                    <div class="mt-4 flex justify-center gap-2">
                        <button type="button" @click="removeImage"
                            class="bg-red-100 text-red-700 px-3 py-1 rounded text-sm hover:bg-red-200 transition">
                            Hapus Gambar
                        </button>
                        <label for="thumbnail"
                            class="cursor-pointer bg-blue-100 text-blue-700 px-3 py-1 rounded text-sm hover:bg-blue-200 transition">
                            Ganti
                        </label>
                    </div>
                </div>

            </div>
            @error('thumbnail')
                <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
            @enderror
        </div>
        <div class="sm:col-span-4 mt-3">
            <label for="title" class="block text-sm/6 font-medium text-gray-900">Title</label>
            <div class="mt-2">
                <input id="title" type="text" name="title" autocomplete="title"
                    class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6" />
            </div>
        </div>
        <div class="sm:col-span-4 mt-3">
            <label for="slug" class="block text-sm/6 font-medium text-gray-900">Slug</label>
            <div class="mt-2">
                <input id="slug" type="text" name="slug" autocomplete="slug"
                    class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6" />
            </div>
        </div>
        <div x-data="categoryMultiSelect()" class="relativemt-3 mt-3">
            <label class="block text-sm/6 font-medium text-gray-900">Kategori (Bisa pilih lebih dari 1)</label>

            <div @click="open = !open" @click.away="open = false"
                class="min-h-[42px] p-1.5 bg-white border border-gray-300 rounded-md shadow-sm cursor-pointer focus-within:ring-2 focus-within:ring-blue-500 focus-within:border-blue-500 flex flex-wrap gap-2 items-center relative">

                <span x-show="selected.length === 0" class="text-gray-400 text-sm px-2">Pilih kategori...</span>

                <template x-for="itemId in selected" :key="itemId">
                    <div class="bg-blue-100 text-blue-800 text-sm font-medium px-2.5 py-1 rounded inline-flex items-center">
                        <span x-text="options.find(o => o.id == itemId).name"></span>
                        <button type="button" @click.stop="remove(itemId)"
                            class="ml-1.5 text-blue-600 hover:text-blue-800 focus:outline-none">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    </div>
                </template>

                <div class="absolute right-2 top-1/2 transform -translate-y-1/2 pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                        fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M10 3a1 1 0 01.707.293l3 3a1 1 0 01-1.414 1.414L10 5.414 7.707 7.707a1 1 0 01-1.414-1.414l3-3A1 1 0 0110 3zm-3.707 9.293a1 1 0 011.414 0L10 14.586l2.293-2.293a1 1 0 011.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
            </div>

            <div x-show="open" x-transition
                class="absolute z-10 mt-1 w-full bg-white shadow-lg max-h-60 rounded-md py-1 text-base ring-1 ring-black ring-opacity-5 overflow-auto focus:outline-none sm:text-sm"
                style="display: none;">
                <template x-for="option in options" :key="option.id">
                    <div @click="toggle(option.id)"
                        class="cursor-pointer select-none relative py-2 pl-3 pr-9 hover:bg-blue-50"
                        :class="{
                            'bg-blue-50 text-blue-900 font-semibold': selected.includes(option.id),
                            'text-gray-900': !
                                selected.includes(option.id)
                        }">
                        <span x-text="option.name" class="block truncate"></span>

                        <span x-show="selected.includes(option.id)"
                            class="absolute inset-y-0 right-0 flex items-center pr-4 text-blue-600">
                            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-6-6a1 1 0 011.414-1.414L9 13.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                        </span>
                    </div>
                </template>
            </div>

            <template x-for="itemId in selected" :key="itemId">
                <input type="hidden" name="categories[]" :value="itemId">
            </template>

            @error('categories')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>
        <div class="mt-3">
            <label for="body" class="block text-sm/6 font-medium text-gray-900">Berita</label>
            <input id="body" type="hidden" name="body">
            <trix-editor input="body"></trix-editor>
        </div>

        <div class="mt-3">
            <label class="block text-gray-700 text-sm font-bold mb-1">
                Topik / Tags
                <span class="text-gray-400 font-normal text-xs">(Pisahkan dengan koma)</span>
            </label>
            <input type="text" name="topics" value="{{ old('topics') }}"
                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Contoh: Politik, Pemilu 2024, Korupsi, Viral">
            <p class="text-xs text-gray-500 mt-1">Topik membantu berita Anda lebih mudah ditemukan di pencarian.</p>
        </div>
        <button id="btn-news" class="bg-blue-500 hover:bg-blue-400 cursor-pointer text-white mt-3 px-10 rounded"
            type="submit">Submit</button>
    </form>

    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
        crossorigin="anonymous"></script>
    <script>
        function categoryMultiSelect() {
            return {
                open: false,
                // Mengambil data kategori dari PHP (View Composer) dan mengubahnya jadi array JS
                // Pastikan variabel $categories tersedia di view ini
                options: @json($categories),
                selected: [], // Array untuk menampung ID kategori yang dipilih

                // Fungsi untuk menambah/menghapus pilihan saat diklik
                toggle(id) {
                    if (this.selected.includes(id)) {
                        this.selected = this.selected.filter(item => item !== id);
                    } else {
                        this.selected.push(id);
                    }
                },
                // Fungsi untuk tombol X kecil di tags
                remove(id) {
                    this.selected = this.selected.filter(item => item !== id);
                }
            }
        }

        document.addEventListener('trix-file-accept', function(e) {
            e.preventDefault();
        })

        function imagePreview() {
            return {
                imageUrl: null,
                isDragging: false,

                // Method 1: Saat user klik tombol Upload
                fileChosen(event) {
                    this.fileToDataUrl(event.target.files[0]);
                },

                // Method 2: Saat user Drag & Drop file
                handleDrop(event) {
                    this.isDragging = false;
                    const files = event.dataTransfer.files;
                    if (files.length > 0) {
                        this.fileToDataUrl(files[0]);

                        // Kita perlu memasukkan file drop ke dalam input 'thumbnail'
                        // agar terkirim ke server saat submit form
                        document.getElementById('thumbnail').files = files;
                    }
                },

                // Fungsi helper untuk mengubah File menjadi URL Preview
                fileToDataUrl(file) {
                    if (!file) return;

                    // Validasi sederhana agar hanya gambar yang diproses
                    if (file.type.indexOf('image/') === -1) return;

                    let reader = new FileReader();
                    reader.readAsDataURL(file);
                    reader.onload = e => {
                        this.imageUrl = e.target.result;
                    };
                },

                // Reset preview
                removeImage() {
                    this.imageUrl = null;
                    document.getElementById('thumbnail').value = ''; // Reset input file value
                }
            }
        }
        $(document).ready(function() {
            $('#news-form').submit(function(e) {
                e.preventDefault();
                let btn = $('#btn-news');
                let btnText = btn.text();
                let formData = new FormData(this);
                $.ajax({
                    url: "{{ route('news.store') }}",
                    type: "POST",
                    data: formData,
                    contentType: false, // WAJIB untuk upload file
                    processData: false,
                    success: function(response) {
                        if (response.status === 'success') {
                            $('#alert-container').html(
                                `<div class="alert alert-success">${response.message}</div>`
                            );
                            // Redirect halaman
                            window.location.href = response.redirect;
                        }
                        if (response.status === 'failed') {
                            // 1. Tampilkan pesan (Gunakan alert-danger untuk warna merah)
                            $('#alert-container').html(
                                `<div class="alert alert-danger bg-red-500 text-white p-2">${response.message}</div>`
                            );


                            // 2. Timer: Tunggu 3 detik (3000ms), lalu hilangkan pelan-pelan
                            setTimeout(function() {
                                $('#alert-container .alert').fadeOut('slow',
                                    function() {
                                        $(this)
                                            .remove(); // Hapus elemen dari HTML setelah hilang
                                        btn.prop('disabled', false).text('Submit');
                                        $('#login-form')[0].reset();
                                    });


                            }, 3000);
                        }
                    },
                    error: function(xhr) {
                        btn.prop('disabled', false).text(btnText);

                        if (xhr.status === 422) { // Error Validasi Laravel
                            let errors = xhr.responseJSON.errors;

                            btn.prop('disabled', false).text('Submit');
                            // Loop error dan tampilkan di bawah input masing-masing
                            $.each(errors, function(key, value) {
                                $('#' + key).addClass(
                                    'is-invalid'); // Tambah border merah
                                $('.error-' + key).text(value[
                                    0]); // Tampilkan pesan teks
                            });
                        } else {
                            $('#alert-container').html(
                                '<div class="alert alert-danger">Terjadi kesalahan pada server.</div>'
                            );
                        }
                    }
                })
            })

            $('#title').on('blur', function() {

                let title = $(this).val();

                // Logika convert ke slug
                let slug = title.toLowerCase()
                    .trim()
                    .replace(/[^\w\s-]/g, '') // Hapus karakter aneh (selain huruf, angka, spasi, dash)
                    .replace(/[\s_-]+/g, '-') // Ganti spasi atau underscore dengan dash (-)
                    .replace(/^-+|-+$/g, ''); // Hapus dash di awal atau akhir string

                // Masukkan hasil ke kolom slug
                $('#slug').val(slug);
            });
        })
    </script>
@endsection
