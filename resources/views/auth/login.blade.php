@extends('layouts.app')
@section('title','Masuk')
@section('content')
<div class="mx-auto max-w-md py-4 sm:py-8">
    <div class="mb-6 text-center">
        <span class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-forest-700 text-white shadow-lg shadow-forest-700/15">
            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                <path d="m3 19 6.2-10 3.1 4.7 2.2-3.1L21 19H3Z" fill="currentColor" stroke="none"/>
            </svg>
        </span>
        <p class="app-eyebrow mb-2">Selamat datang kembali</p>
        <h1 class="app-page-title">Masuk</h1>
        <p class="mt-2 text-sm text-gray-500">Lanjutkan rencana perjalanan mendakimu.</p>
    </div>
    <form method="POST" action="{{ route('login') }}" class="app-card space-y-5 p-5 sm:p-7">@csrf
        <x-form.input name="email" label="Email" type="email" value="{{ old('email') }}" />
        <x-form.input name="password" label="Kata Sandi" type="password" />
        <label class="flex min-h-11 items-center gap-2 text-sm font-medium text-gray-600"><input type="checkbox" name="remember" class="rounded"> Ingat saya</label>
        <button type="submit" class="min-h-12 w-full rounded-xl bg-forest-700 font-bold text-white shadow-sm transition hover:bg-forest-800">Masuk</button>
        <p class="text-center text-sm text-gray-500">Belum punya akun? <a href="{{ route('register') }}" class="font-bold text-summit hover:text-orange-700">Daftar di sini</a></p>
    </form>
</div>
@endsection
