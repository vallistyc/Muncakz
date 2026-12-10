@extends('layouts.app')

@section('title', 'Daftar Akun')

@section('content')
<div class="max-w-md mx-auto mt-10">
    <h1 class="text-2xl font-bold text-forest-700 mb-6">Daftar Akun</h1>

    <form method="POST" action="{{ route('register') }}" class="bg-white rounded-2xl shadow p-6 space-y-4">
        @csrf

        <x-form.input name="name" label="Nama Lengkap" value="{{ old('name') }}" />
        <x-form.input name="email" label="Email" type="email" value="{{ old('email') }}" />
        <x-form.input name="phone" label="Nomor HP" type="tel" value="{{ old('phone') }}" />
        <x-form.input name="password" label="Kata Sandi" type="password" />
        <x-form.input name="password_confirmation" label="Konfirmasi Kata Sandi" type="password" />

        <button type="submit"
                class="w-full bg-forest-700 text-white py-2 rounded-lg font-semibold hover:opacity-90">
            Daftar
        </button>

        <p class="text-sm text-center text-gray-500">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-summit font-medium">Masuk di sini</a>
        </p>
    </form>
</div>
@endsection
