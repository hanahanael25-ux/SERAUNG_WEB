@extends('layouts.app')

@section('content')

{{-- BACKGROUND AURORA + FLOATING BUBBLES --}}
<div class="absolute inset-0 -z-10 overflow-hidden">

    {{-- Aurora Gradient --}}
    <div class="w-[140%] h-[140%] bg-gradient-to-br from-green-200 via-green-100 to-green-300 
                animate-aurora opacity-60 absolute -top-20 -left-20 rounded-full blur-3xl">
    </div>

    {{-- Floating bubbles --}}
    <div class="absolute w-40 h-40 bg-white/30 rounded-full blur-xl animate-float1"></div>
    <div class="absolute w-32 h-32 bg-green-200/40 rounded-full blur-xl animate-float2 right-10 top-40"></div>
</div>


{{-- REGISTER CARD --}}
<div class="min-h-screen flex items-center justify-center px-4 py-10">

    <div class="w-full max-w-md bg-white/70 backdrop-blur-2xl p-8 rounded-3xl
                shadow-[0_8px_40px_rgba(0,0,0,0.12)]
                animate-slideUp">

        <h2 class="text-3xl font-extrabold text-green-800 text-center mb-2 animate-fadeIn">
            Buat Akun Baru ✨
        </h2>

        <p class="text-center text-gray-600 mb-8 animate-fadeIn delay-100">
            Daftar untuk mulai memesan makanan favorit Anda
        </p>

        {{-- Error --}}
        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-xl text-center animate-fadeIn">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- SUCCESS --}}
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-xl text-center animate-fadeIn">
                {{ session('success') }}
            </div>
        @endif

        {{-- FORM REGISTER --}}
        <form action="{{ route('register.process') }}" method="POST" class="space-y-5">
            @csrf

            {{-- Name --}}
            <div class="animate-fadeIn delay-200">
                <label class="block text-green-800 font-semibold mb-1">Nama Lengkap</label>
                <input 
                    type="text" 
                    name="name"
                    class="w-full px-4 py-3 rounded-xl border shadow-sm
                           focus:ring-2 focus:ring-green-500 outline-none
                           transition-all duration-300
                           focus:shadow-glow"
                    placeholder="Masukkan nama..."
                    required>
            </div>

            {{-- Email --}}
            <div class="animate-fadeIn delay-300">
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

            {{-- Password --}}
            <div class="animate-fadeIn delay-400">
                <label class="block text-green-800 font-semibold mb-1">Password</label>
                <input 
                    type="password" 
                    name="password"
                    class="w-full px-4 py-3 rounded-xl border shadow-sm
                           focus:ring-2 focus:ring-green-500 outline-none
                           transition-all duration-300
                           focus:shadow-glow"
                    placeholder="Minimal 5 karakter"
                    required>
            </div>

            {{-- BUTTON --}}
            <button 
                class="w-full bg-green-600 text-white py-3 rounded-xl font-bold
                       hover:bg-green-700 shadow-md hover:shadow-lg
                       transition-all duration-300
                       active:scale-95
                       hover:animate-bounceSoft
                       animate-fadeIn delay-500">
                Register
            </button>
        </form>

        {{-- LOGIN LINK --}}
        <p class="text-center text-gray-600 mt-6 animate-fadeIn delay-600">
            Sudah punya akun?
            <a href="/login" class="text-green-700 font-semibold hover:underline">
                Login di sini
            </a>
        </p>

    </div>
</div>


{{-- ANIMASI --}}
<style>
@keyframes slideUp {
    from { opacity: 0; transform: translateY(40px) scale(0.97); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
}
@keyframes fadeIn {
    from { opacity: 0; }
    to   { opacity: 1; }
}
@keyframes bounceSoft {
    0%   { transform: translateY(0); }
    40%  { transform: translateY(-4px); }
    100% { transform: translateY(0); }
}
@keyframes aurora {
    0%   { transform: translate(0, 0) scale(1); }
    50%  { transform: translate(60px, -40px) scale(1.1); }
    100% { transform: translate(0, 0) scale(1); }
}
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
