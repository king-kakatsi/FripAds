 <!DOCTYPE html>
 <html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

 <head>
     <meta charset="utf-8">
     <meta name="viewport" content="width=device-width, initial-scale=1">

     <title>{{ config('app.name', 'Laravel') }}</title>


     <link rel="preconnect" href="https://fonts.bunny.net">
     <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
     <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>



 </head>

 <body class="w-full">
     @include('components.header')

     {{-- <div
        class="overflow-hidden w-100 md:w-300 shadow shadow-pink-500 rounded-2xl justify-center items-center flex m-10 mt-5 py-20 flex-row text-black gap-10">
        <div class="flex w-full gap-4 justify-center items-center">
            <div
                class="w-100 md:w-1/2 bg-cover md:h-100 rounded-2xl text-white bg-[url({{ $product->picture != null && count($product->picture) > 0 ? asset('storage/' . $product->picture[0]) : '' }})]">
            </div>

            <div class="w-[30%] flex flex-col justify-between h-100">

                <div class="mt-5">
                    <div class="flex items-center gap-6">
                        <p class="font-bold text-2xl">{{ $product->title }} </p>
                        <p class="text-sm text-black mt-1">{{ $product->category ? $product->category->name : 'No category' }} </p>
                    </div>

                    <p class=""> Posted by {{ $product->author ? $product->author->name : 'Anonymous'}} </p>
                </div>

                <div class=" space-y-10">
                    <p class="italic w-full break-words text-sm">{{ $product->description }}</p>


                    <p class="mb-3 font-normal text-black mt-5">{{ $product->color }}</p>

                    <div class="flex gap-2">
                        <img class="size-6" src="{{ URL::asset('images/marqueur.png') }}" alt="">
                        <p>{{ $product->location }}</p>

                    </div>
                </div>
                <p class="flex ml-auto text-2xl font-bold text-pink-900 mb-10">{{ $product->price }} FCFA</p>

                <div class="flex gap-2 mt-4">


                               @if (Auth::check() && (Auth::id() === $product->author_id || Auth::user()->is_admin))

                               <button type="" value="" onclick="window.location.href = '{{route('products.edit',$product->id)}}'"> Edit  </button>

                               <form action="{{ Route('products.destroy', $product->id) }}">
                                @csrf
                                @method('DELETE')
                               <button type="" value=""> Delete  </button>
                               </form>


                               @endif
                            </div>

            </div>
        </div>
    </div> --}}


     <div class="flex-col md:flex-row justify-between items-center flex gap-4 mx-5 md:mx-50 py-12">
         <div class="w-full flex rounded-lg shadow  bg-gray-100 flex-col md:flex-row">
             <div class="relative w-full md:w-48 flex justify-center items-center">
                 <img src="{{ $product->picture != null && count($product->picture) > 0 ? asset('storage/' . $product->picture[0]) : '' }}"
                     alt="shopping image"
                     class="object-cover w-full h-48 md:h-full rounded-t-lg md:rounded-l-lg md:rounded-t-none">
             </div>

             <div class="flex-auto p-6">
                 <div class="flex flex-wrap gap-15">
                     <h1 class="flex-auto text-xl font-semibold text-black">{{ $product->title }}</h1>
                     <div class="text-xl font-semibold text-black dark:text-black">$110.00</div>
                 </div>
                 <h3 class="flex-auto text-xl font-semibold text-black">
                     {{ $product->category ? $product->category->name : 'No category' }} </h3>

                 <div class="flex items-baseline mt-4 mb-6 text-gray-700 dark:text-black">

                     <a href="#"
                         class="hidden ml-auto text-sm text-black underline md:block dark:text-black">Posted by
                         {{ $product->author ? $product->author->name : 'Anonymous' }}
                     </a>
                 </div>

                 <p class="text-sm text-black  break-words">{{ $product->description }}</p>


                 <p class="text-sm text-black dark:text-black mt-5 ">{{ $product->color }}</p>

                 <div class="flex gap-10 mt-4">
                     <img class="size-6" src="{{ URL::asset('images/marqueur.png') }}" alt="">
                     <p>{{ $product->location }}</p>

                 </div>

                 <div class="flex gap-2 mt-2">


                     @if (Auth::check() && (Auth::id() === $product->author_id || Auth::user()->is_admin))
                         <button class="p-1 w-auto rounded bg-gray-300 text-sm" type="" value=""
                             onclick="window.location.href = '{{ route('products.edit', $product->id) }}'"> Edit
                         </button>

                         <form action="{{ route('products.destroy', $product->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <input class="bg-red-500 rounded px-2 text-white" type="submit"
                                                    value="Delete"/>
                                            </form>
                     @endif
                 </div>
                </div>


         </div>
     </div>

     </div>


 </body>
