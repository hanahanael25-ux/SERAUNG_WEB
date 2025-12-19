@extends('layouts.app')

@section('content')

{{-- BACKGROUND ANIMASI MODERN --}}
<div class="absolute inset-0 -z-10 overflow-hidden">

    {{-- Gradient bergerak --}}
    <div class="w-[140%] h-[140%] bg-gradient-to-br from-green-200 via-green-100 to-green-300 
                animate-aurora opacity-60 absolute -top-20 -left-20 rounded-full blur-3xl">
    </div>

    {{-- Floating bubbles --}}
    <div class="absolute w-40 h-40 bg-white/30 rounded-full blur-xl animate-float1"></div>
    <div class="absolute w-32 h-32 bg-green-200/40 rounded-full blur-xl animate-float2 right-10 top-40"></div>
</div>



{{-- =============================== --}}
{{-- LOGIN CARD --}}
{{-- =============================== --}}
<div class="min-h-screen flex items-center justify-center px-4 py-10">

    <div class="w-full max-w-md bg-white/70 backdrop-blur-2xl p-8 rounded-3xl 
                shadow-[0_8px_40px_rgba(0,0,0,0.12)] 
                animate-slideUp">

        <h2 class="text-3xl font-extrabold text-green-800 text-center mb-2 animate-fadeIn">
            Welcome Back 👋
        </h2>

        <p class="text-center text-gray-600 mb-8 animate-fadeIn delay-100">
            Silakan masuk untuk melanjutkan pesanan Anda
        </p>

        {{-- ALERTS --}}
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-xl text-center animate-fadeIn">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-xl text-center animate-fadeIn">
                Email atau password salah!
            </div>
        @endif


        {{-- FORM --}}
        <form action="{{ route('login.process') }}" method="POST" class="space-y-5">
            @csrf

            {{-- EMAIL --}}
            <div class="animate-fadeIn delay-200">
                <label class="block text-green-800 font-semibold mb-1">Email</label>
                <input 
                    type="email" 
                    name="email" 
                    class="w-full px-4 py-3 rounded-xl border shadow-sm 
                           focus:ring-2 focus:ring-green-500 outline-none
                           transition-all duration-300
                           focus:shadow-glow"
                    placeholder="Masukkan email..."
                    required>
            </div>

            {{-- PASSWORD --}}
            <div class="animate-fadeIn delay-300">
                <label class="block text-green-800 font-semibold mb-1">Password</label>
                <input 
                    type="password" 
                    name="password" 
                    class="w-full px-4 py-3 rounded-xl border shadow-sm 
                           focus:ring-2 focus:ring-green-500 outline-none
                           transition-all duration-300
                           focus:shadow-glow"
                    placeholder="Masukkan password..."
                    required>
            </div>

            {{-- LOGIN BUTTON --}}
            <button 
                class="w-full bg-green-600 text-white py-3 rounded-xl font-bold 
                       hover:bg-green-700 shadow-md hover:shadow-lg 
                       transition-all duration-300
                       active:scale-95
                       hover:animate-bounceSoft
                       animate-fadeIn delay-400">
                Login
            </button>
        </form>


        {{-- REGISTER LINK --}}
        <p class="text-center text-gray-600 mt-6 animate-fadeIn delay-500">
            Belum punya akun?  
            <a href="/register" class="text-green-700 font-semibold hover:underline">
                Daftar sekarang
            </a>
        </p>

    </div>
</div>



{{-- =================================== --}}
{{-- STYLE ANIMASI --}}
{{-- =================================== --}}
<style>
@keyframes slideUp {
    from { opacity: 0; transform: translateY(40px) scale(0.97); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
}
@keyframes fadeIn {
    from { opacity: 0; }
    to   { opacity: 1; }
}

/* Bounce halus untuk tombol */
@keyframes bounceSoft {
    0%   { transform: translateY(0); }
    40%  { transform: translateY(-4px); }
    100% { transform: translateY(0); }
}

/* Background aurora bergerak */
@keyframes aurora {
    0%   { transform: translate(0, 0) scale(1); }
    50%  { transform: translate(60px, -40px) scale(1.1); }
    100% { transform: translate(0, 0) scale(1); }
}

/* Floating circles */
@keyframes float1 {
    0%   { transform: translate(0, 0); }
    50%  { transform: translate(20px, -30px); }
    100% { transform: translate(0, 0); }
}
@keyframes float2 {
    0%   { transform: translate(0, 0); }
    50%  { transform: translate(-25px, 20px); }
    100% { transform: translate(0, 0); }
}

/* Glow input */
.focus\:shadow-glow:focus {
    box-shadow: 0 0 15px rgba(34, 197, 94, 0.4);
}

.animate-slideUp { animation: slideUp .7s ease forwards; }
.animate-fadeIn  { animation: fadeIn .8s ease forwards; }
.animate-bounceSoft:hover { animation: bounceSoft .4s ease; }

.animate-aurora { animation: aurora 14s infinite ease-in-out; }
.animate-float1 { animation: float1 8s infinite ease-in-out; }
.animate-float2 { animation: float2 10s infinite ease-in-out; }
</style>

@endsection
