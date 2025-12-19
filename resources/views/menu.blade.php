@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-10">

    {{-- ============================= --}}
    {{-- SEARCH + MENU ICON --}}
    {{-- ============================= --}}
    <div class="flex items-center gap-3 mb-6 px-2">
        <button id="openSearch" 
            class="p-3 rounded-xl bg-green-50 text-green-700 hover:bg-green-100 shadow-sm transition">
            🔍
        </button>

        <button id="hamburgerBtn" 
            class="p-3 rounded-xl bg-green-50 text-green-700 hover:bg-green-100 shadow-sm transition">
            ☰
        </button>
    </div>

    {{-- SEARCH BAR --}}
    <form id="searchBar" 
        action="{{ route('menu') }}" 
        method="GET" 
        class="hidden mb-6 px-2">

        <input 
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari makanan..."
            class="w-full px-4 py-3 border rounded-xl shadow-sm 
                   focus:ring-2 focus:ring-green-500 outline-none"
        >
    </form>

    {{-- ============================= --}}
    {{-- DROPDOWN KATEGORI --}}
    {{-- ============================= --}}
    <div id="categoryMenu" class="hidden w-full bg-white shadow-xl rounded-xl p-5 mb-6 border border-green-100">
        <h3 class="font-bold text-xl text-green-800 mb-3">Kategori Menu</h3>
        <ul class="space-y-3 text-lg font-semibold">
            <li><a href="#nusantara" class="hover:text-green-700">Main Course Nusantara</a></li>
            <li><a href="#asia" class="hover:text-green-700">Main Course Asia</a></li>
            <li><a href="#western" class="hover:text-green-700">Main Course Western</a></li>
            <li><a href="#ricebowl" class="hover:text-green-700">Rice Bowl</a></li>
            <li><a href="#appetizer" class="hover:text-green-700">Appetizer</a></li>
            <li><a href="#milkcoffee" class="hover:text-green-700">Milk Coffee</a></li>
            <li><a href="#teaseries" class="hover:text-green-700">Tea Series</a></li>
            <li><a href="#signature" class="hover:text-green-700">Signature Drinks</a></li>
        </ul>
    </div>

    {{-- ============================= --}}
    {{-- MENU NAV BAR --}}
    {{-- ============================= --}}
    <div class="w-full sticky top-0 bg-white py-4 border-b shadow-sm z-20 flex items-center justify-center gap-6 overflow-x-auto text-green-800 font-semibold">
        <a href="#nusantara" class="hover:text-green-600 whitespace-nowrap">Nusantara</a>
        <a href="#asia" class="hover:text-green-600 whitespace-nowrap">Asia</a>
        <a href="#western" class="hover:text-green-600 whitespace-nowrap">Western</a>
        <a href="#ricebowl" class="hover:text-green-600 whitespace-nowrap">Rice Bowl</a>
        <a href="#appetizer" class="hover:text-green-600 whitespace-nowrap">Appetizer</a>
        <a href="#milkcoffee" class="hover:text-green-600 whitespace-nowrap">Milk Coffee</a>
        <a href="#teaseries" class="hover:text-green-600 whitespace-nowrap">Tea Series</a>
        <a href="#signature" class="hover:text-green-600 whitespace-nowrap">Signature</a>
    </div>

    {{-- ========================================================= --}}
    {{-- =============== TEMPLATE CARD MENU REUSABLE ============= --}}
    {{-- ========================================================= --}}
    @php
    function renderMenuCard($m) {

        $logged = auth()->check();

        $imgPath = public_path("menu/" . $m->image);
        $imgUrl  = asset("menu/" . $m->image);
        if (!file_exists($imgPath)) $imgUrl = null;

return '
<div class="flex items-center justify-between p-4 border rounded-2xl shadow-md bg-white 
            hover:shadow-lg hover:scale-[1.01] transition-all duration-300">

    <div>
        <h3 class="font-bold text-lg text-green-900">'.$m->name.'</h3>
        <p class="font-semibold text-green-700">Rp '.number_format($m->price,0,',','.').'</p>
    </div>

    <div class="relative">
        '.(
            $imgUrl
                ? '<img src="'.$imgUrl.'" class="w-28 h-28 rounded-xl object-cover shadow-sm hover:scale-105 transition duration-300">'
                : '<div class="w-28 h-28 bg-green-50 rounded-xl flex items-center justify-center text-green-700 shadow-sm">Foto</div>'
        ).'

        '.(
            $logged
                ? '<button onclick="addToCart(event, '.$m->id.')" class="absolute bottom-1 right-1 z-20 bg-green-600 text-white w-10 h-10 rounded-full flex items-center justify-center text-xl font-bold shadow-lg hover:bg-green-700 hover:scale-125 active:scale-95 transition-all duration-200">+</button>'
                : '<button onclick="openLoginPopup()" class="absolute bottom-1 right-1 z-20 bg-green-600 text-white w-10 h-10 rounded-full flex items-center justify-center text-xl font-bold shadow-lg hover:bg-green-700 hover:scale-125 active:scale-95 transition-all duration-200">+</button>'
        ).'
    </div>
