@extends('layouts.app')
@section('title', 'Edit Gunung')
@section('content')
<div class="max-w-lg mx-auto">
    <h1 class="text-xl font-bold text-forest-700 mb-4">Edit: {{ $mountain->name }}</h1>
    <form method="POST" action="{{ route('pengelola.mountains.update', $mountain) }}"
          class="bg-white rounded-2xl shadow p-6 space-y-4">
        @csrf @method('PUT')
        @include('pengelola.mountains._form')
        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-forest-700 text-white px-5 py-2 rounded-lg font-semibold hover:opacity-90">Update</button>
            <a href="{{ route('pengelola.mountains.index') }}" class="px-5 py-2 text-gray-500 hover:underline">Batal</a>
        </div>
    </form>
</div>
@endsection
