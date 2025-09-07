<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'FripAds')</title>


    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-100">

    {{-- Header / Navigation --}}
    <header class="mx-auto">
        <nav class="bg-gray-100 border-gray-700">
            <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
                <a href="#" class="flex items-center space-x-3 rtl:space-x-reverse">
                    <img src="{{URL::asset('images/FripyWhite.png')}}" class="h-10" alt="Logo" />
                    <span class="self-center text-2xl font-semibold whitespace-nowrap text-black"></span>
                </a>

                <div class="hidden w-full ml-70 md:block md:w-auto">
                    <ul class="flex flex-col font-medium p-4 md:p-0 mt-4 border rounded-lg md:space-x-8 rtl:space-x-reverse md:flex-row md:mt-0 md:border-0">
                        <li>
                            <a href="{{ route('home') }}" class="block py-2 px-3 text-black md:text-pink-700 md:bg-transparent">Home</a>
                        </li>

                        <li><a href="#" class="block py-2 px-3 text-gray-900 md:hover:text-pink-700">Services</a></li>
                        <li><a href="#" class="block py-2 px-3 text-gray-900 md:hover:text-pink-700">Pricing</a></li>
                        <li><a href="#" class="block py-2 px-3 text-gray-900 md:hover:text-pink-700">Contact</a></li>
                    </ul>
                </div>

                <div class="ml-auto flex gap-5 items-center justify-center">
                    @auth
                        <p class="font-medium text-pink-900">Welcome {{ auth()->user()->name }}</p>
                        <a class="h-10 px-4 py-1.5 rounded-lg shadow shadow-pink-600 text-black flex items-center justify-center" href="{{ route('logout') }}">Logout</a>
                    @else
                        <a class="h-10 px-4 py-1.5 rounded-lg shadow shadow-pink-600 text-black flex items-center justify-center" href="{{ route('login') }}">Login</a>
                        <a class="h-10 px-4 py-1.5 rounded-lg shadow shadow-pink-600 text-black flex items-center justify-center" href="{{ route('register') }}">Register</a>
                    @endauth
                </div>
            </div>
        </nav>

        {{-- Optional search bar --}}
        <div id="search" class="w-full mt-6 flex justify-center">
            <button type="submit">
                    <img src="{{URL::asset('images/recherche.png')}}" alt="Search" class="h-8">
                </button>
            
            <form action="" class="flex w-full md:w-[72%] gap-2" onsubmit="return false">
                <input type="text" placeholder="Search ad..." required class="border-b-2 w-full outline-none px-2 py-1">
            </form>
        </div>
    </header>

    {{-- Main content --}}
    <main class="container mx-auto px-4 mt-6">
        {{-- Session messages --}}
        @if(session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 text-red-800 px-4 py-2 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        {{-- Page-specific content --}}
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-gray-200 rounded-lg shadow-sm mt- w-full absolute bottom-0">
        <div class="max-w-screen-xl mx-auto p-4 flex flex-col md:flex-row md:justify-between items-center">
            <span class="text-sm text-black sm:text-center">&copy; 2025 <a href="#" class="hover:underline">Fripy™️</a>. All Rights Reserved.</span>
            <ul class="flex flex-wrap items-center mt-3 text-sm font-medium text-black sm:mt-0">
                <li><a href="#" class="hover:underline me-4 md:me-6">About</a></li>
                <li><a href="#" class="hover:underline me-4 md:me-6">Privacy Policy</a></li>
                <li><a href="#" class="hover:underline">Contact</a></li>
            </ul>
        </div>
    </footer>

</body>
</html>