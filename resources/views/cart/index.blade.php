@extends('layouts.app')

@section('content')
<div x-data="cartPage()" class="container mx-auto p-4">

    <h2 class="text-3xl font-extrabold mb-8 text-gray-900 tracking-tight">
        Keranjang Belanja
    </h2>

    @if($cartItems->count() === 0)

        <div class="p-6 bg-blue-50 border border-blue-200 rounded-2xl mb-6 text-blue-900 shadow-sm animate-fadeIn">
            Keranjang masih kosong. Silakan pilih menu terlebih dahulu.
        </div>

        <a href="{{ route('menu') }}" 
           class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl shadow-md font-semibold transition-all hover:scale-105 active:scale-95">
            Lihat Menu
        </a>

    @else

        @php $total = 0; @endphp

        @foreach ($cartItems as $item)
            @php $total += $item->price * $item->quantity; @endphp

            <!-- CARD -->
            <div 
                x-data="{ swiped:false }"
                x-init="fadeIn($el)"
                
                class="relative overflow-hidden"
            >
                <!-- Swipe Delete Background -->
                <div class="absolute inset-0 bg-red-500 flex items-center justify-end pr-8"
                     x-show="swiped"
                     x-transition.opacity>
                    <lottie-player 
                        src='https://lottie.host/8b5df958-18a7-41af-a4a7-3a8fba619076/5wffnkIoQP.json'
                        background="transparent"
                        speed="1"
                        style="width:50px;height:50px"
                        autoplay>
                    </lottie-player>
                </div>

                <!-- Main Card Slide -->
                <div 
                    x-ref="slideCard"
                    class="bg-white border border-gray-200 rounded-3xl p-6 mb-6 shadow-md relative z-10
                           hover:shadow-xl hover:-translate-y-1 transition-all duration-300"
                    @touchstart="startSwipe($event)"
                    @touchmove="moveSwipe($event, $refs.slideCard)"
                    @touchend="endSwipe($event, $refs.slideCard, {{ $item->id }})"
                >
                    <!-- Header -->
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-xl font-semibold text-gray-900">
                                {{ $item->item_name }}
                            </h3>
                            <p class="text-gray-500 mt-1">Rp {{ number_format($item->price) }}</p>
                        </div>

                        <!-- Delete button -->
                        <form action="{{ route('cart.delete', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-500 hover:bg-red-600 text-white w-9 h-9 rounded-full flex items-center justify-center
                                           shadow hover:shadow-lg transition-all hover:scale-110 active:scale-95">
                                ✕
                            </button>
                        </form>
                    </div>

                    <div class="mt-5 border-t pt-5 border-gray-200"></div>

                    <!-- Quantity -->
                    <div class="flex items-center gap-5">

                        <form action="{{ route('cart.update', $item->id) }}" method="POST" @submit="shakeCart()">
                            @csrf
                            <input type="hidden" name="action" value="minus">
                            <button class="w-10 h-10 bg-gray-200 hover:bg-gray-300 rounded-full flex items-center justify-center 
                                           text-xl font-bold transition-all hover:scale-110 active:scale-90 shadow">
                                -
                            </button>
                        </form>

                        <span class="text-2xl font-bold w-8 text-center text-gray-800">
                            {{ $item->quantity }}
                        </span>

                        <form action="{{ route('cart.update', $item->id) }}" method="POST" @submit="shakeCart()">
                            @csrf
                            <input type="hidden" name="action" value="plus">
                            <button class="w-10 h-10 bg-green-500 hover:bg-green-600 text-white rounded-full flex items-center justify-center 
                                           text-xl font-bold transition-all hover:scale-110 active:scale-90 shadow">
                                +
                            </button>
                        </form>

                    </div>

                    <div class="mt-6"></div>

                    <!-- Notes -->
                    <form action="{{ route('cart.note', $item->id) }}" method="POST" @submit="shakeCart()">
                        @csrf

                        <label class="text-sm font-medium text-gray-700">Catatan Pesanan</label>

                        <textarea 
                            name="note"
                            class="w-full border border-gray-300 rounded-2xl p-4 mt-2 text-sm 
                                   focus:ring-2 focus:ring-green-400 focus:border-green-400 transition-all"
                            placeholder="Contoh: pedas, kuah banyak, tidak pakai bawang..."
                        >{{ $item->note }}</textarea>

                        <button class="mt-3 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-xl shadow-md font-semibold
                                       transition-all hover:scale-105 active:scale-95">
                            Simpan Catatan
                        </button>
                    </form>

                </div>
            </div>
        @endforeach

        <!-- Total Box -->
        <div class="p-6 bg-gray-100 border border-gray-300 rounded-3xl mb-6 shadow-inner">
            <h3 class="text-2xl font-extrabold text-gray-900">
                Total: Rp {{ number_format($total) }}
            </h3>
        </div>

        <!-- Checkout Button -->
        <form action="{{ route('checkout.process') }}" method="POST">
            @csrf
            <button class="w-full bg-green-600 hover:bg-green-700 text-white px-6 py-4 rounded-2xl text-lg font-bold
                           shadow-lg transition-all hover:scale-[1.03] active:scale-95">
                Checkout
            </button>
        </form>

    @endif
</div>

<script>
function cartPage() {
    return {

        fadeIn(el) {
            el.style.opacity = 0;
            el.style.transform = "translateY(20px)";
            setTimeout(() => {
                el.style.transition = "all .4s ease";
                el.style.opacity = 1;
                el.style.transform = "translateY(0)";
            }, 50);
        },

        shakeCart() {
            const cart = document.getElementById("cart-badge");
            cart.animate([
                { transform: "scale(1)" },
                { transform: "scale(1.2)" },
                { transform: "scale(1)" },
            ], { duration: 300 });
        },

        startX: 0,
        offsetX: 0,

        startSwipe(e) {
            this.startX = e.touches[0].clientX;
        },

        moveSwipe(e, card) {
            this.offsetX = e.touches[0].clientX - this.startX;

            if (this.offsetX < 0) {
                card.style.transform = `translateX(${this.offsetX}px)`;
            }
        },

        endSwipe(e, card, itemId) {
            if (this.offsetX < -80) {
                card.style.transform = "translateX(-120px)";
                card.parentElement.__x.$data.swiped = true;
            } else {
                card.style.transform = "translateX(0)";
                card.parentElement.__x.$data.swiped = false;
            }

            this.offsetX = 0;
        }
    }
}
</script>

@endsection
