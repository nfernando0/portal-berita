@extends('Dashboard.template.index')

@section('content.admin')
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Welcome to Your Dashboard!</h1>
    <a href="{{ route('dashboard-news.create') }}"
        class="bg-blue-500 hover:bg-blue-400 text-white px-5 cursor-pointer py-2 rounded">Tambah Berita</a>
@endsection
