@extends('Dashboard.template.index')

@section('content.admin')
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Welcome to Your Dashboard!</h1>
    <a href="{{ route('dashboard-category.create') }}"
        class="bg-blue-500 hover:bg-blue-400 text-white px-5 cursor-pointer py-2 rounded">Tambah Category</a>

    <div class="container py-8">
        <div class="bg-white p-6 rounded-lg shadow-lg overflow-hidden">
            <table id="categoryTable" class="w-full text-left text-sm text-gray-500" style="width:100%">
                <thead class="bg-gray-100 text-xs uppercase text-gray-700">
                    <tr>
                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Description</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>


    <!-- Load Library (Jika belum ada di Layout Utama) -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/c ss/dataTables.tailwindcss.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.tailwindcss.js"></script>
    <script>
        $(document).ready(function() {

            $('#categoryTable').DataTable({
                ajax: "{{ route('category.datatable') }}", // URL Route Anda
                processing: true,
                responsive: true,
                columns: [{
                        // Kolom Nomor Urut Otomatis
                        data: null,
                        searchable: false,
                        orderable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'name',
                        name: 'name',
                        render: function(data) {
                            return `<span class="font-bold text-gray-800">${data}</span>`;
                        }
                    },
                    {
                        data: 'desc', // Pastikan nama kolom di DB adalah 'desc'
                        name: 'desc',
                        render: function(data) {
                            // Jika deskripsi kosong, tampilkan strip (-)
                            // Batasi teks jika terlalu panjang (opsional)
                            if (!data) return '-';
                            return data.length > 50 ? data.substr(0, 50) + '...' : data;
                        }
                    },
                    {
                        data: 'id',
                        orderable: false,
                        className: 'text-center',
                        render: function(data, type, row) {
                            // Ganti URL edit/delete sesuai route Anda
                            return `
                            <div class="flex justify-center space-x-2">
                                <a href="/dashboard/category/${data}/edit" class="text-yellow-600 hover:text-yellow-800 font-medium">
                                    Edit
                                </a>
                                <button onclick="deleteCategory(${data})" class="text-red-600 hover:text-red-800 font-medium">
                                    Hapus
                                </button>
                            </div>
                        `;
                        }
                    }
                ],
                // Konfigurasi Bahasa Indonesia (Opsional)
                language: {
                    "emptyTable": "Tidak ada data yang tersedia pada tabel ini",
                    "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                    "infoEmpty": "Menampilkan 0 sampai 0 dari 0 entri",
                    "infoFiltered": "(disaring dari _MAX_ entri keseluruhan)",
                    "lengthMenu": "Tampilkan _MENU_ entri",
                    "loadingRecords": "Sedang memuat...",
                    "processing": "Sedang memproses...",
                    "search": "Cari:",
                    "zeroRecords": "Tidak ditemukan data yang sesuai",
                    "paginate": {
                        "first": "Pertama",
                        "last": "Terakhir",
                        "next": "Selanjutnya",
                        "previous": "Sebelumnya"
                    },
                }
            });
        });

        // Fungsi Delete Dummy
        function deleteCategory(id) {
            // Konfirmasi browser standar
            if (confirm("Apakah Anda yakin ingin menghapus kategori ini?")) {

                $.ajax({
                    url: '/dashboard/category/' + id, // Pastikan URL sesuai route
                    type: 'DELETE',
                    headers: {
                        // Wajib untuk Laravel Ajax DELETE
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function() {
                        // Opsional: Ubah kursor jadi loading
                        $('body').css('cursor', 'wait');
                    },
                    success: function(response) {
                        // 1. Tampilkan pesan sukses
                        alert(response.message);

                        // 2. Reload DataTable otomatis tanpa refresh halaman
                        $('#categoryTable').DataTable().ajax.reload();
                    },
                    error: function(xhr) {
                        // Handle error jika gagal (misal: foreign key violation)
                        let errorMessage = xhr.responseJSON ? xhr.responseJSON.message : 'Gagal menghapus data';
                        alert(errorMessage);
                    },
                    complete: function() {
                        $('body').css('cursor', 'default');
                    }
                });
            }
        }
    </script>
@endsection
