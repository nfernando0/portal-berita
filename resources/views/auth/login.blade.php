<!doctype html>
<html>

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite('resources/css/app.css')
</head>

<body>
    <div class="w-full px-5 md:w-1/4 m-auto">
        <form action="{{ route('login.store') }}" id="login-form" class="mt-10" method="POST">
            @csrf

            <div id="alert-container"></div>
            <div class="sm:col-span-4">
                <label for="username" class="block text-sm/6 font-medium text-gray-900">Username</label>
                <div class="mt-2">
                    <input id="username" type="text" name="username" autocomplete="username"
                        class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6" />
                </div>
            </div>
            <div class="sm:col-span-4 mt-4">
                <label for="password" class="block text-sm/6 font-medium text-gray-900">Password</label>
                <div class="mt-2">
                    <input id="password" type="password" name="password" autocomplete="password"
                        class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6" />
                </div>
            </div>
            <button id="btn-login"
                class="bg-blue-500 hover:bg-blue-400 cursor-pointer text-white px-5 mt-2 rounded w-full">Submit</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
        crossorigin="anonymous"></script>

    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $('#login-form').submit(function(e) {
                e.preventDefault()

                let btn = $('#btn-login');
                let btnText = btn.text();
                btn.prop('disabled', true).text('Loading...');

                $.ajax({
                    url: "{{ route('login.store') }}",
                    type: "POST",
                    data: $(this).serialize(),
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
                });
            })
        })
    </script>
</body>

</html>
