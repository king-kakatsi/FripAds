{{-- @php
    dd($products);
@endphp --}}

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="description" content="free ads for thrifts">
    <meta name="author" content="TechX">
    <meta name="keywords" content="free, ads, post, thrifts">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>



</head>

<body class="w-full overflow-x-hidden bg-gray-100">


    @include('components.header')


    {{-- HERO SECTION --}}


    @auth
        <div id="search"
            class="w-full gap-10 flex items-center self-center md:flex-row md:mt-5 md:mx-6  mx-1 overflow-x-hidden justify-around md:justify-center">

            <button type="submit" class="md:inline-block size-10 mb-4 "> <img class="size-8 mt-3"
                    src="{{ URL::asset('images/recherche.png') }}" alt="rechercher"> </button>


            <form method="GET" action="{{ route('products.index') }}" class="md:gap-10 md:w-[60%] ">



                <div class="flex flex-row form-border-bottom w-full justify-between">
                    <input id="input" type="search"
                        class="text-bold-900 placeholder-gray-400 text-black border-b-2 outline-none w-30 md:w-250  "
                        placeholder="Search ad..." name="search" value="{{ request('search') }}" required />

                </div>
            </form>

            <a class="md:block md:self-start sm:flex h-9 bg-gray-700 mt-1 gap-2 mr-1 lg:mr-5 w-20 p-1.5 rounded-lg text-white md:w-25 items-center justify-center md:text-lg md:mt-2 text-[13px] text-center flex"
                href="{{ route('products.create') }}"> Create Ad </a>

        </div>
    @else
        <div id="search"
            class="w-full gap-10 flex items-center self-center md:flex-row md:mt-5 md:mx-6  mx-1 overflow-x-hidden justify-around md:justify-center">

            <button type="submit" class="md:inline-block size-10"> <img class="size-8 mt-3"
                    src="{{ URL::asset('images/recherche.png') }}" alt="rechercher"> </button>


            <form action="" class="flex flex-row gap-2 md:gap-10 w-full md:w-[72%]">



                <div class="flex flex-row form-border-bottom w-full justify-between">
                    <input id="input" type="text"
                        class="text-bold-900 placeholder-gray-400 text-black border-b-2 outline-none w-250 "
                        placeholder="Search ad..." required>

                </div>
            </form>


            @if (!(Auth::check() && Auth::user()->is_admin))
                <a class="md:block md:self-start sm:flex h-9 bg-gray-700 mt-1 gap-2 mr-1 lg:mr-5 w-20 p-1.5 rounded-lg text-white md:w-25 items-center justify-center md:text-lg md:mt-2 text-[13px] text-center flex"
                    href="" @disabled(true) hidden> Create Ad </a>
            @endif
        </div>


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


    {{-- %%%%%%%%%%%%%% FILTER %%%%%%%%%% --}}
    <div>
        <p class="text-3xl font-bold mt-10 mx-6 "> Items list </p>

        <div class="justify-center items-center flex">

            <form method="GET" action="{{ route('products.index') }}"
                class="w-full bg-white p-4 mx-6 mt-10 shadow shadow-pink-400">

                <h3 class="text-lg font-semibold mb-4">Filters</h3>


                <div class="flex flex-col md:flex-row justify-around md:gap-10">
                    <div class="mb-6">
                        <h4 class="font-medium mb-2">Category</h4>

                        <select name="category_id" id="category"
                            class="w-full border rounded-lg border-gray-400 px-3 py-2 text-sm focus:outline-none focus:border-pink-300 focus:text-[16px] duration-300">

                            <option value="0" disabled selected>Choose a category</option>

                            @if ($categories->count() > 0)
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ request('category_id') === $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}</option>
                                @endforeach
                            @else
                                <option disabled> -- No category -- </option>
                            @endif
                        </select>

                        {{-- <label class="block mb-1"><input type="checkbox" class="form-checkbox text-indigo-600 mr-2">
                    Long dresses</label>
                <label class="block mb-1"><input type="checkbox" class="form-checkbox text-indigo-600 mr-2">
                    T-shirt</label> --}}

                    </div>



                    <div class="mb-6">
                        <h4 class="font-medium mb-2">Price</h4>

                        <div class="flex items-center">

                            <input type="number" placeholder="min" class="w-1/2 border rounded-lg px-2 py-1 mr-2"
                                name="min_price" value="{{ request('min_price') }}">

                            <input type="number" placeholder="max" class="w-1/2 border rounded-lg px-2 py-1"
                                name="max_price" value="{{ request('max_price') }}">
                        </div>
                    </div>


                    <div class="mb-6">
                        <h4 class="font-medium mb-2">Location</h4>
                        <input type="text" placeholder="Enter location" class="w-full border rounded-lg px-2 py-1"
                            name="location" value="{{ request('location') }}">
                    </div>
                </div>



                <div class="w-full flex justify-center">
                    <button type="submit"
                        class="px-20 self-center items-center shadow-pink-400 shadow rounded-2xl text-black text-lg py-2 hover:bg-pink-400 justify-center duration-300">
                        Filter</button>
                </div>


            </form>
        </div>
        {{-- %%%%%%%%%%%%%% END - FILTER %%%%%%%%%% --}}




        {{-- %%%%%%%%%% LIST VIEW %%%%%%%%%% --}}
        <div class=" bg-gray-100">
            <div class="mx-auto max-w-2xl px-4 py-16 sm:px-6 sm:py-24 lg:max-w-7xl lg:px-8">
                {{-- <h2 class="text-2xl font-bold tracking-tight text-gray-900">Customers also purchased</h2> --}}
                @if ($products->count() > 0)
                    <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3 xl:gap-x-8 ">

                        @foreach ($products as $product)
                            <div class="shadow-2xl group relative appear">

                                <img class="aspect-square w-full rounded-md bg-gray-200 object-cover group-hover:opacity-75 lg:aspect-auto lg:h-80"
                                    alt="{{ $product->title }}"
                                    src="{{ $product->picture != null && count($product->picture) > 0 ? asset('storage/' . $product->picture[0]) : '' }}"
                                    alt="">
                                <div class="px-6 py-4 ">
                                    <div class="mt-4 flex justify-between">
                                        <div>

                                            <h3 class="text-lg font-bold text-gray-700">
                                                {{ $product->title }}
                                            </h3>

                                            <p class="mt-1 text-sm text-gray-500">
                                                {{ $product->category ? $product->category->name : 'No category' }}
                                            </p>


                                        </div>
                                        <div class="space-y-1 justify-between">
                                            <p class="text-lg font-medium text-gray-900">{{ $product->price }}
                                                FCFA</p>
                                            <p class="text-[13px] font-bold "> Posted by
                                                {{ $product->author ? $product->author->name : 'Anonymous' }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="py-2">
                                        <p class="text-sm max-w-prose break-words line-clamp-2 text-gray-900">
                                            {{ $product->description }} </p>
                                    </div>
                                    <div class="flex gap-3 justify-end">
                                        @if (Auth::check() && (Auth::id() === $product->author_id || Auth::user()->is_admin))
                                            <button class="bg-gray-600 rounded px-2 text-white" type=""
                                                value=""
                                                onclick="window.location.href = '{{ route('products.show', $product->id) }}'">
                                                More </button>

                                            <button class="bg-orange-400 rounded px-2 text-white" type=""
                                                value=""
                                                onclick="window.location.href = '{{ route('products.edit', $product->id) }}'">
                                                Edit </button>




                                            <form action="{{ route('products.destroy', $product->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <input class="bg-red-500 rounded px-2 text-white" type="submit"
                                                    value="Delete" />
                                            </form>

                                            {{-- <a href="{{ route('products.edit', $product->id) }}">Delete</a> --}}
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                @else
                    <p>No ads</p>
                @endif
                <div class="my-10 mx-20 bg-gar-100">
                    {{ $products->links() }}
                </div>
                {{--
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
                    </div> --}}






                {{--
                <div class="flex mx-10 mt-10 flex-col">

                    @if ($products->count() > 0)
                        @foreach ($products as $product)
                            <div class="flex justify-between gap-4 mx-10 mt-10">


                                <article
                                    class=" m-4 flex flex-col items-center bg-pink-100 border rounded-lg shadow-lg md:flex-row md:max-w-xl border-gray-100 w-130">

                                    <img class="object-cover  w-full rounded-t-lg h-96 md:h-auto md:w-48 md:rounded-none md:rounded-s-lg"
                                        src="{{ $product->picture != null && count($product->picture) > 0 ? asset('storage/' . $product->picture[0]) : '' }}"
                                        alt="">



                                    <div class="flex flex-col justify-between p-4 leading-normal">

                                        <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">
                                            {{ $product->title }}
                                        </h5>

                                        <span class="mr-5 font-semibold text-lg"> {{ $product->price }}
                                            FCFA </span>

                                        <p class="mb-3 font-normal text-black mt-5">
                                            {{ $product->category ? $product->category->name : 'No category' }}
                                        </p>

                                        <p class="mb-3 font-normal text-black mt-5">
                                            {{ $product->description }}</p>

                                        <p class=""> Posted by
                                            {{ $product->author ? $product->author->name : 'Anonymous' }}
                                        </p>

                                        <div class="flex gap-2 ">

                                            @for ($i = 0; $i < $product->rate; $i++)
                                                <img class="size-3" src="{{ URL::asset('images/etoile2.png') }}"
                                                    alt="full rate star">
                                            @endfor

                                            @for ($i = 0; $i < 5 - $product->rate; $i++)
                                                <img class="size-3" src="{{ URL::asset('images/etoile1.png') }}"
                                                    alt="empty rate star">
                                            @endfor


                                        </div>
                                        <div class="flex gap-2 mt-4">

                                            <img class="size-6" src="{{ URL::asset('images/marqueur.png') }}"
                                                alt="" />
                                            <span>{{ $product->location }}</span>
                                        </div>
                                        <div class="flex gap-2 mt-4"> --}}


                {{-- <button type="" value=""> More  </button>
                               <button type="" value=""> Edit  </button>
                               <button type="" value="" onclick="window.location.href = '{{route('products.edit',$product->id)}}'"> Delete  </button> --}}



                {{-- @if (Auth::check() && (Auth::id() === $product->author_id || Auth::user()->is_admin))
                                                <button type="" value=""
                                                    onclick="window.location.href = '{{ route('products.show', $product->id) }}'">
                                                    More </button>

                                                <button type="" value=""
                                                    onclick="window.location.href = '{{ route('products.edit', $product->id) }}'">
                                                    Edit </button>

                                                <form action="{{ Route('products.destroy', $product->id) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="" value=""> Delete
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                </div> --}}
                {{-- %%%%%%%%%% END - LIST VIEW %%%%%%%%%% --}}


            </div>

            {{-- <div class="my-10 mx-20">
                {{ $products->links() }}
            </div> --}}

            @include('components.footer')

            <script src="https://unpkg.com/scrollreveal"></script>
            <script>
                // %%%%%%%%%%%%%%% ANIMATIONS %%%%%%%%%%%%%%
                function initAnimation() {
                    const sr = ScrollReveal({
                        duration: 3000,
                        reset: true,
                    });

                    if (window.screen.width > 1024) {
                        sr.reveal(".appear", {
                            interval: 300,
                            distance: "30px",
                            scale: 0.9,
                            opacity: 0.85,
                        });
                    } else {
                        sr.reveal(".appear", {
                            distance: "30px",
                            scale: 0.9,
                            opacity: 0.85,
                        });
                    }
                }

                initAnimation();
                // %%%%%%%%%%%%%%% END - ANIMATIONS %%%%%%%%%%%%%%
            </script>
</body>

</html>
