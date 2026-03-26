<!doctype html>
<html>

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @vite('resources/css/app.css')
</head>

<body>
    <div class="w-full px-5 md:w-1/4 m-auto">
        <form action="{{ route('register.store') }}" id="register-form" method="POST">
            @csrf
            <div class="sm:col-span-4">
                <label for="username" class="block text-sm/6 font-medium text-gray-900">Username</label>
                <div class="mt-2">
                    <input id="username" type="text" name="username" autocomplete="username"
                        class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6" />
                </div>
            </div>
            <div class="sm:col-span-4 mt-4">
                <label for="email" class="block text-sm/6 font-medium text-gray-900">Email</label>
                <div class="mt-2">
                    <input id="email" type="email" name="email" autocomplete="email"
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
            <button id="btn-register"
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

            $('#register-form').submit(function(e) {
                e.preventDefault()

                let btn = $('#btn-register');
                let btnText = btn.text();
                btn.prop('disabled', true).text('Loading...');

                $.ajax({
                    url: "{{ route('register.store') }}",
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
                    },
                    error: function(xhr) {
                        btn.prop('disabled', false).text(btnText);

                        if (xhr.status === 422) { // Error Validasi Laravel
                            let errors = xhr.responseJSON.errors;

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
