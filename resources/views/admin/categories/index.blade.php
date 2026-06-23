@extends('layouts.admin')
@section('title', 'Manajemen Kategori')

@section('content')
<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">
    <div>
        <h1 class="text-xl font-medium text-gray-900">Kategori Dokumen</h1>
        <p class="text-sm text-gray-500 mt-0.5">Kelola kategori dokumen hukum</p>
    </div>
    <a href="{{ route('admin.kategori.create') }}"
       class="bg-blue-900 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        + Tambah Kategori
    </a>
</div>

@include('admin.categories._list', ['categories' => $categories])
@endsection
