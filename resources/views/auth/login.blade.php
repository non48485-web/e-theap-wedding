@extends('layouts.app')

@section('title', 'Admin Sign In • E-Theap')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-[#FCF9F4] px-4 py-12">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl border border-amber-200/80 p-8 space-y-6">
        <div class="text-center space-y-2">
            <a href="{{ route('home') }}" class="inline-flex w-12 h-12 rounded-2xl khmer-gold-gradient items-center justify-center text-white font-moul text-lg shadow">ធ</a>
            <h1 class="text-2xl font-bold text-[#5E111B]">{{ __('admin.sign_in') }}</h1>
            <p class="text-xs text-stone-500">E-Theap Digital E-Invitation Studio</p>
        </div>

        @if ($errors->any())
            <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs text-rose-800">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold text-stone-700 mb-1.5">{{ __('admin.email') }}</label>
                <input id="email" name="email" type="email" value="{{ old('email', 'admin@etheap.test') }}" required autofocus
                       class="w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-stone-700 mb-1.5">{{ __('admin.password') }}</label>
                <input id="password" name="password" type="password" required
                       class="w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
            </div>

            <label class="flex items-center gap-2 text-xs text-stone-600 cursor-pointer">
                <input type="checkbox" name="remember" class="rounded border-stone-300 text-amber-600 focus:ring-amber-500">
                <span>{{ __('admin.remember') }}</span>
            </label>

            <button type="submit"
                    class="w-full py-3 rounded-xl bg-[#6B0F1A] hover:bg-[#520A13] text-amber-100 font-semibold text-sm shadow transition">
                {{ __('admin.login') }}
            </button>
        </form>

        <div class="rounded-2xl bg-amber-50 border border-amber-200/80 p-3.5 text-xs text-amber-950 space-y-1">
            <p class="font-semibold">Seeded Admin Account:</p>
            <p>Email: <span class="font-mono">admin@etheap.test</span> • Password: <span class="font-mono">password</span></p>
        </div>

        <div class="text-center">
            <a href="{{ route('home') }}" class="text-xs text-stone-500 hover:text-[#6B0F1A]">← Back to Landing Page</a>
        </div>
    </div>
</div>
@endsection
