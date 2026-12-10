@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="max-w-md mx-auto mt-10">
    <h1 class="text-2xl font-bold text-forest-700 mb-6">Masuk</h1>

    <form method="POST" action="{{ route('login') }}" class="bg-white rounded-2xl shadow p-6 space-y-4">
        @csrf

        <x-form.input name="email" label="Email" type="email" value="{{ old('email') }}" />
        <x-form.input name="password" label="Kata Sandi" type="password" />

        <label class="flex items-center gap-2 text-sm text-gray-600">
            <input type="checkbox" name="remember" class="rounded"> Ingat saya
        </label>

        <button type="submit"
                class="w-full bg-forest-700 text-white py-2 rounded-lg font-semibold hover:opacity-90">
            Masuk
        </button>

        <p class="text-sm text-center text-gray-500">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-summit font-medium">Daftar di sini</a>
        </p>
    </form>
</div>
@endsection
