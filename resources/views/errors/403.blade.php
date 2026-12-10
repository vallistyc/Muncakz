@extends('layouts.app')

@section('title', '403 Akses Ditolak')

@section('content')
<div class="max-w-md mx-auto text-center mt-20">
    <h1 class="text-6xl font-bold text-summit mb-4">403</h1>
    <p class="text-gray-600 text-lg mb-6">Anda tidak memiliki akses ke halaman ini.</p>
    @auth
        @if(auth()->user()->hasRole('pengelola'))
            <a href="{{ route('pengelola.dashboard') }}"
               class="inline-block bg-forest-700 text-white px-5 py-2 rounded-lg font-semibold hover:opacity-90">
                Kembali ke Dashboard
            </a>
        @else
            <a href="{{ route('pendaki.dashboard') }}"
               class="inline-block bg-forest-700 text-white px-5 py-2 rounded-lg font-semibold hover:opacity-90">
                Kembali ke Dashboard
            </a>
        @endif
    @else
        <a href="{{ route('home') }}"
           class="inline-block bg-forest-700 text-white px-5 py-2 rounded-lg font-semibold hover:opacity-90">
            Kembali ke Beranda
        </a>
    @endauth
</div>
@endsection
