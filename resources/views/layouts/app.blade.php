<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Seraung Café' }}</title>

    <!-- GOOGLE MATERIAL ICONS -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    @php
        $manifestPath = public_path('build/manifest.json');
        if (file_exists($manifestPath)) {
            $manifest = json_decode(file_get_contents($manifestPath), true);
            $cssFile = $manifest['resources/css/app.css']['file'] ?? null;
        } else {
            $cssFile = null;
        }
    @endphp

    @if ($cssFile)
        <link rel="stylesheet" href="{{ asset('build/' . $cssFile) }}">
    @endif

</head>

<body class="bg-gray-100">

    <!-- NAVBAR -->
    <nav class="bg-white shadow p-4">
        <div class="container mx-auto flex justify-between items-center">

            <!-- Logo -->
            <a href="/" class="text-2xl font-bold text-green-700">Seraung Café</a>

            <!-- Menu -->
            <ul class="flex space-x-6 text-lg items-center relative">

                <li><a href="/" class="hover:text-green-700">Home</a></li>

                <li>
                    <a href="/menu"
                       class="{{ request()->is('menu') ? 'text-green-700 font-bold' : 'hover:text-green-600' }}">
                        Menu
                    </a>
                </li>

                <li><a href="/about" class="hover:text-green-700">About</a></li>
                <li><a href="/contact" class="hover:text-green-700">Contact</a></li>

                @guest
                    <li><a href="/login" class="hover:text-green-700">Login</a></li>
                    <li><a href="/register" class="hover:text-green-700">Register</a></li>
                @endguest

                @auth
                <li class="relative z-50">

                    @php
                        $cartCount = \App\Models\Cart::where('user_id', auth()->id())->sum('quantity');
                    @endphp

                    <a href="/cart" class="relative inline-block">

                        <span id="cart-icon" class="material-icons text-green-700" style="font-size: 30px;">
                            shopping_cart
                        </span>

                        <!-- BADGE FINAL -->
                        <span id="cart-badge"
                              style="
                                position: absolute;
                                top: -6px;
                                right: -10px;
                                background: red;
                                color: white;
                                width: 22px;
                                height: 22px;
                                border-radius: 50%;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                font-size: 11px;
                                font-weight: bold;
                                z-index: 99999;
                              ">
                            {{ $cartCount }}
                        </span>

                    </a>

                </li>
                @endauth

                @auth
                    <li>
                        <form action="/logout" method="POST">
                            @csrf
                            <button class="text-red-600 hover:text-red-800">Logout</button>
                        </form>
                    </li>
                @endauth

            </ul>
        </div>
    </nav>

    <div class="mt-6"></div>

    @yield('content')

    {{-- ========================
         SANGAT PENTING !!!
         SCRIPT INI WAJIB ADA
    ========================= --}}
    @yield('scripts')

</body>
</html>
