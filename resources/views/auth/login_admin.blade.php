@extends('layouts.app')

@section('title', 'Login Admin - Reo Club Coffee')

@section('content')
<div class="min-h-screen flex items-center justify-center p-6 bg-gradient-to-br from-zinc-900 via-neutral-900 to-black">
    <div class="wf-box w-full max-w-md p-8 flex flex-col items-center text-center shadow-2xl border-zinc-800 bg-zinc-900/90 backdrop-blur-xl">
        
        <!-- Logo -->
        <div class="w-20 h-20 rounded-2xl overflow-hidden mb-4 shadow-glow border border-zinc-700 bg-black flex items-center justify-center p-2">
            <img src="{{ asset('images/logo.png') }}" alt="Reo Club Coffee" class="w-full h-full object-contain">
        </div>

        <h1 class="text-xl font-extrabold text-white">Sistem Kasir POS</h1>
        <p class="text-xs text-orange-400 font-semibold tracking-wider uppercase mt-1 mb-6">Portal Pemilik & Manajemen</p>

        @if($errors->any())
            <div class="w-full bg-red-500/10 border border-red-500/50 text-red-400 text-xs p-3 rounded-lg mb-4 font-medium text-left">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.admin') }}" method="POST" class="w-full max-w-xs flex flex-col space-y-3.5">
            @csrf
            <div>
                <input type="text" name="username" value="{{ old('username') }}" placeholder="Username Admin" required
                    class="w-full p-3 text-xs bg-zinc-800 border border-zinc-700 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent placeholder-zinc-500">
            </div>
            <div>
                <input type="password" name="password" placeholder="Password" required
                    class="w-full p-3 text-xs bg-zinc-800 border border-zinc-700 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent placeholder-zinc-500">
            </div>

            <button type="submit" class="wf-btn-dark w-full py-3 text-xs tracking-wider uppercase mt-2 shadow-lg">
                Masuk Admin
            </button>
        </form>

        <a href="{{ route('login.pilih') }}" class="mt-6 text-xs font-semibold text-zinc-400 hover:text-white transition flex items-center gap-1.5">
            &larr; Kembali ke pilihan login
        </a>
    </div>
</div>
@endsection