</div>
';
}
@endphp

    {{-- ============================= --}}
    {{-- SECTION LOOP --}}
    {{-- ============================= --}}
    @php
        $sections = [
            ['id' => 'nusantara', 'title' => 'Main Course Nusantara', 'data' => $nusantaraMenus],
            ['id' => 'asia', 'title' => 'Main Course Asia', 'data' => $asiaMenus],
            ['id' => 'western', 'title' => 'Main Course Western', 'data' => $westernMenus],
            ['id' => 'ricebowl', 'title' => 'Rice Bowl', 'data' => $riceBowlMenus],
            ['id' => 'appetizer', 'title' => 'Appetizer', 'data' => $appetizerMenus],
            ['id' => 'milkcoffee', 'title' => 'Milk Coffee', 'data' => $milkCoffeeMenus],
            ['id' => 'teaseries', 'title' => 'Tea Series', 'data' => $teaSeriesMenus],
            ['id' => 'signature', 'title' => 'Signature Drinks', 'data' => $signatureMenus],
        ];
    @endphp

    @foreach ($sections as $s)
        <div id="{{ $s['id'] }}" class="mt-16">
            <h2 class="text-3xl font-bold mb-5 text-green-900">{{ $s['title'] }}</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach ($s['data'] as $m)
                    {!! renderMenuCard($m) !!}
                @endforeach
            </div>
        </div>
    @endforeach

</div>

{{-- POPUP LOGIN --}}
<div id="loginPopup" 
     class="fixed inset-0 bg-black/40 backdrop-blur-md hidden justify-center items-center z-50">
    <div class="bg-white rounded-2xl p-8 w-11/12 max-w-md shadow-xl animate-[fadeInUp_0.4s_ease]">

        <h2 class="text-3xl font-bold text-green-700 text-center mb-3">Silakan Login</h2>
        <p class="text-center text-gray-600 mb-6">
            Kamu harus login sebelum memasukkan pesanan ke keranjang.
        </p>

        <div class="flex flex-col gap-3">
            <a href="/login" class="w-full text-center bg-green-600 text-white py-3 rounded-xl font-semibold hover:bg-green-700 transition">Login</a>
            <a href="/register" class="w-full text-center bg-green-100 text-green-700 py-3 rounded-xl font-semibold hover:bg-green-200 transition">Register</a>
            <button onclick="closeLoginPopup()" class="w-full text-center bg-gray-200 py-3 rounded-xl font-semibold hover:bg-gray-300 transition">Tutup</button>
        </div>
    </div>
</div>

<style>
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
}
</style>
@endsection

@section('scripts')
<script>
document.getElementById('hamburgerBtn')
    .addEventListener('click', () => {
        document.getElementById('categoryMenu').classList.toggle('hidden');
    });

document.getElementById('openSearch')
    .addEventListener('click', () => {
        document.getElementById('searchBar').classList.toggle('hidden');
    });

// ===========================
// POPUP LOGIN
// ===========================
window.openLoginPopup = function () {
    const popup = document.getElementById('loginPopup');
    popup.classList.remove('hidden');
    popup.classList.add('flex');
}

window.closeLoginPopup = function () {
    document.getElementById('loginPopup').classList.add('hidden');
}


// ===========================
// 🌟 ANIMASI TERBANG KE CART
// ===========================
function flyToCart(imageElement) {
    const cartIcon = document.getElementById("cart-icon");
    if (!cartIcon || !imageElement) return;

    const imgClone = imageElement.cloneNode(true);
    imgClone.style.position = "fixed";
    imgClone.style.zIndex = "9999";
    imgClone.style.width = "80px";
    imgClone.style.height = "80px";
    imgClone.style.borderRadius = "10px";
    imgClone.style.transition = "all 0.8s cubic-bezier(.2, .7, .3, 1)";

    const rect = imageElement.getBoundingClientRect();
    imgClone.style.top = rect.top + "px";
    imgClone.style.left = rect.left + "px";

    document.body.appendChild(imgClone);

    const target = cartIcon.getBoundingClientRect();

    setTimeout(() => {
        imgClone.style.top = target.top + "px";
        imgClone.style.left = target.left + "px";
        imgClone.style.width = "20px";
        imgClone.style.height = "20px";
        imgClone.style.opacity = "0.1";
    }, 50);

    setTimeout(() => imgClone.remove(), 900);
}



// ===========================
// ADD TO CART AJAX + ANIMASI
// ===========================
window.addToCart = function (event, menuId) {

    // Cari gambar dari card menu (selalu benar)
    const card = event.target.closest(".flex.items-center.justify-between");
    const img = card.querySelector("img");

    if (img) flyToCart(img);

    fetch("{{ route('cart.add.ajax') }}", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Content-Type": "application/x-www-form-urlencoded",
        },
        body: "id=" + menuId
    })
    .then(async response => {

        if (response.status === 401) {
            openLoginPopup();
            return;
        }

        let data = await response.json();

        if (data.status === "success") {
            // UPDATE BADGE CART
            let badge = document.getElementById("cart-badge");
            if (badge) badge.textContent = data.cart_count;
        }
    })
    .catch(err => console.error(err));
}
</script>
@endsection
