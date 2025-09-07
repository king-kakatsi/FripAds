<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>



</head>

<body>


    @include('components.header')

    @auth
        <div id="search" class="w-full mt-20 gap-5 flex md:flex-row md:mt-5 justify-center ml-20">

            <button type="submit" class="md:inline-block size-10"> <img class="size-8 mt-3"
                    src="{{ URL::asset('images/recherche.png') }}" alt="rechercher"> </button>


            <form action="" class="flex flex-row gap-2 md:gap-10 w-full md:w-[72%]">



                <div class="flex flex-row form-border-bottom w-full justify-between">
                    <input id="input" type="text"
                        class="text-bold-900 placeholder-gray-400 text-black border-b-2 outline-none w-250 "
                        placeholder="Search ad..." required>

                </div>
            </form>
            <a class="md:block self-center md:self-start hidden sm:flex h-9 bg-gray-700 mt-1 gap-2 mr-1 lg:mr-5 w-25 p-1.5 rounded-lg text-white items-center justify-center text-center"
                href="{{ route('products.create') }}"> Created Ad </a>

        </div>
    @else
        <button type="submit" class="md:inline-block size-10"> <img class="size-8 mt-3"
                src="{{ URL::asset('images/recherche.png') }}" alt="rechercher"> </button>


        <form action="" class="flex flex-row gap-2 md:gap-10 w-full md:w-[72%]">



            <div class="flex flex-row form-border-bottom w-full justify-between">
                <input id="input" type="text"
                    class="text-bold-900 placeholder-gray-400 text-black border-b-2 outline-none w-250 "
                    placeholder="Search ad..." required>

            </div>
        </form>
    @endauth

    <section
        class="bg-white h-130 lg:grid lg:h-180 lg:place-content-center mt-10 bg-[url('images/Bannerbanner.jpg')] bg-cover bg-center">
        <div class="mx-auto w-screen max-w-screen-xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8 lg:py-32">
            <div class="mx-auto max-w-prose text-center justify-center items-center">
                <div class="mt-4 flex justify-center gap-4 sm:mt-6 ">

                    <a href=""></a>
                </div>
            </div>
        </div>


    </section>

    <div class="flex flex-wrap ">
        <div class="w-64 bg-white p-4 mx-6 mt-10 shadow shadow-pink-400">
            <h3 class="text-lg font-semibold mb-4">Filters</h3>


            <div class="mb-6">
                <h4 class="font-medium mb-2">Category</h4>
                <label class="block mb-1"><input type="checkbox" class="form-checkbox text-indigo-600 mr-2">
                    Long dresses</label>
                <label class="block mb-1"><input type="checkbox" class="form-checkbox text-indigo-600 mr-2">
                    T-shirt</label>

            </div>


            <div class="mb-6">
                <h4 class="font-medium mb-2">Price</h4>
                <div class="flex items-center">
                    <input type="number" placeholder="min" class="w-1/2 border rounded-lg px-2 py-1 mr-2">
                    <input type="number" placeholder="max" class="w-1/2 border rounded-lg px-2 py-1">
                </div>
            </div>


            <div class="mb-6">
                <h4 class="font-medium mb-2">Location</h4>
                <input type="text" placeholder="Enter location" class="w-full border rounded-lg px-2 py-1">
            </div>

            <button
                class="w-full shadow-pink-400 shadow rounded-2xl text-black text-lg py-2 hover:bg-pink-400 justify-center">
                Filter</button>

        </div>



        <div class="flex mx-10 mt-10">


            <a href="#"
                class=" m-4 flex flex-col items-center bg-pink-100 border rounded-lg shadow-lg md:flex-row md:max-w-xl border-gray-100 w-130">
                <div class="bg-cover w-100 bg-amber-600 h-95 bg-[url({{ URL::asset('images/robe1.avif') }})]">  </div>

                <div class="flex flex-col justify-between p-4 leading-normal">
                    <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900"> Pull </h5>
                    <span class="mr-5 font-semibold text-lg"> 200 CFA </span>
                    <p class="mb-3 font-normal text-black mt-5">Très pratique et très stylé pour froid </p>
                    <div class="flex gap-2 ">
                        <img class="size-3" src="{{ URL::asset('images/etoile2.png') }}" alt="">
                        <img class="size-3" src="{{ URL::asset('images/etoile2.png') }}" alt="">
                        <img class="size-3" src="{{ URL::asset('images/etoile2.png') }}" alt="">
                        <img class="size-3" src="{{ URL::asset('images/etoile2.png') }}" alt="">
                        <img class="size-3" src="{{ URL::asset('images/etoile1.png') }}" alt="">
                    </div>
                    <div class="flex gap-2 mt-4">
                        <img class="size-6" src="{{ URL::asset('images/marqueur.png') }}" alt="">
                        <span>Cotonou, Agla</span>
                    </div>
                </div>

            </a>
        </div>

    </div>
    {{--    <a href="#"
            class=" m-4 flex flex-col items-center bg-pink-100 border rounded-lg shadow-lg md:flex-row md:max-w-xl border-gray-100 w-130 ">
            <img class="object-cover  w-full rounded-t-lg h-96 md:h-auto md:w-48 md:rounded-none md:rounded-s-lg"
                src="{{ URL::asset('images/ads3.jpg') }}" alt="">
            <div class="flex flex-col justify-between p-4 leading-normal">
                <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900"> Pull </h5>
                <span class="mr-5 font-semibold text-lg"> 200 CFA </span>
                <p class="mb-3 font-normal text-black mt-5">Très pratique et très stylé pour froid </p>
                <div class="flex gap-2 ">
                    <img class="size-3" src="{{ URL::asset('images/etoile2.png') }}" alt="">
                    <img class="size-3" src="{{ URL::asset('images/etoile2.png') }}" alt="">
                    <img class="size-3" src="{{ URL::asset('images/etoile2.png') }}" alt="">
                    <img class="size-3" src="{{ URL::asset('images/etoile2.png') }}" alt="">
                    <img class="size-3" src="{{ URL::asset('images/etoile1.png') }}" alt="">
                </div>
                <div class="flex gap-2 mt-4">
                    <img class="size-6" src="{{ URL::asset('images/marqueur.png') }}" alt="">
                    <span>Cotonou, Agla</span>
                </div>
            </div>
        </a>

        <a href="#"
            class=" m-4 flex flex-col items-center bg-pink-100 border rounded-lg shadow-lg md:flex-row md:max-w-xl border-gray-100 w-130 ">
            <img class="object-cover  w-full rounded-t-lg h-96 md:h-auto md:w-48 md:rounded-none md:rounded-s-lg"
                src="{{ URL::asset('images/pull.jpg') }}" alt="">
            <div class="flex flex-col justify-between p-4 leading-normal">
                <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900"> Pull </h5>
                <span class="mr-5 font-semibold text-lg"> 200 CFA </span>
                <p class="mb-3 font-normal text-black mt-5">Très pratique et très stylé pour froid </p>
                <div class="flex gap-2 ">
                    <img class="size-3" src="{{ URL::asset('images/etoile2.png') }}" alt="">
                    <img class="size-3" src="{{ URL::asset('images/etoile2.png') }}" alt="">
                    <img class="size-3" src="{{ URL::asset('images/etoile2.png') }}" alt="">
                    <img class="size-3" src="{{ URL::asset('images/etoile2.png') }}" alt="">
                    <img class="size-3" src="{{ URL::asset('images/etoile1.png') }}" alt="">
                </div>
                <div class="flex gap-2 mt-4">
                    <img class="size-6" src="{{ URL::asset('images/marqueur.png') }}" alt="">
                    <span>Cotonou, Agla</span>
                </div>
            </div>
        </a>

    </div>

    <div class="flex justify-between gap-4 mx-10 mt-10">

        <a href="#"
            class=" m-4 flex flex-col items-center bg-pink-100 border rounded-lg shadow-lg md:flex-row md:max-w-xl border-gray-100 w-130 ">
            <img class="object-cover  w-full rounded-t-lg h-96 md:h-auto md:w-48 md:rounded-none md:rounded-s-lg"
                src="{{ URL::asset('images/ads6.jpg') }}" alt="">
            <div class="flex flex-col justify-between p-4 leading-normal">
                <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900"> Pull Over Rose</h5>
                <span class="mr-5 font-semibold text-lg"> 200 CFA </span>
                <p class="mb-3 font-normal text-black mt-5">Très pratique et très stylé pour froid </p>
                <div class="flex gap-2 ">
                    <img class="size-3" src="{{ URL::asset('images/etoile2.png') }}" alt="">
                    <img class="size-3" src="{{ URL::asset('images/etoile2.png') }}" alt="">
                    <img class="size-3" src="{{ URL::asset('images/etoile2.png') }}" alt="">
                    <img class="size-3" src="{{ URL::asset('images/etoile2.png') }}" alt="">
                    <img class="size-3" src="{{ URL::asset('images/etoile1.png') }}" alt="">
                </div>
                <div class="flex gap-2 mt-4">
                    <img class="size-6" src="{{ URL::asset('images/marqueur.png') }}" alt="">
                    <span>Cotonou, Agla</span>
                </div>
            </div>
        </a>
        <a href="#"
            class=" m-4 flex flex-col items-center bg-pink-100 border rounded-lg shadow-lg md:flex-row md:max-w-xl border-gray-100 w-130 ">
            <img class="object-cover  w-full rounded-t-lg h-96 md:h-auto md:w-48 md:rounded-none md:rounded-s-lg"
                src="{{ URL::asset('images/ads-1.jpg') }}" alt="">
            <div class="flex flex-col justify-between p-4 leading-normal">
                <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900"> Pull </h5>
                <span class="mr-5 font-semibold text-lg"> 200 CFA </span>
                <p class="mb-3 font-normal text-black mt-5">Très pratique et très stylé pour froid </p>
                <div class="flex gap-2 ">
                    <img class="size-3" src="{{ URL::asset('images/etoile2.png') }}" alt="">
                    <img class="size-3" src="{{ URL::asset('images/etoile2.png') }}" alt="">
                    <img class="size-3" src="{{ URL::asset('images/etoile2.png') }}" alt="">
                    <img class="size-3" src="{{ URL::asset('images/etoile2.png') }}" alt="">
                    <img class="size-3" src="{{ URL::asset('images/etoile1.png') }}" alt="">
                </div>
                <div class="flex gap-2 mt-4">
                    <img class="size-6" src="{{ URL::asset('images/marqueur.png') }}" alt="">
                    <span>Cotonou, Agla</span>
                </div>
            </div>
        </a>

        <a href="#"
            class=" m-4 flex flex-col items-center bg-pink-100 border rounded-lg shadow-lg md:flex-row md:max-w-xl border-gray-100 w-130">
            <img class="object-cover  w-full rounded-t-lg h-96 md:h-auto md:w-48 md:rounded-none md:rounded-s-lg"
                src="{{ URL::asset('images/ads-2.jpg') }}" alt="">
            <div class="flex flex-col justify-between p-4 leading-normal">
                <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900"> Pull</h5>
                <span class="mr-5 font-semibold text-lg"> 200 CFA </span>
                <p class="mb-3 font-normal text-black mt-5">Très pratique et très stylé pour froid </p>
                <div class="flex gap-2 ">
                    <img class="size-3" src="{{ URL::asset('images/etoile2.png') }}" alt="">
                    <img class="size-3" src="{{ URL::asset('images/etoile2.png') }}" alt="">
                    <img class="size-3" src="{{ URL::asset('images/etoile2.png') }}" alt="">
                    <img class="size-3" src="{{ URL::asset('images/etoile2.png') }}" alt="">
                    <img class="size-3" src="{{ URL::asset('images/etoile1.png') }}" alt="">
                </div>
                <div class="flex gap-2 mt-4">
                    <img class="size-6" src="{{ URL::asset('images/marqueur.png') }}" alt="">
                    <span>Cotonou, Agla</span>
                </div>
            </div>
        </a>

    </div> --}}

    <section>

        <div class="bg-white">
            <div class="mx-auto max-w-2xl px-4 py-16 sm:px-6 sm:py-24 lg:max-w-7xl lg:px-8">
                <h2 class="text-2xl font-bold tracking-tight text-gray-900">Customers also purchased</h2>

                <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-5 xl:gap-x-8">
                    <div class="group relative">
                        {{-- <img src="https://tailwindcss.com/plus-assets/img/ecommerce-images/product-page-01-related-product-01.jpg" alt="Front of mens Basic Tee in black." class="aspect-square w-full rounded-md bg-gray-200 object-cover group-hover:opacity-75 lg:aspect-auto lg:h-80" /> --}}
                        <img src="{{ URL::asset('images/ads-1.jpg') }}" alt="Front of mens Basic Tee in black."
                            class="aspect-square w-full rounded-md bg-gray-200 object-cover group-hover:opacity-75 lg:aspect-auto lg:h-80" />
                        <div class="mt-4 flex justify-between">
                            <div>
                                <h3 class="text-sm text-gray-700">
                                    <a href="#">
                                        <span aria-hidden="true" class="absolute inset-0"></span>
                                        T-shirt M
                                    </a>
                                </h3>
                                <p class="mt-1 text-sm text-gray-500">Black</p>
                            </div>
                            <p class="text-sm font-medium text-gray-900">300 CFA</p>
                        </div>
                    </div>
                    <div class="group relative">
                        <img src="{{ URL::asset('images/ads-2.jpg') }}" alt="Front of mens Basic Tee in white."
                            class="aspect-square w-full rounded-md bg-gray-200 object-cover group-hover:opacity-75 lg:aspect-auto lg:h-80" />
                        <div class="mt-4 flex justify-between">
                            <div>
                                <h3 class="text-sm text-gray-700">
                                    <a href="#">
                                        <span aria-hidden="true" class="absolute inset-0"></span>
                                        Ads2
                                    </a>
                                </h3>
                                <p class="mt-1 text-sm text-gray-500">Aspen White</p>
                            </div>
                            <p class="text-sm font-medium text-gray-900">300 CFA</p>
                        </div>
                    </div>
                    <div class="group relative">
                        <img src="{{ URL::asset('images/ads3.jpg') }}" alt="Front of mens Basic Tee in dark gray."
                            class="aspect-square w-full rounded-md bg-gray-200 object-cover group-hover:opacity-75 lg:aspect-auto lg:h-80" />
                        <div class="mt-4 flex justify-between">
                            <div>
                                <h3 class="text-sm text-gray-700">
                                    <a href="#">
                                        <span aria-hidden="true" class="absolute inset-0"></span>
                                        Ads3
                                    </a>
                                </h3>
                                <p class="mt-1 text-sm text-gray-500">Charcoal</p>
                            </div>
                            <p class="text-sm font-medium text-gray-900">300 CFA</p>
                        </div>
                    </div>
                    <div class="group relative">
                        <img src="{{ URL::asset('images/ads1.jpg') }}"
                            alt="Front of mens Artwork Tee in peach with white and brown dots forming an isometric cube."
                            class="aspect-square w-full rounded-md bg-gray-200 object-cover group-hover:opacity-75 lg:aspect-auto lg:h-80" />
                        <div class="mt-4 flex justify-between">
                            <div>
                                <h3 class="text-sm text-gray-700">
                                    <a href="#">
                                        <span aria-hidden="true" class="absolute inset-0"></span>
                                        beautiful
                                    </a>
                                </h3>
                                <p class="mt-1 text-sm text-gray-500">Iso Dots</p>
                            </div>
                            <p class="text-sm font-medium text-gray-900">300 CFA</p>
                        </div>
                    </div>
                    <div class="group relative">
                        <img src="{{ URL::asset('images/ads1.jpg') }}"
                            alt="Front of mens Artwork Tee in peach with white and brown dots forming an isometric cube."
                            class="aspect-square w-full rounded-md bg-gray-200 object-cover group-hover:opacity-75 lg:aspect-auto lg:h-80" />
                        <div class="mt-4 flex justify-between">
                            <div>
                                <h3 class="text-sm text-gray-700">
                                    <a href="#">
                                        <span aria-hidden="true" class="absolute inset-0"></span>
                                        beautiful
                                    </a>
                                </h3>
                                <p class="mt-1 text-sm text-gray-500">Iso Dots</p>
                            </div>
                            <p class="text-sm font-medium text-gray-900">300 CFA</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>

    @include('components.footer')

</body>

</html>
