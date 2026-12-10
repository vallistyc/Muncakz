@extends('layouts.app')
@section('title','Daftar Akun')
@section('content')
<div class="mx-auto max-w-md py-4 sm:py-8">
    <div class="mb-6 text-center">
        <p class="app-eyebrow mb-2">Bergabung bersama kami</p>
        <h1 class="app-page-title">Buat akun pendaki</h1>
        <p class="mt-2 text-sm text-gray-500">Simpan booking dan persiapkan perjalananmu dalam satu tempat.</p>
    </div>
    <form method="POST" action="{{ route('register') }}" class="app-card space-y-5 p-5 sm:p-7">@csrf
        <x-form.input name="name" label="Nama Lengkap" value="{{ old('name') }}" />
        <x-form.input name="email" label="Email" type="email" value="{{ old('email') }}" />
        <x-form.input name="phone" label="Nomor HP" type="tel" value="{{ old('phone') }}" />
        <x-form.input name="password" label="Kata Sandi" type="password" />
        <x-form.input name="password_confirmation" label="Konfirmasi Kata Sandi" type="password" />
        <button type="submit" class="min-h-12 w-full rounded-xl bg-forest-700 font-bold text-white shadow-sm transition hover:bg-forest-800">Buat Akun</button>
        <p class="text-center text-sm text-gray-500">Sudah punya akun? <a href="{{ route('login') }}" class="font-bold text-summit hover:text-orange-700">Masuk di sini</a></p>
    </form>
</div>
@endsection
