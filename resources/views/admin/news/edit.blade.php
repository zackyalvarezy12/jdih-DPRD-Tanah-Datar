@extends('layouts.admin')
@section('title', 'Edit Berita')

@section('content')
<div class="max-w-3xl">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.berita.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-xl font-medium text-gray-900">Edit Berita</h1>
    </div>
    <form action="{{ route('admin.berita.update', $beritum) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('admin.news._form')
        <div class="flex gap-3 mt-6">
            <button type="submit"
                class="bg-blue-900 hover:bg-blue-800 text-white text-sm font-medium px-5 py-2.5 rounded-lg transition-colors">
                Perbarui Berita
            </button>
            <a href="{{ route('admin.berita.index') }}"
                class="text-sm text-gray-600 px-5 py-2.5 rounded-lg border border-gray-200 hover:bg-gray-50 transition-colors">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection