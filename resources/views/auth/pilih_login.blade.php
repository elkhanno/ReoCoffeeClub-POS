@extends('layouts.app')

@section('title', 'Pilih Login - Reo Club Coffee')

@section('content')
<div class="min-h-screen flex items-center justify-center p-6 bg-gradient-to-br from-zinc-900 via-neutral-900 to-black">
    <div class="wf-box w-full max-w-md p-10 flex flex-col items-center justify-center text-center shadow-2xl border-zinc-800 bg-zinc-900/90 backdrop-blur-xl">
        
        <!-- Logo Resmi Reo Club Coffee -->
        <div class="w-24 h-24 rounded-2xl overflow-hidden mb-6 shadow-glow border border-zinc-700 bg-black flex items-center justify-center p-2">
            <img src="{{ asset('images/logo.png') }}" alt="Reo Club Coffee" class="w-full h-full object-contain">
        </div>

        <h1 class="text-2xl font-extrabold tracking-tight text-white mb-1">Point of Sales</h1>
        <p class="text-sm text-zinc-400 mb-8">Reo Club Coffee Portal</p>

        @if(session('error'))
            <div class="w-full bg-red-500/10 border border-red-500/50 text-red-400 text-xs p-3 rounded-lg mb-6 font-semibold text-left">
                {{ session('error') }}
            </div>
        @endif

        <div class="flex flex-col space-y-3.5 w-full max-w-xs">
            <a href="{{ route('login.admin') }}" class="wf-btn-dark w-full py-3 text-sm text-center block shadow-lg">
                Masuk sebagai Admin
            </a>
            <a href="{{ route('login.kasir') }}" class="wf-btn-light w-full py-3 text-sm text-center block bg-zinc-800/80 hover:bg-zinc-800 text-zinc-200 border-zinc-700">
                Masuk sebagai Kasir
            </a>
        </div>
    </div>
</div>
@endsection