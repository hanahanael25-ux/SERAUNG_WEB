@extends('layouts.app')

@section('content')

<!-- HERO -->
<section class="bg-[#0f6b57] text-white py-24 text-center">
    <h1 class="text-4xl font-bold mb-2 tracking-wide">Seraung Coffice</h1>
    <p class="text-lg opacity-90">It's never too late — We're open 24 hours</p>
</section>

<!-- ABOUT -->
<section class="bg-[#0f6b57] text-white py-16 px-6">
    <div class="max-w-3xl mx-auto text-center space-y-6 animate-fade">
        <p>
            <strong>Seraung</strong> adalah topi khas masyarakat Kalimantan yang melambangkan
            perlindungan, ketenangan, dan keberdayaan. Filosofi inilah yang menjadi dasar
            terciptanya <strong>Seraung Coffice</strong> — tempat bekerja, berkolaborasi, dan berkreasi
            dengan suasana nyaman 24 jam.
        </p>

        <p>
            Menghadirkan area yang tenang, makanan dan minuman yang menggugah selera,
            serta ruang yang mendukung produktivitas berbagai kalangan.
        </p>
    </div>
</section>

<!-- FACILITIES -->
<section id="facilities" class="py-16 bg-[#f4f4f4]">
    <h2 class="text-4xl font-extrabold text-center text-[#1f4d3a] mb-10 tracking-widest">
        OUR FACILITIES
    </h2>

    <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-6 px-4">

        {{-- Card 1 --}}
        <div class="relative rounded-2xl overflow-hidden shadow-lg">
            <img src="/img/facilities/indoor.jpg" class="w-full h-64 object-cover" alt="Indoor Area">
            <div class="absolute inset-0 bg-gradient-to-t from-[#1f4d3a]/80 to-transparent flex items-end p-6">
                <p class="text-white text-2xl font-semibold">Indoor Area</p>
            </div>
        </div>

        {{-- Card 2 --}}
        <div class="relative rounded-2xl overflow-hidden shadow-lg">
            <img src="/img/facilities/outdoor.jpg" class="w-full h-64 object-cover" alt="Outdoor Area">
            <div class="absolute inset-0 bg-gradient-to-t from-[#1f4d3a]/80 to-transparent flex items-end p-6">
                <p class="text-white text-2xl font-semibold">Outdoor Area</p>
            </div>
        </div>

        {{-- Card 3 --}}
        <div class="relative rounded-2xl overflow-hidden shadow-lg md:col-span-2">
            <img src="/img/facilities/musholla.jpg" class="w-full h-64 object-cover" alt="Mushola">
            <div class="absolute inset-0 bg-gradient-to-t from-[#1f4d3a]/80 to-transparent flex items-end p-6">
                <p class="text-white text-2xl font-semibold">Mushola</p>
            </div>
        </div>

        {{-- Card 4 --}}
        <div class="relative rounded-2xl overflow-hidden shadow-lg md:col-span-2">
            <img src="/img/facilities/workspace.jpg" class="w-full h-64 object-cover" alt="Working Space">
            <div class="absolute inset-0 bg-gradient-to-t from-[#1f4d3a]/80 to-transparent flex items-end p-6">
                <p class="text-white text-2xl font-semibold">Working Space</p>
            </div>
        </div>

    </div>
</section>


<!-- MAPS -->
<section class="py-16 bg-white px-6">
    <h2 class="text-3xl font-bold text-center text-[#0f6b57] mb-8">Lokasi Kami</h2>

   <div class="w-full max-w-lg mx-auto rounded-xl overflow-hidden shadow-xl">
    <iframe
        class="w-full h-80"
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.6740688598425!2d117.1325558!3d-0.4872171!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2df67f478b0ac8bd%3A0xeb396aa129873394!2sSeraung%20Coffice!5e0!3m2!1sid!2sid!4v1764433931137!5m2!1sid!2sid"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
    </iframe>
</div>

    <p class="text-center text-gray-600 mt-4">
        <a href="https://maps.app.goo.gl/qT9hThAUenD9wZ9P8" target="_blank" 
           class="text-[#0f6b57] underline">
            Buka di Google Maps
        </a>
    </p>
</section>

@endsection
